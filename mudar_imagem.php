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

<body>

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
        $target = "img/utilizadores/".basename($imagem);

        $ID = $_SESSION['Id_Utilizador'];

        $sql = "UPDATE utilizador SET Imagem = '$imagem' Where Id_Utilizador = $ID";

        // executa a query
        mysqli_query($ligaBD, $sql);

        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $target)) {
          $msg = "Imagem carregada com sucesso!";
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
