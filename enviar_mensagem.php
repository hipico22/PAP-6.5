<?php
include 'conexao.php';
session_start();
$sender_user = $_SESSION['Id_Utilizador'];
$msg = $_POST['msg'];
$estado = 1;

$sql = "INSERT INTO `mensagem`(`sender_userid`,  `msg`, `momento`, `estado`)
VALUES ('$sender_user', '$msg', NOW(), '$estado')"; //Insert da mensagem

if (mysqli_query($ligaBD, $sql)){
  echo json_encode(array("statusCode"=>200)); //Valor de que correu tudo
}
else{
  echo json_encode(array("statusCode"=>201)); //Da valor para mostrar o erro
}
mysqli_close($ligaBD); //Fehca a ligação com a base de dados
?>
