<?php
include 'conexao.php';
session_start();
//Sistema de Likes
if(isset($_POST['liked'])){

  $liked = $_POST['liked'];

  $add = null;

  if($liked == 1)
  {
    $add = 1;
  }else{
    $add = -1;
  }

  $id_post = $_POST['id_post'];

  $result = "SELECT * FROM post WHERE Id_Post = $id_post";

  $existe3 = mysqli_query($ligaBD,$result);

  $dados3 = mysqli_fetch_array($existe3);
  $n = $dados3['Likes'];

  $result1 = "UPDATE post SET Likes = '$n' + '$add' WHERE Id_Post ='$id_post'";

  $existe4 = mysqli_query($ligaBD,$result1);

  $id = $_SESSION['Id_Utilizador'];

  if($liked == 1)
  {
    $result2 = "INSERT INTO likes(id_user, id_post) VALUES('$id', '$id_post')";
  }else{
    $result2 = "DELETE FROM likes WHERE id_user = '$id' AND id_post = '$id_post'";
  }

  $existe5 = mysqli_query($ligaBD,$result2);

  $resp = ['liked' => $_POST['liked'], 'num_likes' => $n + $add];

  echo json_encode($resp); //Converte o array para json

}



?>
