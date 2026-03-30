<?php
$host = 'localhost';
$dbname = 'blogdb';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected to $dbname successfully";
} catch (PDOException $e) {
    echo "Connection error : " . $e->getMessage();
}

try {
    $pdo = new PDO('mysql:host=localhost;dbname=blogdb', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connection success";
} catch (PDOException $e) {
    echo "Connection error : " . $e->getMessage();
}

try {
    $pdo->query("SELECT * FROM noninexistant_table");
} catch (PDOException $e) {
    echo "SQL Error : " . $e->getMessage();
}

catch (PDOException $e) {
    file_put_contents('error.log', $e->getMessage(), FILE_APPEND);
    echo "An error has occured, please contact our support for help.";
}
