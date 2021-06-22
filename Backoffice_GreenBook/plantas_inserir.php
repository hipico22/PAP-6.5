<!DOCTYPE html>
<?php
	include ('valida.php');
?>	
<html lang="en">

<head>
<?php
include ('head.php');
?>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

    <?php
include ('nav.php'); //NAV esquerdo
?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include ('topbar.php'); ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Plantas</h1>
                    <!--
                    <p class="mb-4">Insira 
                            </p>
-->
                    <!-- DataTales Example -->
                    <div class="container">
                        <div class="card card-register mx-auto mt-5">
                            <div class="card-header" >Inserir Planta</div>
                                <div class="card-body">

                                <?php
                                    include ('ligacaobd.php');
                                    //Se clicar no botão publicar
                                    if (isset($_POST['publicar'])) {
                                        // Recebe o nome da imagem
                                        $imagem = $_FILES['imagem']['name'];
                                        // recebe a descrição

                                        // pasta para a imagem
                                        $target = "../img/plantas/".basename($imagem);
                                        

                                        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $target)) {
                                            $msg = "Imagem carregada com sucesso!";
                                        }else{
                                            $msg = "Erro ao Inserir Imagem";
                                        }

                                     

                                                include("ligacaobd.php");
                                                //captar as variáveis do array superglobal POST)
                                                    $Nome = $_POST['nome'];
                                                    $Nome_LT = $_POST['nome_lt'];
                                                    $Descricao = $_POST['descricao'];
                                                    $Cor = $_POST['cor'];
                                                    $Imagem = $_POST['imagem'];
                                                    $Tipo = $_POST['tipo'];
                                                    $Estado = $_POST['estado'];
                                                


                                                $sql = "SELECT Nome_pt FROM plantas WHERE Nome_pt = '$Nome'";	//Verifica se já existe um registo com o mesmo nome					
                                                $ligaBD->next_result();
                                                $resultado = mysqli_query($ligaBD,$sql);
                                                //guarda o nº de registos devolvidos
                                                $num_linhas = mysqli_num_rows($resultado);

                                                //se forem devolvidos ZERO registos, então não existe registo igual na BD
                                                if($num_linhas ==0){

                                                    $sql="INSERT INTO `plantas`(`Nome_pt`, `Nome_lt`, `Descricao`, `Cor_predominante`, `Imagem`, `Tipo`, `Estado`) 
                                                                VALUES ('$Nome', '$Nome_LT', '$Descricao', '$Cor', '$Imagem', '$Tipo','$Estado')";

                                                    $faz_insere_registo = mysqli_query($ligaBD,$sql);
                                                    $ligaBD->next_result();	
                                                    if (!$faz_insere_registo){
                                                        echo "Erro a inserir registo!";
                                                    }
                                                    else{
                                                        echo "Planta inserido com sucesso";
                                                    }	
                                                }
                                                else{ //se existem registos com email e user inseridos no formulário
                                                    echo "A planta com o nome ".$Nome." já se encontra registada!<br>";
                                                }
                                               
                                    }
                                    ?>

                               
                                    <form name="form" method="POST" action="plantas_inserir.php" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <div class="form-row">
                                                <div class="col-md-12">
                                                    <div class="form-label-group">
                                                        <input type="text" id="nome" name="nome" class="form-control" placeholder="Nome" required="required" autofocus="autofocus">
                                                        <!--<label for="nome">Nome</label>-->
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                            <div class="form-row">
                                                <div class="col-md-12">
                                                    <div class="form-label-group">
                                                        <input type="text" id="nome" name="nome_lt" class="form-control" placeholder="Nome Latim" required="required">
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                            <div class="form-row">
                                                <div class="col-md-12">
                                                    <div class="form-label-group">
                                                        <input type="text" id="nome" name="descricao" class="form-control" placeholder="Descrição" required="required">
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                            <div class="form-row">
                                                <div class="col-md-12">
                                                    <div class="form-label-group">
                                                        <input type="text" id="nome" name="cor" class="form-control" placeholder="Cor Predominante" required="required">
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                            <br>
                                            <div>
                                            <input type="file" accept=".jpg,.jpeg,.png" id="imagem" name="imagem" class="form-control"
                                            onchange="validateFileType()" placeholder="Imagem">
                                            </div>
                                            <br>
                                            <select name="tipo">

                                                <option>Tipo de Planta</option>
                                                <?php
                                                include ('ligacaobd.php');
                                                $result_tipo = "SELECT * FROM tipo_planta";
                                                $resultado_tipo = mysqli_query($ligaBD, $result_tipo);
                                                while($row_tipo = mysqli_fetch_assoc($resultado_tipo)){
                                                    ?>
                                                <option value="<?php echo $row_tipo['Id_tipo_planta']; ?>">
                                                <?php echo $row_tipo['tipo_planta']; ?>
                                                </option> <?php
                                                } 
                                                ?>
                                            </select>
                                            <br><br>
                                            <div class="col-md-12">
                                                <div class="form-label-group">
                                                        <input type="radio" name="estado" value="1" required="required">Ativado<br>
                                                        <input type="radio" name="estado" value="2">Desativado<br>			
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                        <input class="btn btn-primary btn-block" type="submit" class="button" value="Inserir Planta" name="publicar"></input>
                                        <div>
                                            <table>
                                                <tr>
                                                    <td>
                                                        <div>
                                                            <input align="right" type="reset" class="btn btn-secondary" value="Repor tudo" ></input>					
                                                        </div>
                                                    </td>    
                                                </tr>
                                            </table>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                 
            <!-- End of Main Content -->

                    </div>
        <!-- End of Content Wrapper -->

                </div>
            </div>
        </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>


    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/datatables-demo.js"></script>

</body>

</html>