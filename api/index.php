<?php

$viewCompiledPath = '/tmp/views';

$dirs = [
    $viewCompiledPath,
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

$_ENV['VIEW_COMPILED_PATH'] = $viewCompiledPath;
$_SERVER['VIEW_COMPILED_PATH'] = $viewCompiledPath;
putenv("VIEW_COMPILED_PATH={$viewCompiledPath}");

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

set_exception_handler(function ($e) {
    http_response_code(500);
    echo '<pre style="white-space:pre-wrap;font-family:monospace;padding:16px;">';
    echo "UNCAUGHT EXCEPTION: " . get_class($e) . "\n";
    echo "MESSAGE: " . $e->getMessage() . "\n";
    echo "FILE: " . $e->getFile() . ":" . $e->getLine() . "\n\n";
    echo $e->getTraceAsString();
    echo '</pre>';
    exit(1);
});

require __DIR__ . '/../public/index.php';