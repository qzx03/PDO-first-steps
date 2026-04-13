<?php
session_start();
require 'connection.php';
if(isset($_POST['submit'])){

try{
    $stmt = $pdo->prepare("INSERT INTO myTABLE(name, email) VALUES (:name, :email)");
    $stmt->execute([
        'name' => $_POST['name'],
        'email' => $_POST['email']
    ]);
    $_SESSION['result'] = "Inserted successfully";
    header("Location: display.php");

}catch(PDOException $e){

    $_SESSION['result'] = "Insert error:" . $e->getMessage();
    header("Location: display.php");
    
}
}else{
    $_SESSION['result'] = "Insert error";
    header("Location: display.php");
}
?>
