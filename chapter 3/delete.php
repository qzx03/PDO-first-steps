<?php
session_start();
require 'connection.php';
if(isset($_POST['submit'])){

try{
    $stmt = $pdo->prepare("DELETE FROM myTABLE WHERE id = :id");
    $stmt->execute([
        'id' => $_POST['todelete']
    ]);
    $_SESSION['result'] = "Deleted successfully";
    header("Location: display.php");

}catch(PDOException $e){

    $_SESSION['result'] = "Delete error:" . $e->getMessage();
    header("Location: display.php");
    
}
}else{
    $_SESSION['result'] = "Delete error";
    header("Location: display.php");
}
?>