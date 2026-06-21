<?php

$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
$requestUri = $_SERVER['REQUEST_URI'];
$path = parse_url($requestUri, PHP_URL_PATH);

if ($scriptDir !== '/' && str_starts_with($path, $scriptDir)) {
    $path = substr($path, strlen($scriptDir));
}

$_SERVER['REQUEST_URI'] = '/public' . $path;

$query = parse_url($requestUri, PHP_URL_QUERY);
if ($query !== null) {
    $_SERVER['QUERY_STRING'] = $query;
}

$_SERVER['SCRIPT_NAME'] = '/public/index.php';

chdir(__DIR__ . '/public');
require __DIR__ . '/public/index.php';
