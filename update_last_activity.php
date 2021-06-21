<?php
include 'conexao.php';

session_start();
$id = $_SESSION['Id_Utilizador'];
$update = "UPDATE utilizador SET Last_act = now() WHERE Id_Utilizador = {$id}";

mysqli_query($ligaBD, $update);
 ?>
