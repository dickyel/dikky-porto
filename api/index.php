<?php

/**
 * Vercel serverless bootstrap for Laravel.
 * SQLite lives on /tmp because the function filesystem is read-only.
 */
$tmpDatabase = '/tmp/database.sqlite';
$seedDatabase = __DIR__.'/../database/vercel.sqlite';

if (! is_file($tmpDatabase) && is_file($seedDatabase)) {
    copy($seedDatabase, $tmpDatabase);
}

if (! is_dir('/tmp/views')) {
    mkdir('/tmp/views', 0777, true);
}

if (! is_dir('/tmp/sessions')) {
    mkdir('/tmp/sessions', 0777, true);
}

if (! is_dir('/tmp/cache')) {
    mkdir('/tmp/cache', 0777, true);
}

putenv('DB_CONNECTION=sqlite');
$_ENV['DB_CONNECTION'] = 'sqlite';
$_SERVER['DB_CONNECTION'] = 'sqlite';

putenv('DB_DATABASE='.$tmpDatabase);
$_ENV['DB_DATABASE'] = $tmpDatabase;
$_SERVER['DB_DATABASE'] = $tmpDatabase;

require __DIR__.'/../public/index.php';
