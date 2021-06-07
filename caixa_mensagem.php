
<?php
include('conexao.php');
$sql = "SELECT * From mensagem Order By momento ASC";

$resultado = mysqli_query($ligaBD,$sql);
if (!$resultado){
  echo "<br> Erro: Acesso negado da consulta da tabela";
}
//Nº de registos devolvidos na ação sobre a tabela
$num_linhas = mysqli_num_rows($resultado);
// Verifica se existem registos
?>
<div id="box">
  <?php
  if ($num_linhas == 0){
    echo "Não existem Mensagens para visualizar<br>";
  }
  // Faz pergunta sobre a tabela
  $existe = mysqli_query($ligaBD,$sql);
  //Nยบ de registos que resultam do SQL
  $num_registo = mysqli_num_rows($existe);
  if ($num_registo == 1){ // se existe user
    $registos = mysqli_fetch_array($existe);
    //$perfil = $registos['ID'];
  }



  ?>

  <?php
  for ($i=0;$i<$num_linhas;$i++){

    $dados = mysqli_fetch_array($resultado);

    $id_user = $dados['sender_userid'];

    $sql2 = "SELECT * From utilizador Where Id_Utilizador = $id_user";

    $resultado2 = mysqli_query($ligaBD,$sql2);
    if (!$resultado2){
      echo "<br> Erro: Acesso negado da consulta da tabela";
    }

    $dados2 = mysqli_fetch_array($resultado2);
    ?>

    <div class="msg_chat">
      <span class="author"><?= $dados2['User'] ?>:</span>
      <span class="messsage-text"><?= $dados['msg'] ?></span>
    </div>

    <?php
  }
  ?>
</div>
