<?php
include 'conexao.php';
session_start();
$sender_user = $_SESSION['Id_Utilizador'];
$msg = $_POST['msg'];
$estado = 1;

$sql = "INSERT INTO `mensagem`(`sender_userid`,  `msg`, `momento`, `estado`)
VALUES ('$sender_user', '$msg', NOW(), '$estado')";

if (mysqli_query($ligaBD, $sql)){
  echo json_encode(array("statusCode"=>200));
}
else{
  echo json_encode(array("statusCode"=>201));
}
mysqli_close($ligaBD);
?>
