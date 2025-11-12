<?php
// Database connection settings - edit for your local environment
$host = "localhost";
$dbname = "phpblog";
$username = "root";
$password = ""; // change if you use a password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
