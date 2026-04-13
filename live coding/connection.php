<?php
$host = 'localhost';
$dbname = 'tutorialdb';
$username = 'root';
$password = '';


try{
$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
$pdo->setAttribute(PDO :: ATTR_ERRMODE, PDO :: ERRMODE_EXCEPTION);
echo "Connection successful";
}catch(PDOException $e){
    echo"Connection error: " . $e->getMessage();
}



?>