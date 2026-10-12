<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ActivityLogModel;
use Config\Services;

/**
 * SecurityFirewallFilter — Web Application Firewall (WAF) Middleware
 * 
 * Melindungi SIMOR BMS dari serangan web umum:
 * 1. SQL Injection (SQLi)
 * 2. Cross-Site Scripting (XSS)
 * 3. Path Traversal & Local File Inclusion (LFI)
 * 4. Remote Code Execution (RCE) & Command Injection
 * 5. Null-byte & Dangerous Character Injections
 *
 * PT. Besmindo Materi Sewatama
 */
class SecurityFirewallFilter implements FilterInterface
{
    /**
     * Field formulir yang dikecualikan dari pemindaian ketat (misalnya field password
     * yang di-hash dengan bcrypt dan dapat berisi karakter khusus yang sah).
     */
    protected array $exemptFields = [
        'password',
        'pass',
        'password_lama',
        'password_baru',
        'konfirmasi_password',
        'csrf_simor_token',
        'csrf_test_name',
        '_csrf',
    ];

    /**
     * Signature pola serangan (RegEx)
     */
    protected array $attackPatterns = [
        'SQL_INJECTION' => [
            // Union select queries
            '/(?:\bunion\b\s+(?:all\s+)?\bselect\b)/i',
            // Information schema probing
            '/(?:\binformation_schema\b\.(?:tables|columns|schemata))/i',
            // Sleep and benchmark time-based injection
            '/(?:\b(?:sleep|benchmark)\b\s*\(\s*\d+)/i',
            // SQL Server waitfor delay
            '/(?:\bwaitfor\b\s+\bdelay\b)/i',
            // Dangerous multi-statement injection (DROP, ALTER, TRUNCATE)
            '/(?:;\s*(?:drop|alter|truncate)\s+(?:table|database)\s+)/i',
            // Quote balancing boolean-based injection: e.g., ' OR '1'='1' or " OR 1=1
            '/(?:[\'"][^\w\s]*\s*(?:or|and)\s*[\'"]?\s*\d+\s*[\'"]?\s*=\s*[\'"]?\s*\d+)/i',
            // SQL inline comment injection
            '/(?:\/\*![\d\w\s]*\*\/)/i',
            // xp_cmdshell execution
            '/(?:\bxp_cmdshell\b)/i',
        ],
        'CROSS_SITE_SCRIPTING' => [
            // Script tags
            '/(?:<script\b[^>]*>[\s\S]*?<\/script>|<script\b[^>]*>)/i',
            // Javascript pseudo-protocol
            '/(?:javascript\s*:\s*[^\s"\'>]+)/i',
            // VBScript pseudo-protocol
            '/(?:vbscript\s*:\s*[^\s"\'>]+)/i',
            // Data text/html protocol
            '/(?:data\s*:\s*text\/html)/i',
            // Dangerous HTML container tags
            '/(?:<(?:iframe|object|embed|applet)\b[^>]*>)/i',
            // Inline HTML event handlers on arbitrary elements: e.g., <svg onload=..., <img onerror=...
            '/(?:<[a-z0-9_-]+\b[^>]*\bon(?:load|error|click|dblclick|mouseover|mouseenter|focus|blur|change|submit)\s*=\s*[\'"][^\'"]*[\'"])/i',
            // Naked javascript expression execution
            '/(?:(?:document|window)\.(?:cookie|location|write)\b)/i',
        ],
        'PATH_TRAVERSAL' => [
            // Multiple directory traversal steps: ../../ or ..\..\
            '/(?:(?:\.\.[\/\\\\]){2,})/i',
            // Unix sensitive system files
            '/(?:\/etc\/(?:passwd|shadow|group|hosts))/i',
            // Windows sensitive system files
            '/(?:[a-zA-Z]:[\\\\\/](?:windows|winnt)[\\\\\/]system32)/i',
            // PHP stream wrappers for LFI
            '/(?:php:\/\/(?:filter|input|stdin))/i',
        ],
        'COMMAND_INJECTION' => [
            // PHP code execution functions inside parameters
            '/(?:\b(?:passthru|shell_exec|system|phpinfo|popen|proc_open)\s*\()/i',
            // Base64 decode execution attempted in parameters
            '/(?:\bbase64_decode\s*\(\s*[\'"][^\'"]+[\'"]\s*\))/i',
        ],
        'NULL_BYTE' => [
            // Null byte character poisoning
            '/(?:\x00|%00)/',
        ],
    ];

