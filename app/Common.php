<?php

/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the framework's
 * execution.
 */

// Pastikan namespace App selalu memprioritaskan file lokal worktree APPPATH
if (defined('APPPATH')) {
    spl_autoload_register(function ($class) {
        if (str_starts_with($class, 'App\\')) {
            $rel = str_replace('\\', DIRECTORY_SEPARATOR, substr($class, 4)) . '.php';
            $file = APPPATH . $rel;
            if (is_file($file)) {
                require_once $file;
                return true;
            }
        }
        return false;
    }, true, true);
}
