<!-- Validação da sessão -->
<?php include ('valida.php'); ?>

<html>
<head>

  <!-- Icon do Site -->
  <link href="img/icon1.ico" rel="icon">

  <!-- Titulo da Página -->
  <title>GreenBook</title>


  <link rel="stylesheet" href="css/style.scss" />
  <link rel="stylesheet" href="css/search_bar.css" />

  <!-- Biblioteca do Icon de Busca -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">


  <meta name="viewport" content="width=device-width, initial-scale=1.0" />


  <link
  href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700&display=swap"
  rel="stylesheet"
  />

</head>

<body onload="active()">

  <img class="backg" src="img/back.jpg">


  <!--<a href="main.php"><img class="logo" src="img/new-logo.png" width="300px" height="150px"></a>-->

  <div class="container">

    <div id="myOverlay" class="overlay">
      <span class="closebtn" onclick="closeSearch()" title="Close Overlay">x</span>
      <div class="overlay-content">
        <form action="search.php">
          <input type="text" placeholder="Search.." name="search">
          <button type="submit"><i class="fa fa-search"></i></button>
        </form>
      </div>
    </div>

    <div class="left">
      <?php
      include ('left.php');
      ?>
    </div>

    <main>
      <div class="backg"></div>

      <div class="post">




        <table class="tabela_plantas" id="dataTable" width="100%" cellspacing="5">
          <thead>
            <tr>
              <th>Nome</th>
              <th>Nome em Latim</th>
              <th>Descrição</th>
              <th>Cor Predominante</th>
              <th>Imagem</th>
              <th>Tipo</th>
            </tr>
          </thead>
          <?php

          include ("conexao.php");

          //ação sobre a tabela
          $sql = "SELECT Id_planta as ID, Nome_pt as Nome, Nome_lt as Nome_LT, Descricao, Cor_predominante as Cor, Imagem, Tipo, Estado FROM plantas";
          //echo $sql;
          $resultado = mysqli_query($ligaBD,$sql);
          if (!$resultado){
            echo "<br> Erro: Acesso negado da consulta da tabela";
          }
          //Nº de registos devolvidos na ação sobre a tabela
          $num_linhas = mysqli_num_rows($resultado);
          // Verifica se existem registos
          if ($num_linhas == 0){
            echo "Não existem registos para visualizar<br>";
          }
          // Faz pergunta sobre a tabela
          $existe = mysqli_query($ligaBD,$sql);
          //Nยบ de registos que resultam do SQL
          $num_registo = mysqli_num_rows($existe);
          if ($num_registo == 1){ // se existe user
            $registos = mysqli_fetch_array($existe);
            //$perfil = $registos['ID'];
          }
          //Escrita dos registos devolvidos pela ação sobre a tabela
          for ($i=0;$i<$num_linhas;$i++){
            $dados = mysqli_fetch_array($resultado);		//leitura de um registo devolvido

            if (!$dados){
              echo "<br> Erro: Leitura dos registos devolvidos pela ação sobre a BD";
            }
            echo '<tr>';

            echo '<td>'.$dados['Nome'].'</td>';
            echo '<td>'.$dados['Nome_LT'].'</td>';
            echo '<td>'.$dados['Descricao'].'</td>';
            echo '<td>'.$dados['Cor'].'</td>';
            ?>

            <td><a target="_blank" href="img/plantas/<?php echo $dados['Imagem'] ?>"><img src="img/plantas/<?php echo $dados['Imagem'] ?>" class="plantimg"></a></td>
            <?php
            switch($dados['Tipo']){
              case 1:
              echo '<td>'."Árvore".'</td>';
              break;

              case 2:
              echo '<td>'."Arbusto".'</td>';
              break;

              case 3:
              echo '<td>'."Não Definido".'</td>';
              break;
            }
            echo '</tr>';
          }
          ?>
        </table>
        <!-- /.container-fluid -->

      </main>

      <div class="right">

        <?php include ('right.php'); ?>

      </div>
    </div>

    <script src="js/script.js"></script>
    <script src="js/Plantas.js"></script>
    <script src="js/search_bar.js"></script>

  </body>

  </html>
