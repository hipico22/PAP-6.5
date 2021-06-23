
<div id="pagination">
        <!--Comenzamos con la paginaciÃ³n. Creamos el botÃ³n de ir hacia detrÃ¡s.-->
        <ul class="pagination d-flex justify-content-center">
          <!--Si el nÃºmero de pÃ¡gina es 1 o menos, no podremos ir hacia detrÃ¡s.-->
          <li class="page-item <?PHP if ($_GET['pagina'] <= 1) {
            echo "disabled";
          } ?>">
          <!--Si clickeamos en el botÃ³n de la flechita, quitarÃ¡ 1 a la pÃ¡gina -->
          <a class="page-link" href="main.php?pagina=<?PHP echo $_GET['pagina'] - 1 ?>">&laquo;</a>
        </li>

        <?PHP
        include ('conexao.php');
        $tudo = "SELECT * FROM post where Estado = 1 ORDER BY Dia DESC";
        $resultado1 = mysqli_query($ligaBD,$tudo);
        $count = mysqli_num_rows($resultado1);
        $total_paginas = $count / 5; //recebe o total de páginas dividindo o numero de post pelo numero de post por cada página
        $paginas = ceil($total_paginas); //Arredonda o valor de páginas
        for ($i = 0; $i < $paginas; $i++) { ?>
          <li class="page-item
          <?PHP if ($_GET['pagina'] == $i + 1) {
            echo "active";
          } ?>">
          <a class="page-link" href="main.php?pagina=<?PHP echo $i + 1 ?>">
            <?PHP
            echo $i + 1;
            ?>
          </a>
        </li>
        <?PHP
      };
      ?>
      <li class="page-item <?PHP if ($_GET['pagina'] >= $paginas) {
        echo "disabled";
      } ?>">
      <a class="page-link" disabled="disabled" href="main.php?pagina=<?PHP echo $_GET['pagina'] + 1 ?>">&raquo;</a>
    </li>
    </ul>
    </div>
