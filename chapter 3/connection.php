<?php
$host = 'localhost';
$dbname = 'updatedb';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected to $dbname successfully <br>";
} catch (PDOException $e) {
    echo "Connection error : " . $e->getMessage();
}