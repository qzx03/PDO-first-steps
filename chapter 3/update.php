<?php
session_start();
require 'connection.php';
if(isset($_POST['submit'])){

$toupdate = $_POST['toupdate'];
$updateto = $_POST['updateto'];

try{
    $stmt = $pdo->prepare("UPDATE myTABLE SET $toupdate = :valuee WHERE id = :id");
    $stmt->execute([
        'valuee' => $updateto,
        'id' => $_POST['id']
    ]);
    $_SESSION['result'] = "Updated successfully";
    header("Location: display.php");

}catch(PDOException $e){

    $_SESSION['result'] = "Update error:" . $e->getMessage();
    header("Location: display.php");
    
}
}
?>
