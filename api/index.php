<?php

/**
 * Vercel serverless bootstrap for Laravel.
 * Writable paths must live under /tmp.
 */
foreach (['/tmp/views', '/tmp/sessions', '/tmp/cache'] as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

require __DIR__.'/../public/index.php';
