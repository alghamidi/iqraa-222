<?php
/**
 * School ERP - Entry Point
 * Multi-Tenant School Management System
 */

require_once __DIR__ . '/config.php';

// Parse the request URI
$request_uri = $_SERVER['REQUEST_URI'];
$script_name = $_SERVER['SCRIPT_NAME'];

// Remove query string
if (false !== $pos = strpos($request_uri, '?')) {
    $request_uri = substr($request_uri, 0, $pos);
}

// Get the path relative to the script
$path = str_replace(dirname($script_name), '', $request_uri);
$path = trim($path, '/');

// Route the request
$router = new Router();
$router->dispatch($path);
