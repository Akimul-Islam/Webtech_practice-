<?php

$host = 'localhost';
$dbName = 'my_first_DB';
$username = 'root';
$password = '';

try {
	$pdo = new PDO(
		"mysql:host=localhost;dbname=$dbName;charset=utf8mb4",
		$username,
		$password,
		[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
	);
} catch (PDOException $e) {
	die('Database connection failed: ' . $e->getMessage());
}
