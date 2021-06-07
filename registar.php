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

  <form action="autentica_registo.php" method="POST">
    <div class="form_inicio">
      <div class="form__group field">
        <input type="input" class="form__field" placeholder="Utilizador" name="utilizador" id='utilizador' required />
        <label for="name" class="form__label">Utilizador</label>
      </div>
      <div class="form__group field">
        <input type="password" class="form__field" placeholder="Senha" name="senha" id='senha' required />
        <label for="name" class="form__label">Senha</label>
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
        <input type="input" class="form__field" placeholder="Idade" name="idade" id='idade' required />
        <label for="name" class="form__label">Idade</label>
      </div>
      <div class="form__group field">
        <input type="input" class="form__field" placeholder="País" name="pais" id='pais' required />
        <label for="name" class="form__label">País</label>
      </div>
      <div class="form__group field">
        <button class="entrar" type="submit" value="Entrar">Registar</button>
      </div>
    </div>
  </form>
</body>
</html>
