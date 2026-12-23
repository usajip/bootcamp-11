<?php

$env = [];
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
	$env = parse_ini_file($envFile, false, INI_SCANNER_RAW);
	if ($env === false) {
		throw new RuntimeException('Unable to read the .env file.');
	}
}

$host = getenv('DB_HOST') !== false ? getenv('DB_HOST') : ($env['DB_HOST'] ?? 'localhost');
$port = getenv('DB_PORT') !== false ? getenv('DB_PORT') : ($env['DB_PORT'] ?? '3306');
$database = getenv('DB_NAME') !== false ? getenv('DB_NAME') : ($env['DB_NAME'] ?? 'database');
$username = getenv('DB_USER') !== false ? getenv('DB_USER') : ($env['DB_USER'] ?? 'root');
$password = getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : ($env['DB_PASSWORD'] ?? '');

$pdo = new PDO(
	"mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4",
	$username,
	$password,
	[
		PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
		PDO::ATTR_EMULATE_PREPARES => false,
	]
);
