<?php
session_start();
include 'conexao.php';

$id_user = $_SESSION['Id_Utilizador'];
$id_user2 = $_GET['p'];
$user = $_GET['user'];  //Recebe os valores do Utilizador
$sql="INSERT INTO `seguidores`(`Id_Utilizador`, `Id_Utilizador2`, `Dia`) 
VALUES ('$id_user', '$id_user2', NOW())"; //Cria a ligação entre os dois utilizadores


$faz_insere_registo = mysqli_query($ligaBD,$sql);//Executa a queary

$ligaBD->next_result();
if (!$faz_insere_registo){
  echo "Erro a inserir registo!";
}
else{
  echo "Registo inserido com sucesso";
  header('Location: perfil.php?p='.$id_user2.'&user='.$user.''); //Vai para o perfil da pessoa que começou a seguir
}


?>
