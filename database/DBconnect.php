<?php

$host = 'localhost';
$dbName = 'my_first_DB';
$username = 'root';
$password = '';

try {
	// Replaced the PDO connection with procedural MySQLi for the requested database API.
	// Strict reporting preserves explicit exceptions for connection and query failures.
	mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
	$conn = mysqli_connect($host, $username, $password, $dbName);
	// Explicit charset setup preserves utf8mb4 support on the MySQLi connection.
	mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
	die('Database connection failed: ' . $e->getMessage());
}
