<!-- Validação da sessão -->
<?php include ('valida.php');
if(!isset($_GET['pagina'])){
  header('LOCATION:main.php?pagina=1');
}

?>

<html>
<head>
  <?php
  include 'head.php';
  ?>
  <link rel="stylesheet" href="css/paginacao.css"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>

<body onload="active()">


  <?php //Função para determinar à quanto tempo foi publicado o post
  function timeago($date)
  {
    $timestamp = strtotime($date); 

    $strTime = array("segundo", "minuto", "hora", "dia", "mês", "ano"); //array com palavras
    $length = array("60","60","24","30","12","10");   //array com números

    $currentTime = time(); //Tempo atual

    if($currentTime >= $timestamp) {
      $diff  = time()- $timestamp; //Calcula a diferença entre o tempo guardado e o atual
      for($i = 0; $diff >= $length[$i] && $i < count($length)-1; $i++) {
        $diff = $diff / $length[$i];
      }

      $diff = round($diff); 
      return $diff . " " . $strTime[$i] . "(s) atrás ";  //Escreve a diferença e se é segundo, minuto...
    }
  }
  ?>


  <img class="backg" src="img/back.jpg">

  <!--<a href="main.php"><img class="logo" src="img/new-logo.png" width="300px" height="150px"></a>-->

  <div class="container1">

    <div class="left">
      <?php
      include ('left.php');
      ?>
    </div>

    <script>
    function openNav() {
      document.getElementById("myNav").style.width = "100%";
    }

    function closeNav() {
      document.getElementById("myNav").style.width = "0%";
    }
    </script>

    <main>
      <?php
      include ('left_mob.php');

      include ('conexao.php');
      $posts = 5;
      $iniciar = ($_GET['pagina'] - 1) * $posts;
      $sql = "SELECT * FROM post where Estado = 1 ORDER BY Dia DESC LIMIT $iniciar, $posts";

      $resultado = mysqli_query($ligaBD,$sql);
      if (!$resultado){
        echo "<br> Erro: Acesso negado da consulta da tabela";
      }
      //Nº de registos devolvidos na ação sobre a tabela
      $num_linhas = mysqli_num_rows($resultado);
      // Verifica se existem registos
      if ($num_linhas == 0){
        echo "Não existem Posts para visualizar<br>";
      }
      // Faz pergunta sobre a tabela
      $existe = mysqli_query($ligaBD,$sql);
      //Nยบ de registos que resultam do SQL
      $num_registo = mysqli_num_rows($existe);
      if ($num_registo == 1){ // se existe user
        $registos = mysqli_fetch_array($existe);
        //$perfil = $registos['ID'];
      }


      echo'<div id="myOverlay" class="overlay">
      <span class="closebtn" onclick="closeSearch()" title="Close Overlay">x</span>
      <div class="overlay-content">
      <form action="search.php">
      <input type="text" placeholder="Search.." name="search">
      <button type="submit"><i class="fa fa-search"></i></button>
      </form>
      </div>
      </div>';

      //Escrita dos registos devolvidos pela ação sobre a tabela
      for ($i=0;$i<$num_linhas;$i++){
        $dados = mysqli_fetch_array($resultado);		//leitura de um registo devolvido

        if (!$dados){
          echo "<br> Erro: Leitura dos registos devolvidos pela ação sobre a BD";
        }

        $id_post = $dados['Id_Post'];
        $id_user = $dados['Id_Utilizador'];
        $titulo = $dados['Titulo'];
        $descricao = $dados['Descricao'];
        $imagem = $dados['Imagem'];
        $data = $dados['Dia'];
        $likes = $dados['Likes'];
        $estado = $dados['Estado'];

        $sql1 = "SELECT Nome, Imagem, User From utilizador Where Id_Utilizador = $id_user ";

        $resultado1 = mysqli_query($ligaBD,$sql1);
        if (!$resultado){
          echo "<br> Erro: Acesso negado da consulta da tabela";
        }
        //Nº de registos devolvidos na ação sobre a tabela
        $num_linhas1 = mysqli_num_rows($resultado1);
        // Verifica se existem registos
        if ($num_linhas1 == 0){
          echo "Não existem Posts para visualizar<br>";
        }
        // Faz pergunta sobre a tabela
        $existe1 = mysqli_query($ligaBD,$sql1);
        //Nยบ de registos que resultam do SQL
        $num_registo1 = mysqli_num_rows($existe1);
        if ($num_registo1 == 1){ // se existe user
          $registos1 = mysqli_fetch_array($existe1);
          //$perfil = $registos['ID'];
        }

        $dados1 = mysqli_fetch_array($resultado1);

        $user_img = $dados1['Imagem'];
        $user_name = $dados1['Nome'];
        $user = $dados1['User'];


        //Publicação
        echo '<div class="post">';
        echo '<a href="perfil.php?p='.$id_user.'&user='.$user.'"><img src="img/utilizadores/'.$user_img.'" class="iconm" ></a>';
        echo '<h3 style="clear: right !important; margin-top:5px !important; font-size: 20px !important;">@'.$user.'<h3>';
        echo '<h4 style="font-size: 20px !important;">'.$titulo.'</h4>';
        echo '<a target="_blank" href="img/posts/'.$imagem.'">';
        echo '<img src="img/posts/'.$imagem.'" alt="Imagem" class="responsive">';
        echo '</a><br>';

        echo '<div class="desc_post"><p><a class="user_desc" href="perfil.php?p='.$id_user.'&user='.$user.'"><strong>@'.$user.' </strong></a>'.$descricao.'</p></div>';

        $StrTimeAgo = "";
        $StrTimeAgo = timeago($data); //Executa a função

        echo '<div class="bott_post">';

        echo '<div class="data">';
        echo $StrTimeAgo;
        echo '</div>';

        ///////////////////////////////////////////////Sistemas de Likes
        $res = "SELECT * FROM likes WHERE id_user = ".$_SESSION['Id_Utilizador']." AND id_post = ".$id_post."";

        // Faz pergunta sobre a tabela
        $existe2 = mysqli_query($ligaBD,$res);

        $dados2 = mysqli_fetch_array($existe2);

        if(mysqli_num_rows($existe2)== 1){
          //Se o utilizador já tiver posto likes
          echo '<div id="'.$id_post.'" class="like_button_active btn_like">';
          echo '<img width="50px;" src="img/like.png" id="like_button">';
          echo '<div class="numero_likes">'.$likes.'</div>';
          echo '</div>';
        }else{
          //Se o utilizador não tiver like no post
          echo '<div id="'.$id_post.'" class="like_button btn_like">';
          echo '<input type="image" width="50px;" src="img/like.png" id="like_button">';
          echo '<div class="numero_likes">'.$likes.'</div>';
          echo '</div>';
        }

        echo '</div>';
        echo '</div>';

      }

      include 'paginacao_main.php';
      ?>


    </main>


    <div class="right">

      <?php include ('right.php'); ?>

    </div>

    <script type="text/javascript">
    $(document).ready(function(){ //É chamada quando a página abre
      //Quando o user clica no likes
      $('.btn_like').click(function(){    //É chamada quando clicam no botão do like
        var id_post = $(this).attr('id');
        var like = 1;
        if($('#' + id_post).hasClass('like_button')){ //Verifica se o botão tem a class "like_button

          console.log("dar like");
          like = 1;
        }else{
          console.log("tirar like");
          like = 0;
        }
        $.post("like.php",    //Chama o like.php para atualizar o número de likes
        {
          'liked': like,
          'id_post': id_post
        },
        function(data,status)
        {
          data = JSON.parse(data);
          if(data.liked == 1){
            $('#' + id_post).removeClass('like_button'); //Remove a class de botão normal
            $('#' + id_post).addClass('like_button_active'); //Adiciona a class de botão clicado
          }else{ 
            $('#' + id_post).removeClass('like_button_active'); //Remove a class de botão clicado
            $('#' + id_post).addClass('like_button'); //Adiciona a class de botão normal
          }
          $('#' + id_post + ' .numero_likes').html(data.num_likes); //Atualiza o número de likes

        });
      });

    })

    </script>


    <script src="js/script.js"></script>
    <script src="js/Home.js"></script>
    <script src="js/search_bar.js"></script>

  </body>

  </html>
