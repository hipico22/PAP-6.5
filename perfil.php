<!-- Validação da sessão -->
<?php include ('valida.php');?>
<html>
<head>
  <?php
  include 'head.php';
  ?>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>

<body onload="active()">

  <?php //Função para determinar à quanto tempo foi publicado o post
  function timeago($date)
  {
    $timestamp = strtotime($date);

    $strTime = array("segundo", "minuto", "hora", "dia", "mês", "ano");
    $length = array("60","60","24","30","12","10");

    $currentTime = time();

    if($currentTime >= $timestamp) {
      $diff     = time()- $timestamp;
      for($i = 0; $diff >= $length[$i] && $i < count($length)-1; $i++) {
        $diff = $diff / $length[$i];
      }

      $diff = round($diff);
      return $diff . " " . $strTime[$i] . "(s) atrás ";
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
      ?>

      <div class="backg"></div>

      <?php

      $id = $_SESSION['Id_Utilizador'];
      $userlog = $_SESSION['User'];
      if(!empty($_GET['user'])){ //Se o Get user não estiver vazio
        $user_sec = $_GET['user']; //Passa a chamar-se user_sec

      }
      if(!empty($user_sec)){


        if($user_sec != $userlog){  //Se o user_sec não estiver vazio, vai fazer o que está abaixo
          //Perfil do User Selecionado
          include ('conexao.php');
          $id_sec = $_GET['p'];

          $sql6 = "SELECT * From `seguidores` Where Id_Utilizador = '".$id."' AND Id_Utilizador2 = '".$id_sec."' "; //Verifica se o Utilizador logado segue o utilizador selecionado



          $existe = mysqli_query($ligaBD,$sql6);  //Verifica se existe dados
          $nregistos=mysqli_num_rows($existe);  //Numero de registos


          if($nregistos!=0) //Se houver registos
          {


            $sqll = "SELECT * From `utilizador` Where User = '".$user_sec."'";
            //3 passo faz pergunta a tabela 'msqli_query server pa fazer pergunta'


            $existe = mysqli_query($ligaBD,$sqll);
            $nregistos=mysqli_num_rows($existe);
            $registos=mysqli_fetch_array($existe);

            //Receber os valores
            $nome = $registos['Nome'];
            $user = $registos['User'];
            $imagem = $registos['Imagem'];
            $pais = $registos['Pais'];
            $criacao = $registos['Criacao'];

            //Select de pessoas que o Utilizador Segue
            $sql8 = "SELECT * From `seguidores` Where Id_Utilizador = '".$id_sec."'";

            $existe8 = mysqli_query($ligaBD,$sql8);
            $nregistos8 =mysqli_num_rows($existe8);

            //Vai receber o número de pessoas que o Utilizador segue
            $a_seguir = $nregistos8;

            //Select de pessoas que o Utilizador Segue
            $sql9 = "SELECT * From `seguidores` Where Id_Utilizador2 = '".$id_sec."'";

            $existe9 = mysqli_query($ligaBD,$sql9);
            $nregistos9 =mysqli_num_rows($existe9);

            //Vai receber o número de pessoas que seguem o Utilizador
            $seguidores = $nregistos9;

            //Select dos Posts do Utilizador
            $sql10 = "SELECT * From `post` Where Id_Utilizador = '".$id_sec."' AND Estado = 1";

            $existe10 = mysqli_query($ligaBD,$sql10);
            $nregistos10 =mysqli_num_rows($existe10);

            //Vai receber o número de posts da pessoa
            $public = $nregistos10;

            echo '<div class="post">';
            echo '<img src="img/utilizadores/'.$imagem.'" class="iconp">';
            echo '<a href="deixar_de_seguir.php?id='.$id_sec.'&user='.$user.'"><div class="seguindo">Seguindo</div></a>'; //Aviso que já segue o utilizador
            echo '<div class="estat"><div class="centro"><strong>A seguir: '.$a_seguir.'&nbsp &nbsp &nbsp &nbsp Seguidores: '.$seguidores.'&nbsp &nbsp &nbsp &nbsp Publicações: '.$public.'</strong></div></div>';
            echo '<h1>'.$nome.'</h1>';
            echo '<h4>@'.$user.'</h4>';
            echo 'País: '.$pais;
            echo '<br><br>Data de Criação: '.$criacao;
            echo '</div>';

            ///////////////////////////////////////////////////////////////
            //Zona das Publicações do User Selecionado


            $sql4 = "SELECT * FROM post where Estado = 1 And Id_Utilizador = '".$id_sec."' ORDER BY Dia DESC";

            $resultado1 = mysqli_query($ligaBD,$sql4);
            if (!$resultado1){
              echo "<br> Erro: Acesso negado da consulta da tabela";
            }
            //Nº de registos devolvidos na ação sobre a tabela
            $num_linhas1 = mysqli_num_rows($resultado1);
            // Verifica se existem registos
            if ($num_linhas1 == 0){
              echo '<div class="post">Este utilizador não tem publicações.</div>';
            }
            // Faz pergunta sobre a tabela
            $existe1 = mysqli_query($ligaBD,$sql4);
            //Nยบ de registos que resultam do SQL
            $num_registo1 = mysqli_num_rows($existe1);
            if ($num_registo1 == 1){ // se existe user
              $registos1 = mysqli_fetch_array($existe1);
              //$perfil = $registos['ID'];
            }

            echo'<div class="row">';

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
            for ($i=0;$i<$num_linhas1;$i++){
              $dados1 = mysqli_fetch_array($resultado1);		//leitura de um registo devolvido

              if (!$dados1){
                echo "<br> Erro: Leitura dos registos devolvidos pela ação sobre a BD";
              }

              $id_post = $dados1['Id_Post'];
              $id_user = $dados1['Id_Utilizador'];
              $titulo = $dados1['Titulo'];
              $descricao = $dados1['Descricao'];
              $imagem = $dados1['Imagem'];
              $data = $dados1['Dia'];
              $likes = $dados1['Likes'];
              $estado = $dados1['Estado'];

              $sql2 = "SELECT Nome, Imagem, User From utilizador Where User = '".$user_sec."' ";

              $resultado2 = mysqli_query($ligaBD,$sql2);
              if (!$resultado2){
                echo '<div class="post">Erro: Acesso negado da consulta da tabela</div>';
              }
              //Nº de registos devolvidos na ação sobre a tabela
              $num_linhas2 = mysqli_num_rows($resultado2);
              // Verifica se existem registos
              if ($num_linhas2 == 0){
                echo '<div class="post">Este utilizador não tem publicações.</div>';
              }
              // Faz pergunta sobre a tabela
              $existe2 = mysqli_query($ligaBD,$sql2);
              //Nยบ de registos que resultam do SQL
              $num_registo2 = mysqli_num_rows($existe2);
              if ($num_registo2 == 1){ // se existe user
                $registos2 = mysqli_fetch_array($existe2);
                //$perfil = $registos['ID'];
              }

              $dados2 = mysqli_fetch_array($resultado2);

              $user_img = $dados2['Imagem'];
              $user_name = $dados2['Nome'];
              $user = $dados2['User'];


              //Publicação
              echo '<div class="post">';
              echo '<a href="perfil.php?p='.$id_user.'&user='.$user.'"><img src="img/utilizadores/'.$user_img.'" class="iconm" ></a>';
              echo '<h3>@'.$user.'<h3>';
              echo '<h4>'.$titulo.'</h4>';
              echo '<a target="_blank" href="img/posts/'.$imagem.'">';
              echo '<img src="img/posts/'.$imagem.'" alt="Imagem" class="responsive">';
              echo '</a>';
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
            }
            
            echo'</div>';
            echo'</div>';


          }//if do Nregistos
          else{
            $sqll = "SELECT * From `utilizador` Where User = '".$user_sec."'";
            //3 passo faz pergunta a tabela 'msqli_query server pa fazer pergunta'


            $existe = mysqli_query($ligaBD,$sqll);
            $nregistos=mysqli_num_rows($existe);
            $registos=mysqli_fetch_array($existe);

            //Receber os valores
            $nome = $registos['Nome'];
            $user = $registos['User'];
            $imagem = $registos['Imagem'];
            $pais = $registos['Pais'];
            $criacao = $registos['Criacao'];

            //Select de pessoas que o Utilizador Segue
            $sql8 = "SELECT * From `seguidores` Where Id_Utilizador = '".$id_sec."'";

            $existe8 = mysqli_query($ligaBD,$sql8);
            $nregistos8 =mysqli_num_rows($existe8);

            //Vai receber o número de pessoas que o Utilizador segue
            $a_seguir = $nregistos8;

            //Select de pessoas que o Utilizador Segue
            $sql9 = "SELECT * From `seguidores` Where Id_Utilizador2 = '".$id_sec."'";

            $existe9 = mysqli_query($ligaBD,$sql9);
            $nregistos9 =mysqli_num_rows($existe9);

            //Vai receber o número de pessoas que seguem o Utilizador
            $seguidores = $nregistos9;

            //Select dos Posts do Utilizador
            $sql10 = "SELECT * From `post` Where Id_Utilizador = '".$id_sec."' AND Estado = 1";

            $existe10 = mysqli_query($ligaBD,$sql10);
            $nregistos10 =mysqli_num_rows($existe10);

            //Vai receber o número de posts da pessoa
            $public = $nregistos10;


            echo '<div class="post">';
            echo '<img src="img/utilizadores/'.$imagem.'" class="iconp">';
            echo '<a href="seguir.php?p='.$id_sec.'&user='.$user.'" class="alterar_foto">Seguir</a>'; //botão para seguir o Utilizador selecionado
            echo '<div class="estat"><div class="centro"><strong>A seguir: '.$a_seguir.'&nbsp &nbsp &nbsp &nbsp Seguidores: '.$seguidores.'&nbsp &nbsp &nbsp &nbsp Publicações: '.$public.'</strong></div></div>';
            echo '<h1>'.$nome.'</h1>';
            echo '<h4>@'.$user.'</h4>';
            echo 'País: '.$pais;
            echo '<br><br>Data de Criação: '.$criacao;
            echo '</div>';

            ///////////////////////////////////////////////////////////////
            //Zona das Publicações do User Selecionado


            $sql4 = "SELECT * FROM post where Estado = 1 And Id_Utilizador = '".$id_sec."' ORDER BY Dia DESC";

            $resultado1 = mysqli_query($ligaBD,$sql4);
            if (!$resultado1){
              echo "<br> Erro: Acesso negado da consulta da tabela";
            }
            //Nº de registos devolvidos na ação sobre a tabela
            $num_linhas1 = mysqli_num_rows($resultado1);
            // Verifica se existem registos
            if ($num_linhas1 == 0){
              echo '<div class="post">Este utilizador não tem publicações.</div>';
            }
            // Faz pergunta sobre a tabela
            $existe1 = mysqli_query($ligaBD,$sql4);
            //Nยบ de registos que resultam do SQL
            $num_registo1 = mysqli_num_rows($existe1);
            if ($num_registo1 == 1){ // se existe user
              $registos1 = mysqli_fetch_array($existe1);
              //$perfil = $registos['ID'];
            }

            echo'<div class="row">';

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
            for ($i=0;$i<$num_linhas1;$i++){
              $dados1 = mysqli_fetch_array($resultado1);		//leitura de um registo devolvido

              if (!$dados1){
                echo "<br> Erro: Leitura dos registos devolvidos pela ação sobre a BD";
              }

              $id_post = $dados1['Id_Post'];
              $id_user = $dados1['Id_Utilizador'];
              $titulo = $dados1['Titulo'];
              $descricao = $dados1['Descricao'];
              $imagem = $dados1['Imagem'];
              $data = $dados1['Dia'];
              $likes = $dados1['Likes'];
              $estado = $dados1['Estado'];

              $sql2 = "SELECT Nome, Imagem, User From utilizador Where User = '".$user_sec."' ";

              $resultado2 = mysqli_query($ligaBD,$sql2);
              if (!$resultado2){
                echo "<br> Erro: Acesso negado da consulta da tabela";
              }
              //Nº de registos devolvidos na ação sobre a tabela
              $num_linhas2 = mysqli_num_rows($resultado2);
              // Verifica se existem registos
              if ($num_linhas2 == 0){
                echo '<div class="post">Este utilizador não tem publicações.</div>';
              }
              // Faz pergunta sobre a tabela
              $existe2 = mysqli_query($ligaBD,$sql2);
              //Nยบ de registos que resultam do SQL
              $num_registo2 = mysqli_num_rows($existe2);
              if ($num_registo2 == 1){ // se existe user
                $registos2 = mysqli_fetch_array($existe2);
                //$perfil = $registos['ID'];
              }

              $dados2 = mysqli_fetch_array($resultado2);

              $user_img = $dados2['Imagem'];
              $user_name = $dados2['Nome'];
              $user = $dados2['User'];


              //Publicação
              echo '<div class="post">';
              echo '<a href="perfil.php?p='.$id_user.'&user='.$user.'"><img src="img/utilizadores/'.$user_img.'" class="iconm" ></a>';
              echo '<h3>@'.$user.'<h3>';
              echo '<h4>'.$titulo.'</h4>';
              echo '<a target="_blank" href="img/posts/'.$imagem.'">';
              echo '<img src="img/posts/'.$imagem.'" alt="Imagem" class="responsive">';
              echo '</a>';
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
            }
            echo'</div>';
            echo'</div>';

          }
        }else{

          ///////////////////////////////////////////////////////////////////
          //Apartir daqui é quando o utilizador clica no perfil que está no menu
          include ('conexao.php');

          $sql = "SELECT * From `utilizador` Where Id_Utilizador ='".$id."'";
          //3 passo faz pergunta a tabela 'msqli_query server pa fazer pergunta'


          $existe = mysqli_query($ligaBD,$sql);
          $nregistos=mysqli_num_rows($existe);
          $registos=mysqli_fetch_array($existe);

          //Receber os valores
          $nome = $registos['Nome'];
          $user = $registos['User'];
          $imagem = $registos['Imagem'];
          $pais = $registos['Pais'];
          $criacao = $registos['Criacao'];

          //Select de pessoas que o Utilizador Segue
          $sql8 = "SELECT * From `seguidores` Where Id_Utilizador = '".$id."'";

          $existe8 = mysqli_query($ligaBD,$sql8);
          $nregistos8 =mysqli_num_rows($existe8);

          //Vai receber o número de pessoas que o Utilizador segue
          $a_seguir = $nregistos8;

          //Select de pessoas que o Utilizador Segue
          $sql9 = "SELECT * From `seguidores` Where Id_Utilizador2 = '".$id."'";

          $existe9 = mysqli_query($ligaBD,$sql9);
          $nregistos9 =mysqli_num_rows($existe9);

          //Vai receber o número de pessoas que seguem o Utilizador
          $seguidores = $nregistos9;

          //Select dos Posts do Utilizador
          $sql10 = "SELECT * From `post` Where Id_Utilizador = '".$id."' AND Estado = 1";

          $existe10 = mysqli_query($ligaBD,$sql10);
          $nregistos10 =mysqli_num_rows($existe10);

          //Vai receber o número de posts da pessoa
          $public = $nregistos10;

          echo '<div class="post">';

          echo '<img src="img/utilizadores/'.$imagem.'" class="iconp">';
          echo '<a href="mudar_imagem.php" class="alterar_foto">Alterar foto de Perfil</a>';
          echo '<div class="estat"><div class="centro"><strong>A seguir: '.$a_seguir.'&nbsp &nbsp &nbsp &nbsp Seguidores: '.$seguidores.'&nbsp &nbsp &nbsp &nbsp Publicações: '.$public.'</strong></div></div>';
          echo '<h1>'.$nome.'</h1>';
          echo '<h4>@'.$user.'</h4>';
          echo 'País: '.$pais;
          echo '<br><br>Data de Criação: '.$criacao;
          echo '</div>';

          ///////////////////////////////////////////////////////////////


          $sql1 = "SELECT * FROM post where Estado = 1 And Id_Utilizador = '$id' ORDER BY Dia DESC";

          $resultado1 = mysqli_query($ligaBD,$sql1);
          if (!$resultado1){
            echo "<br> Erro: Acesso negado da consulta da tabela";
          }
          //Nº de registos devolvidos na ação sobre a tabela
          $num_linhas1 = mysqli_num_rows($resultado1);
          // Verifica se existem registos
          if ($num_linhas1 == 0){
            echo '<div class="post">Este utilizador não tem publicações.</div>';
          }
          // Faz pergunta sobre a tabela
          $existe1 = mysqli_query($ligaBD,$sql1);
          //Nยบ de registos que resultam do SQL
          $num_registo1 = mysqli_num_rows($existe1);
          if ($num_registo1 == 1){ // se existe user
            $registos1 = mysqli_fetch_array($existe1);
            //$perfil = $registos['ID'];
          }

          echo'<div class="row">';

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
          for ($i=0;$i<$num_linhas1;$i++){
            $dados1 = mysqli_fetch_array($resultado1);		//leitura de um registo devolvido

            if (!$dados1){
              echo "<br> Erro: Leitura dos registos devolvidos pela ação sobre a BD";
            }

            $id_post = $dados1['Id_Post'];
            $id_user = $dados1['Id_Utilizador'];
            $titulo = $dados1['Titulo'];
            $descricao = $dados1['Descricao'];
            $imagem = $dados1['Imagem'];
            $data = $dados1['Dia'];
            $likes = $dados1['Likes'];
            $estado = $dados1['Estado'];

            $sql2 = "SELECT Nome, Imagem, User From utilizador Where Id_Utilizador = $id_user ";

            $resultado2 = mysqli_query($ligaBD,$sql2);
            if (!$resultado2){
              echo "<br> Erro: Acesso negado da consulta da tabela";
            }
            //Nº de registos devolvidos na ação sobre a tabela
            $num_linhas2 = mysqli_num_rows($resultado2);
            // Verifica se existem registos
            if ($num_linhas2 == 0){
              echo '<div class="post">Este utilizador não tem publicações.</div>';
            }
            // Faz pergunta sobre a tabela
            $existe2 = mysqli_query($ligaBD,$sql2);
            //Nยบ de registos que resultam do SQL
            $num_registo2 = mysqli_num_rows($existe2);
            if ($num_registo2 == 1){ // se existe user
              $registos2 = mysqli_fetch_array($existe2);
              //$perfil = $registos['ID'];
            }

            $dados2 = mysqli_fetch_array($resultado2);

            $user_img = $dados2['Imagem'];
            $user_name = $dados2['Nome'];
            $user = $dados2['User'];


            //Publicação
            echo '<div class="post">';
            echo '<a href="perfil.php?p='.$id_user.'&user='.$user.'"><img src="img/utilizadores/'.$user_img.'" class="iconm" ></a>';
            echo '<h3>@'.$user.'<h3>';
            echo '<h4>'.$titulo.'</h4>';
            echo '<a target="_blank" href="img/posts/'.$imagem.'">';
            echo '<img src="img/posts/'.$imagem.'" alt="Imagem" class="responsive">';
            echo '</a>';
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

            echo'</div>';
            echo'</div>';

          }//Fim do else (!empty($user_sec))

        }  }else//Fim do if inicial
        {
          ///////////////////////////////////////////////////////////////////
          //Apartir daqui é quando o utilizador clica no perfil que está no menu
          include ('conexao.php');

          $sql = "SELECT * From `utilizador` Where Id_Utilizador ='".$id."'";
          //3 passo faz pergunta a tabela 'msqli_query server pa fazer pergunta'


          $existe = mysqli_query($ligaBD,$sql);
          $nregistos=mysqli_num_rows($existe);
          $registos=mysqli_fetch_array($existe);

          //Receber os valores
          $nome = $registos['Nome'];
          $user = $registos['User'];
          $imagem = $registos['Imagem'];
          $pais = $registos['Pais'];
          $criacao = $registos['Criacao'];

          //Select de pessoas que o Utilizador Segue
          $sql8 = "SELECT * From `seguidores` Where Id_Utilizador = '".$id."'";

          $existe8 = mysqli_query($ligaBD,$sql8);
          $nregistos8 =mysqli_num_rows($existe8);

          //Vai receber o número de pessoas que o Utilizador segue
          $a_seguir = $nregistos8;

          //Select de pessoas que o Utilizador Segue
          $sql9 = "SELECT * From `seguidores` Where Id_Utilizador2 = '".$id."'";

          $existe9 = mysqli_query($ligaBD,$sql9);
          $nregistos9 =mysqli_num_rows($existe9);

          //Vai receber o número de pessoas que seguem o Utilizador
          $seguidores = $nregistos9;

          //Select dos Posts do Utilizador
          $sql10 = "SELECT * From `post` Where Id_Utilizador = '".$id."' AND Estado = 1";

          $existe10 = mysqli_query($ligaBD,$sql10);
          $nregistos10 =mysqli_num_rows($existe10);

          //Vai receber o número de posts da pessoa
          $public = $nregistos10;

          echo '<div class="post">';

          echo '<img src="img/utilizadores/'.$imagem.'" class="iconp">';
          echo '<a href="mudar_imagem.php" class="alterar_foto">Alterar foto de Perfil</a>';
          echo '<div class="estat"><div class="centro"><strong>A seguir: '.$a_seguir.'&nbsp &nbsp &nbsp &nbsp Seguidores: '.$seguidores.'&nbsp &nbsp &nbsp &nbsp Publicações: '.$public.'</strong></div></div>';
          echo '<h1>'.$nome.'</h1>';
          echo '<h4>@'.$user.'</h4>';
          echo 'País: '.$pais;
          echo '<br><br>Data de Criação: '.$criacao;
          echo '</div>';

          ///////////////////////////////////////////////////////////////


          $sql1 = "SELECT * FROM post where Estado = 1 And Id_Utilizador = '$id' ORDER BY Dia DESC";

          $resultado1 = mysqli_query($ligaBD,$sql1);
          if (!$resultado1){
            echo "<br> Erro: Acesso negado da consulta da tabela";
          }
          //Nº de registos devolvidos na ação sobre a tabela
          $num_linhas1 = mysqli_num_rows($resultado1);
          // Verifica se existem registos
          if ($num_linhas1 == 0){
            echo '<div class="post">Este utilizador não tem publicações.</div>';
          }
          // Faz pergunta sobre a tabela
          $existe1 = mysqli_query($ligaBD,$sql1);
          //Nยบ de registos que resultam do SQL
          $num_registo1 = mysqli_num_rows($existe1);
          if ($num_registo1 == 1){ // se existe user
            $registos1 = mysqli_fetch_array($existe1);
            //$perfil = $registos['ID'];
          }

          echo'<div class="row">';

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
          for ($i=0;$i<$num_linhas1;$i++){
            $dados1 = mysqli_fetch_array($resultado1);		//leitura de um registo devolvido

            if (!$dados1){
              echo "<br> Erro: Leitura dos registos devolvidos pela ação sobre a BD";
            }

            $id_post = $dados1['Id_Post'];
            $id_user = $dados1['Id_Utilizador'];
            $titulo = $dados1['Titulo'];
            $descricao = $dados1['Descricao'];
            $imagem = $dados1['Imagem'];
            $data = $dados1['Dia'];
            $likes = $dados1['Likes'];
            $estado = $dados1['Estado'];

            $sql2 = "SELECT Nome, Imagem, User From utilizador Where Id_Utilizador = $id_user ";

            $resultado2 = mysqli_query($ligaBD,$sql2);
            if (!$resultado2){
              echo "<br> Erro: Acesso negado da consulta da tabela";
            }
            //Nº de registos devolvidos na ação sobre a tabela
            $num_linhas2 = mysqli_num_rows($resultado2);
            // Verifica se existem registos
            if ($num_linhas2 == 0){
              echo '<div class="post">Este utilizador não tem publicações.</div>';
            }
            // Faz pergunta sobre a tabela
            $existe2 = mysqli_query($ligaBD,$sql2);
            //Nยบ de registos que resultam do SQL
            $num_registo2 = mysqli_num_rows($existe2);
            if ($num_registo2 == 1){ // se existe user
              $registos2 = mysqli_fetch_array($existe2);
              //$perfil = $registos['ID'];
            }

            $dados2 = mysqli_fetch_array($resultado2);

            $user_img = $dados2['Imagem'];
            $user_name = $dados2['Nome'];
            $user = $dados2['User'];


            //Publicação
            echo '<div class="post">';
            echo '<a href="perfil.php?p='.$id_user.'&user='.$user.'"><img src="img/utilizadores/'.$user_img.'" class="iconm" ></a>';
            echo '<h3>@'.$user.'<h3>';
            echo '<h4>'.$titulo.'</h4>';
            echo '<a target="_blank" href="img/posts/'.$imagem.'">';
            echo '<img src="img/posts/'.$imagem.'" alt="Imagem" class="responsive">';
            echo '</a>';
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
            echo'</div>';
            echo'</div>';
          }



        }
        ?>
      </main>

      <div class="right">

        <?php include ('right.php'); ?>

      </div>
    </div>

    <script type="text/javascript">
    $(document).ready(function(){
      //Quando o user clica no likes
      $('.btn_like').click(function(){
        var id_post = $(this).attr('id');
        var like = 1;
        if($('#' + id_post).hasClass('like_button')){

          console.log("dar like");
          like = 1;
        }else{
          console.log("tirar like");
          like = 0;
        }
        $.post("like.php",
        {
          'liked': like,
          'id_post': id_post
        },
        function(data,status)
        {
          data = JSON.parse(data);
          if(data.liked == 1){
            $('#' + id_post).removeClass('like_button');
            $('#' + id_post).addClass('like_button_active');
          }else{
            $('#' + id_post).removeClass('like_button_active');
            $('#' + id_post).addClass('like_button');
          }
          $('#' + id_post + ' .numero_likes').html(data.num_likes);

        });
      });

    })

    </script>

    <script src="js/script.js"></script>
    <script src="js/Perfil.js"></script>
    <script src="js/search_bar.js"></script>

  </body>

  </html>
