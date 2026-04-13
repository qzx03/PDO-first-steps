<?php
require 'connection.php';

try {
    $sql = "SELECT * FROM User_table";
    $stmt = $pdo->query($sql);

    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($users as $user) {
        echo "ID : " . $user['id'] . " - user_name : " . $user['user_name'] . " - Email : " . $user['email'] . "<br>";
    }
} catch (PDOException $e) {
    echo "Error : " . $e->getMessage();
}

echo "<table border='100'>
<tr><th>ID</th><th>Name</th><th>Email</th></tr>";
foreach ($users as $user) {
    echo "<tr><td>{$user['id']}</td><td>{$user['user_name']}</td><td>{$user['email']}</td></tr>";
}
echo "</table>";
