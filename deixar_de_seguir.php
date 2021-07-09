<?php
include 'conexao.php'; //Ligação com a base de dados
session_start(); //Inicio da sessão

$id = $_SESSION['Id_Utilizador'];
$id2 = $_GET['id'];
$user = $_GET['user']; //Valores do Utilizador que se quer deixar de seguir

$sql = "DELETE FROM seguidores Where Id_Utilizador2 = '".$id2."' AND Id_Utilizador = '".$id."'";
//Elimina a ligação entre os dois Utilizadores

$existe = mysqli_query($ligaBD,$sql);
header('Location: perfil.php?p='.$id2.'&user='.$user); //Vai ter ao perfil do utilizador que deixou de seguir
?>
