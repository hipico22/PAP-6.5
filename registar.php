<html>

<head>
  <!-- Icon do Site -->
  <link href="img/icon1.ico" rel="icon">

  <!-- Titulo da Página -->
  <title>GreenBook</title>

  <!-- Ficheiro que define o estilo do Form -->
  <link href="css/form.css" rel="stylesheet">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>

  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>

</head>

<body>

  <!-- https://codepen.io/lucasyem/pen/ZEEYKdj   Sites em que me inspirei para a realização do formulário -->
  <!-- https://codepen.io/kathykato/pen/gOOjgmP -->
  <!-- https://codepen.io/milanraring/pen/QWwyLdp -->


  <?php
  if(isset($_GET['erro']))
  {
    if($_GET['erro']==5){
      include 'alert.php'; //Erro ao Registar
    }
  }
  ?>
  <div class="form_inicio">
    <form action="autentica_registo.php" method="POST">

      <div class="form__group field">
        <input type="input" class="form__field" placeholder="Utilizador" name="utilizador" id='utilizador' required />
        <label for="name" class="form__label">Utilizador</label>
      </div>
      <div class="form__group field">
        <input type="password" class="form__field" placeholder="Senha" name="senha" id='senha' required />
        <label for="name" class="form__label">Senha</label>
        <div class="show_pass">
          <input type="checkbox" onclick="myFunction()">Mostrar Senha
        </div>
      </div>
      <div class="form__group field">
        <input type="input" class="form__field" placeholder="Nome" name="nome" id='nome' required />
        <label for="name" class="form__label">Nome</label>
      </div>
      <div class="form__group field">
        <input type="input" class="form__field" placeholder="Email" name="email" id='email' required />
        <label for="name" class="form__label">Email</label>
      </div>
      <div class="form__group field">
        <input type="number" class="form__field" placeholder="Idade" name="idade" id='idade'/>
        <label for="name" class="form__label">Idade</label>
      </div>
      <div class="form__group field">
        <input type="input" class="form__field" placeholder="País" name="pais" id='pais'/>
        <label for="name" class="form__label">País</label>
      </div>
      <div class="form__group field">
        <button class="entrar" type="submit" value="Entrar">Registar</button><br>
        <div class="ja_conta">Já tem conta? <a href="index.php"> Entra. </a></div>
      </div>
    </form>
  </div>

  <script>
  function myFunction() {
    var val = document.getElementById("senha");
    if (val.type === "password") {
      val.type = "text";
    } else {
      val.type = "password";
    }
  }
  </script>

</body>
</html>
