<!DOCTYPE html>
<?php
	include('valida.php');
?>	
<html lang="pt-pt">

<head>
<?php
include('head.php');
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
                    <h1 class="h3 mb-2 text-gray-800">Inserir Planta</h1>
                    <!--
                    <p class="mb-4">Insira 
                            </p>
-->
<div id="content-wrapper">
		<div align ='center'>
		<?php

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
		?>
			<form name="form4" method="POST" action="plantas_mostrar.php" align='center' onsubmit="return validateForm()">
					<div class="group"></div>
					<input type="submit" class="btn btn-secondary"  value="Confirmar"/>
			</form>
		</div>
        <!-- /.container-fluid -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="logout.php">Logout</a>
                </div>
            </div>
        </div>
    </div>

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