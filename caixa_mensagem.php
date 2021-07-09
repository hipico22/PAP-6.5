
<?php
include('conexao.php'); //Ligação com a base de dados
$sql = "SELECT * From mensagem Order By momento ASC"; 
//Query que faz o Select de todas as mensagen da mais recente para a mais antiga

$resultado = mysqli_query($ligaBD,$sql); //Executa a Query

if (!$resultado){
  echo "<br> Erro: Acesso negado da consulta da tabela";
}
//Nº de registos devolvidos na ação sobre a tabela
$num_linhas = mysqli_num_rows($resultado);
// Verifica se existem registos
?>
<div id="box"> <!--Caixa do chat que vai estar constantemente a atualizar-->
  <?php
  if ($num_linhas == 0){
    echo "Não existem Mensagens para visualizar<br>";
  }

  for ($i=0;$i<$num_linhas;$i++){

    $dados = mysqli_fetch_array($resultado);

    $id_user = $dados['sender_userid'];

    $sql2 = "SELECT * From utilizador Where Id_Utilizador = $id_user"; //Select para receber os dados do utilizador

    $resultado2 = mysqli_query($ligaBD,$sql2); 
    if (!$resultado2){
      echo "<br> Erro: Acesso negado da consulta da tabela";
    }

    $dados2 = mysqli_fetch_array($resultado2);
    ?>

    <div class="msg_chat">
      <span class="author"><?= $dados2['User'] ?>:</span> <!-- Autor da mensagem -->
      <span class="messsage-text"><?= $dados['msg'] ?></span> <!-- Mensagem -->
    </div>   
    <?php } ?> 
</div>
