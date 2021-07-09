<?php
include 'conexao.php';
session_start();
//Sistema de Likes
if(isset($_POST['liked'])){ //Quando for enviado via post o valor de liked

  $liked = $_POST['liked'];  //Recebe o valor do post

  $add = null;

  if($liked == 1) 
  {
    $add = 1; //+1 like
  }else{
    $add = -1; //-1 like
  }

  $id_post = $_POST['id_post'];

  $result = "SELECT * FROM post WHERE Id_Post = $id_post";

  $existe3 = mysqli_query($ligaBD,$result);

  $dados3 = mysqli_fetch_array($existe3);
  $n = $dados3['Likes'];

  $result1 = "UPDATE post SET Likes = '$n' + '$add' WHERE Id_Post ='$id_post'"; //Atualiza o número de likes do post

  $existe4 = mysqli_query($ligaBD,$result1);

  $id = $_SESSION['Id_Utilizador'];

  if($liked == 1)
  {
    $result2 = "INSERT INTO likes(id_user, id_post) VALUES('$id', '$id_post')"; //Adiciona o like
  }else{
    $result2 = "DELETE FROM likes WHERE id_user = '$id' AND id_post = '$id_post'"; //Retira o like
  }

  $existe5 = mysqli_query($ligaBD,$result2);

  $resp = ['liked' => $_POST['liked'], 'num_likes' => $n + $add]; //Cria um array para verigicar os valores

  echo json_encode($resp); //Converte o array para json

}



?>
