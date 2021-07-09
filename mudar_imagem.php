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
      if (isset($_POST['Alterar'])) {
        // Recebe o nome da imagem
        $imagem = $_FILES['imagem']['name'];

        // pasta para a imagem
        $target = "css/".basename($imagem);

        $ID = $_SESSION['Id_Utilizador'];

        $temp = explode(".", $imagem);

        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $target)) {
          $msg = "Imagem carregada com sucesso!";

          $valor = rand();
          $newname = $temp[0].$valor.'.'.$temp[1];

          rename("css/$imagem", "img/utilizadores/$newname"); //rename and move de file to de img file and give him a "unique" name

          $sql = "UPDATE utilizador SET Imagem = '$newname' Where Id_Utilizador = $ID";

          // executa a query
          mysqli_query($ligaBD, $sql);

          header("Location: perfil.php");
        }else{
          $msg = "Erro ao Inserir Imagem";
          alert("Erro ao mudar a imagem!");
        }
      }
      //$result = mysqli_query($ligaBD, "SELECT * FROM post");

      ?>

      <div class="post">
        <form method="POST" action="mudar_imagem.php" enctype="multipart/form-data">
          <h1>Nova Foto de Perfil</h1>
          <p>Fotografia</p>
          <input type="file" accept=".jpg,.jpeg,.png" id="fotografia" name="imagem" class="form-control"
          onchange="validateFileType()" placeholder="Fotografia">
          <br><br>
          <input type="submit" value="Alterar Foto" name="Alterar" class="publicar">
        </form>
      </div>

    </main>

    <div class="right">

      <?php include ('right.php'); ?>

    </div>


    <script src="js/script.js"></script>
    <script src="js/search_bar.js"></script>

  </body>

  </html>
