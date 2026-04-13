<?php
require "connection.php";

$sql = "SELECT * FROM employees";
$stmt = $pdo->query($sql);

$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($employees as $employee){
    echo'
    <div class=></div>
    '
}






?>