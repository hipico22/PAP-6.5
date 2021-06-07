<?php
include 'conexao.php';
session_start();

$id = $_SESSION['Id_Utilizador'];
$id2 = $_GET['id'];
$user = $_GET['user'];

$sql = "DELETE FROM seguidores Where Id_Utilizador2 = '".$id2."' AND Id_Utilizador = '".$id."'";

$existe = mysqli_query($ligaBD,$sql);
header('Location: perfil.php?p='.$id2.'&user='.$user);
?>
