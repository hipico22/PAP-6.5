<!-- Validação da sessão -->
<?php include ('valida.php'); ?>

<html>
<head>
  <?php
  include 'head.php';
  ?>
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

      <div class="post">

        <h1>Contactos:</h1>
        <p>Email: hipico2003@gmail.com</p>
        <p>Instagram: @hipico_tf</p>
      </div>

    </main>

    <div class="right">

      <?php include ('right.php'); ?>

    </div>

  </div>

  <script src="js/script.js"></script>
  <script src="js/Suporte.js"></script>
  <script src="js/search_bar.js"></script>

</body>

</html>
