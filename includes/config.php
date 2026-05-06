<?php


$scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
$appRoot = str_replace('\\', '/', dirname(__DIR__));
$scriptFile = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME']);
$scriptName = $_SERVER['SCRIPT_NAME'];


$relativePath = str_ireplace($appRoot, '', $scriptFile);


$basePath = '';
if (str_ends_with($scriptName, $relativePath)) {
    $basePath = substr($scriptName, 0, -strlen($relativePath));
}
define('BASE_PATH', rtrim($basePath, '/'));
define('BASE_URL',  $scheme . '://' . $host . BASE_PATH);


function redirect(string $path): void {
    header('Location: ' . BASE_URL . $path);
    exit;
}
