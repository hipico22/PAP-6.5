<?php
include ('conexao.php');
?>

<div class="account">

  <!-- Bloco de Notificações -->
  <!--
  <buttons class="account-button">
  <svg stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1" viewBox="0 0 24 24">
  <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
  <path d="M22 6l-10 7L2 6" />
</svg>
</button>
<buttons class="account-button">
<svg stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1" viewBox="0 0 24 24">
<path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 01-3.46 0" />
</svg>
</button>
-->
<!-- Bloco do User -->

<?php
$id = $_SESSION['Id_Utilizador'];
$user = $_SESSION['User'];

$sql = "SELECT * From `utilizador` Where Id_Utilizador ='".$id."'";
//3 passo faz pergunta a tabela 'msqli_query server para fazer pergunta'

$existe = mysqli_query($ligaBD,$sql);
$nregistos=mysqli_num_rows($existe);
$registos=mysqli_fetch_array($existe);

//Receber o valor
$imagem = $registos['Imagem'];

?>


<buttons class="account-button">
  <!--
  <svg stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1" viewBox="0 0 24 24">
  <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
  <path d="M22 6l-10 7L2 6" />
</svg>
</button>
<buttons class="account-button">
<svg stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1" viewBox="0 0 24 24">
<path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 01-3.46 0" />
</svg>
</button>
-->
<span class="account-user">
  <a href='perfil.php'><img class="account-profile" src="img/utilizadores/<?php echo $imagem;?>"></a>
  <!--<span class="logout">▼</span>-->
</span>
</div>

<!-- Parte onde mostra as pessoas que o utilizador logado segue -->

<?php
include ('conexao.php');

$sql1 = "SELECT * FROM seguidores Where Id_Utilizador = '".$id."'";


$existe = mysqli_query($ligaBD,$sql1);
$nregistos=mysqli_num_rows($existe);


?>

<div class="friends-block">
  <div class="side-title">Seguindo</div>

  <?php

  for ($i=0;$i<$nregistos;$i++){
    $registos=mysqli_fetch_array($existe);
    $id2 = $registos['Id_Utilizador2'];


    $sql2 = "SELECT Id_Utilizador, User, Imagem FROM utilizador Where Id_Utilizador = '".$id2."'";


    $existe2 = mysqli_query($ligaBD,$sql2);
    $nregistos2=mysqli_num_rows($existe2);
    $registos2=mysqli_fetch_array($existe2);

    $id_s = $registos2['Id_Utilizador'];
    $img = $registos2['Imagem'];
    $user = $registos2['User'];

    echo '<div class="user">';
    echo '<a class="perfil_direita" href="perfil.php?p='.$id_s.'&user='.$user.'"><img src="img/utilizadores/'.$img.'" class="user-img"></a>';
    echo '    <div class="username">@'.$user;
    //  echo '      <div class="user-status"></div>';
    echo '    </div>';
    echo '</div>';
  }
  ?>

</div>

</div>
