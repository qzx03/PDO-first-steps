<?php
require 'connection.php';

$nom = htmlspecialchars(trim($_POST['name']));
$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);

if (!$email) {
    die("Invalid email!");
}

$stmt = $pdo->prepare("INSERT INTO Utilisateur (name, email) VALUES (:name, :email)");
$stmt->execute([
    'name' => $nom,
    'email' => $email
]);
echo "Added user successfully.";

try {
    //inserting code
} catch (PDOException $e) {
    file_put_contents('logs/errors.log', $e->getMessage(), FILE_APPEND);
    echo "An error has occured.";
}
