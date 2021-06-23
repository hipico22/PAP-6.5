
<!-- Validação da sessão -->
<?php include ('valida.php'); ?>

<html>
<head>
  <?php
  include 'head.php';
  ?>
</head>

<body>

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

      $pesquisa = $_GET['search'];
      $user = $_SESSION['User'];

      $sql = "SELECT * FROM utilizador Where User <> '$user' AND Estado = 1 AND Nome Like '$pesquisa%' Or User <> '$user' AND Estado = 1 AND User Like '$pesquisa%' ORDER BY Nome ASC";
      //echo $sql;
      //die();

      $resultado = mysqli_query($ligaBD,$sql);
      if (!$resultado){
        echo "<br> Erro: Acesso negado da consulta da tabela";
      }
      //Nº de registos devolvidos na ação sobre a tabela
      $num_linhas = mysqli_num_rows($resultado);
      // Verifica se existem registos
      if ($num_linhas == 0){
        echo "Não existe ninguem com esse nome ou user.<br>";
      }
      // Faz pergunta sobre a tabela
      $existe = mysqli_query($ligaBD,$sql);
      //Nยบ de registos que resultam do SQL
      $num_registo = mysqli_num_rows($existe);
      if ($num_registo == 1){ // se existe user
        $registos = mysqli_fetch_array($existe);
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
      for ($i=0;$i<$num_linhas;$i++){
        $dados = mysqli_fetch_array($resultado);		//leitura de um registo devolvido

        if (!$dados){
          echo "<br> Erro: Leitura dos registos devolvidos pela ação sobre a BD";
        }
        $id = $_SESSION['Id_Utilizador'];
        $id_utilizador = $dados['Id_Utilizador'];
        $nome = $dados['Nome'];
        $user = $dados['User'];
        $imagem = $dados['Imagem'];

        //Publicação
        echo '<div class="post">';
        echo '<a href="perfil.php?p='.$id_utilizador.'&user='.$user.'"><img src="img/utilizadores/'.$imagem.'" class="iconn"></a>';

        $sql6 = "SELECT * From `seguidores` Where Id_Utilizador = '".$id."' AND Id_Utilizador2 = '".$id_utilizador."' "; //Verifica se o Utilizador logado segue o utilizador selecionado

        $existe = mysqli_query($ligaBD,$sql6);  //Verifica se existe dados
        $nregistos=mysqli_num_rows($existe);

        if($nregistos != 0)
        {
          echo '<a href="deixar_de_seguir.php?id='.$id_utilizador.'&user='.$user.'"><input type="button" value="Seguindo" class="seguindo"></a>';
        }else{
          echo '<a href="seguir.php?p='.$id_utilizador.'&user='.$user.'"><input type="button" value="Seguir" class="seguir"></a>';
        }

        echo '<div clas="nomeproc">@'.$user.'</div>';
        echo '<div clas="nomeproc"><strong>'.$nome.'</strong></div>';

        echo'</div>';

      }
      echo'</div>';
      ?>

    </main>

    <div class="right">

      <?php include ('right.php'); ?>

    </div>

    <script src="js/script.js"></script>
    <script src="js/search_bar.js"></script>

  </body>

  </html>
