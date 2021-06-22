<?php
	$Email = $_POST["email"];	
	$Password = $_POST["password"];

		if ($Email=="hipico2003@gmail.com" AND $Password=="banana"){
			session_start();
			$_SESSION['Email'] = $Email;
			header('Location: main.php');
		}else{
			header('Location: index.php');
			echo 'Erro ao registar utilizador!';
		}	
?>	