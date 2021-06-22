<?php
$User = $_POST["utilizador"];
$Password = $_POST["senha"];
$Password = Md5 ($Password);
//liga e escolhe base dados
include("conexao.php");
$sql = "SELECT * From `utilizador` Where User ='".$User."' and Senha = '".$Password."'";
//3 passo faz pergunta a tabela 'msqli_query server pa fazer pergunta'


$existe = mysqli_query($ligaBD,$sql);
$nregistos=mysqli_num_rows($existe);
$registos=mysqli_fetch_array($existe);

//Receber o valor do email
$Email = $registos['Email'];
$ID = $registos['Id_Utilizador'];
$User = $registos['User'];

if ($nregistos==1){

	session_start();
	$_SESSION['Email'] = $Email;
	$_SESSION['Id_Utilizador'] = $ID;
	$_SESSION['User'] = $User;

	header('Location: main.php');
}else{
	header('Location: index.php?erro=4');
	session_start();
	$_SESSION['erro'] = 4;
	echo 'Erro ao registar utilizador!';
}
?>
