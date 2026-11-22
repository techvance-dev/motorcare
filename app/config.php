
<?php

$config = require __DIR__ . '/../config/app.php';

// Fungsi untuk mengambil konfigurasi
function config(string $key, mixed $default = null): mixed
{
    global $config;

    return $config[$key] ?? $default;
}

// Validasi nama aplikasi
$name = config('name');

if (!is_string($name) || trim($name) === '') {
    throw new RuntimeException('Nama aplikasi tidak valid.');
}

// Validasi Base URL
$baseUrl = config('base_url');

if (
    !is_string($baseUrl) ||
    filter_var($baseUrl, FILTER_VALIDATE_URL) === false ||
    !in_array(parse_url($baseUrl, PHP_URL_SCHEME), ['http', 'https'], true)
) {
    throw new RuntimeException('Base URL tidak valid.');
}

// Validasi zona waktu
$timezone = config('timezone');

if (
    !is_string($timezone) ||
    !in_array($timezone, timezone_identifiers_list(), true)
) {
    throw new RuntimeException('Konfigurasi zona waktu tidak valid.');
}

// Validasi environment
$environment = config('environment');

if (
    !is_string($environment) ||
    !in_array($environment, ['development', 'production', 'testing'], true)
) {
    throw new RuntimeException('Environment tidak valid.');
}

// Validasi debug
$debug = config('debug');

if (!is_bool($debug)) {
    throw new RuntimeException('Konfigurasi debug harus berupa boolean.');
}

// Terapkan zona waktu
date_default_timezone_set($timezone);
