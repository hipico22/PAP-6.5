<!-- Validação da sessão -->
<?php include ('valida.php'); ?>

<html>
<head>
  <?php
  include 'head.php';
  ?>
</head>

<body onload="active()">

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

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

      <div id="content">

        <script>

        //////////////////////////////////////
        function scroll(){ //Função para dar scroll no chat
          $("#message-box").scrollTop($("#message-box")[0].scrollHeight);
          //Dá scroll no elemento com o ID "message-box"
        }
        //Parte para dar refresh na caixa
        setInterval(refreshMessages, 400);
        function refreshMessages() { 

          $.ajax({
            url: 'caixa_mensagem.php', //Chama caixa_mensagem.php
            type: 'GET',  //Tipo de Envio de dados
            dataType: 'html', //Tipo de dados
            success: function(data) {
              $('#box').html(data); // Mostra os dados

            },
            error: function() {
              $('#box').prepend('Erro a carregar mensagem'); //Erro a carregar os dados
            }
          });
        }
        </script>

        <div id="message-box">
          <?php
          include 'caixa_mensagem.php';
          ?>
        </div>
        <form id="fupForm" name="form1" method="post">
          <input type="text" class="text-box" id="msg" name="msg" onkeyup="scroll();" placeholder="Mensagem"> 
          <input type="button" name="save" value="Enviar" class="btnsub2" id="butsave">
        </div>
      </form>

      <script>

      ////////////////////////////////////////////////////
      //Parte do Insert

      $(document).ready(function() { //Quando a página carrega
        var div = document.getElementById('message-box');
        div.scrollTop = div.scrollHeight - div.clientHeight; //Para dar scroll down
        $('#butsave').on('click', function() {
          $("#butsave").attr("disabled", "disabled");
          scroll();
          var msg = $('#msg').val(); //Recebe o valor da mensagem
          //window.alert(msg);
          if(msg!=""){
            $.ajax({
              url: "enviar_mensagem.php", //Chama o enviar_mensagem que vai tratar da mensagem
              type: "POST", //Tipo de envio
              data: {
                msg: msg  //A mensagem
              },
              cache: false,
              success: function(dataResult){
                var dataResult = JSON.parse(dataResult);
                if(dataResult.statusCode==200){
                  $("#butsave").removeAttr("disabled");
                  $('#fupForm').find('input:text').val('');
                  $("#success").show();
                  $('#success').html('Dados adicionados com sucesso!');
                }
                else if(dataResult.statusCode==201){
                  alert("Erro!");
                }
              }
            });
          }
          else{
            alert('Escreva uma mensagem.');
          }
        });
      });
      </script>


    </main>
    <div class="right">

      <?php include ('right.php'); ?>

    </div>
  </div>

  <script src="js/script.js"></script>
  <script src="js/PlantChat.js"></script>
  <script src="js/search_bar.js"></script>

</body>

</html>