    /**
     * Inspeksi seluruh parameter request sebelum diteruskan ke Controller
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // 1. Periksa Query String ($_GET)
        $getParams = $request->getGet();
        if (is_array($getParams)) {
            $violation = $this->scanArray($getParams, 'GET');
            if ($violation !== null) {
                return $this->handleViolation($request, $violation);
            }
        }

        // 2. Periksa Body Parameter ($_POST)
        $postParams = $request->getPost();
        if (is_array($postParams)) {
            $violation = $this->scanArray($postParams, 'POST');
            if ($violation !== null) {
                return $this->handleViolation($request, $violation);
            }
        }

        // 3. Periksa JSON Body jika ada
        $contentType = (string)$request->getHeaderLine('Content-Type');
        if (stripos($contentType, 'application/json') !== false) {
            $rawBody = (string)$request->getBody();
            if (!empty($rawBody)) {
                $decoded = json_decode($rawBody, true);
                if (is_array($decoded)) {
                    $violation = $this->scanArray($decoded, 'JSON_BODY');
                    if ($violation !== null) {
                        return $this->handleViolation($request, $violation);
                    }
                }
            }
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // nothing
    }

    /**
     * Pindai array parameter secara rekursif
     */
    protected function scanArray(array $data, string $source): ?array
    {
        foreach ($data as $key => $value) {
            // Lewati field yang dikecualikan (misal: password sah)
            if (in_array(strtolower((string)$key), $this->exemptFields, true)) {
                continue;
            }

            if (is_array($value)) {
                $nested = $this->scanArray($value, $source . '.' . $key);
                if ($nested !== null) {
                    return $nested;
                }
                continue;
            }

            if (is_string($value) && !empty($value)) {
                $violation = $this->checkStringAgainstSignatures($value, (string)$key, $source);
                if ($violation !== null) {
                    return $violation;
                }
            }
        }

        return null;
    }

    /**
     * Cek string terhadap seluruh signature pola serangan
     */
    protected function checkStringAgainstSignatures(string $value, string $key, string $source): ?array
    {
        // Jangan scan string yang sangat pendek (< 4 char)
        if (strlen($value) < 4) {
            return null;
        }

        foreach ($this->attackPatterns as $category => $patterns) {
            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $value)) {
                    return [
                        'category' => $category,
                        'param'    => $key,
                        'source'   => $source,
                        'sample'   => substr($value, 0, 100),
                    ];
                }
            }
        }

        return null;
    }

    /**
     * Tangani pelanggaran: Catat log audit dan kembalikan respon blokir
     */
    protected function handleViolation(RequestInterface $request, array $violation): ResponseInterface
    {
        $incidentId = 'SEC-' . strtoupper(substr(md5(uniqid((string)mt_rand(), true)), 0, 8));
        $ipAddress  = (string)$request->getIPAddress();
        $uriPath    = (string)$request->getUri()->getPath();
        $userAgent  = (string)$request->getHeaderLine('User-Agent');

        $logDesc = sprintf(
            "[%s] Deteksi %s pada parameter '%s' (%s) di URI '%s'. IP: %s. Payload: '%s'",
            $incidentId,
            $violation['category'],
            $violation['param'],
            $violation['source'],
            $uriPath,
            $ipAddress,
            addslashes($violation['sample'])
        );

        // Catat insiden keamanan ke Audit Trail
        ActivityLogModel::record('SECURITY', 'WAF_BLOCKED', $logDesc);
        log_message('critical', "SIMOR FIREWALL BLOCKED: " . $logDesc);

        $response = Services::response();
        $response->setStatusCode(403);

        // Jika request via AJAX / Fetch
        if ($request->isAJAX() || stripos((string)$request->getHeaderLine('Accept'), 'application/json') !== false) {
            return $response->setJSON([
                'status'      => 'error',
                'code'        => 403,
                'error'       => 'FORBIDDEN_SECURITY_VIOLATION',
                'message'     => 'Permintaan diblokir oleh SIMOR Security Firewall karena terdeteksi muatan anomali keamanan.',
                'incident_id' => $incidentId,
                'category'    => $violation['category'],
            ]);
        }

        // Tampilkan halaman 403 eksekutif dengan metadata insiden
        $html = view('errors/html/error_403', [
            'incident_id' => $incidentId,
            'category'    => $violation['category'],
            'message'     => 'Permintaan diblokir oleh SIMOR Security Firewall karena terdeteksi muatan anomali (' . $violation['category'] . ').',
        ]);

        return $response->setBody($html);
    }
}
