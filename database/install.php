<?php

/**
 * Pasang skema database dari CLI:  php database/install.php
 * Database "motorcare" harus sudah dibuat (Tahap 2.3.1).
 */

if (PHP_SAPI !== 'cli') {
    exit('Jalankan dari CLI.');
}

require __DIR__ . '/../app/env.php';
$db = require __DIR__ . '/../config/database.php';

$dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $db['host'], $db['port'], $db['database'], $db['charset']);
$pdo = new PDO($dsn, $db['username'], $db['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_EMULATE_PREPARES => true,
]);

$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
echo "Skema berhasil dipasang pada database '{$db['database']}'.\n";
