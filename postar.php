<!-- Validação da sessão -->
<?php include ('valida.php'); ?>

<html>
<head>
<?php
include 'head.php';
?>
<link rel="stylesheet" href="css/postar.css"/>
</head>

<body onload="active()">

  <img class="backg" src="img/back.jpg">


  <!--<a href="main.php"><img class="logo" src="img/new-logo.png" width="300px" height="150px"></a>-->

  <div class="container1">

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
      include ('conexao.php');
      //Se clicar no botão publicar
      if (isset($_POST['publicar'])) {
        // Recebe o nome da imagem
        $imagem = $_FILES['imagem']['name'];
        // recebe a descrição
        $descricao = mysqli_real_escape_string($ligaBD, $_POST['descricao']);

        // pasta para a imagem
        $target = "css/".basename($imagem);

        $titulo = $_POST['titulo'];

        $ID = $_SESSION['Id_Utilizador'];

        $temp = explode(".", $imagem); //Divide o nome da imagem em dois, dividindo no ponto

        //$newfilename = $inicio . '.' . end($temp);
        // executa a query


        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $target)) {
          $msg = "Imagem carregada com sucesso!";

          $valor = rand();
          $newname = $temp[0].$valor.'.'.$temp[1];

              rename("css/$imagem", "img/posts/$newname"); //rename and move de file to de img file and give him a "unique" name

              $sql = "INSERT INTO post (Id_Utilizador, Titulo, Descricao, Imagem, Dia, Estado ) VALUES ('$ID','$titulo','$descricao','$newname',NOW(),1)";

              mysqli_query($ligaBD, $sql);

          header("Location: main.php");
        }else{
          $msg = "Erro ao Inserir Imagem";

        }

      }
      //$result = mysqli_query($ligaBD, "SELECT * FROM post");

      ?>

      <div class="post">
        <form method="POST" id="form5" action="postar.php" enctype="multipart/form-data">
          <h1>Título</h1>
          <input type="text" id="titulo" name="titulo">
          <h1>Fotografia</h1>
          <input type="file" accept=".jpg,.jpeg,.png" id="fotografia" name="imagem" class="form-control"
          onchange="validateFileType()" placeholder="Fotografia">
          <h1>Descrição</h1>
          <textarea cols="40" rows="5" id="descricao" name="descricao"></textarea>
          <br><br>
          <input type="submit" value="Publicar" class="publicar" name="publicar">
        </form>
      </div>

    </main>

    <div class="right">

      <?php include ('right.php'); ?>

    </div>
    </div>
    <script src="js/script.js"></script>
    <script src="js/Postar.js"></script>
    <script src="js/search_bar.js"></script>
  </body>

  </html>
