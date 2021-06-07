
<html>

<head>
  <!-- Icon do Site -->
  <link href="img/icon1.ico" rel="icon">

  <!-- Titulo da Página -->
  <title>GreenBook</title>

  <!-- Ficheiro que define o estilo do Form -->
  <link href="css/form.css" rel="stylesheet">

</head>

<body>

  <!-- https://codepen.io/lucasyem/pen/ZEEYKdj   Site do Form -->
  <!-- https://codepen.io/kathykato/pen/gOOjgmP -->
  <!-- https://codepen.io/milanraring/pen/QWwyLdp -->

  <div class="total">
    <div class="form_inicio">
      <form action="autentica_login.php" method="POST">

        <div class="form__group field">
          <input type="input" class="form__field" placeholder="Utilizador" name="utilizador" id='utilizador' required />
          <label for="name" class="form__label">Utilizador</label>
        </div>
        <div class="form__group field">
          <input type="password" class="form__field" placeholder="Senha" name="senha" id='senha' required />
          <label for="name" class="form__label">Senha</label>
        </div>
        <div class="form__group field">
          <button class="entrar" type="submit" value="Entrar">Entrar</button>
        </div>

      </form>
      <div class="reg">
        Não tens conta? <a href="registar.php"> Regista-te. </a>
      </div>
    </div>

  </div>

</body>
</html>
