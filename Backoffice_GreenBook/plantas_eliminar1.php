<!DOCTYPE html>
<?php
	include ('valida.php');
?>	
<html lang="pt-pt">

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
                    <h1 class="h3 mb-2 text-gray-800">Eliminar Plantas</h1>
                    <!--<p class="mb-4">Editar
                            </p>
-->
                    <!-- DataTales Example -->
                    <div id="content-wrapper">

<div class="container-fluid">
    <div class="card mb-3">
        <div class="card-header">
            Eliminar Plantas</div>
        <div class="card-body">
            <div class="table-responsive">
                
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead> 
                            <tr>
                                <th>Opção</th>
                                <th>Id</th>
                                <th>Nome</th>
                                <th>Nome Latim</th>
                                <th>Descrição</th>
                                <th>Cor</th>
                                <th>Imagem</th>
                                <th>Tipo</th>
                                <th>Estado</th> 
                            </tr>
                        </thead>
                        <?php
                            include("ligacaobd.php");	
                            //ação sobre a tabela
                            $sql = "SELECT * FROM `plantas` where Estado = 1";
                            
                            $resultado = mysqli_query($ligaBD,$sql);

                            if (!$resultado){
                                echo "<br> Erro: Acesso negado da consulta da tabela";
                                echo "<br";
                            }	
                            //Nº de registos devolvidos na ação sobre a tabela
                            $num_linhas = mysqli_num_rows($resultado);
                            // Verifica se existem registos
                            if ($num_linhas == 0){
                                //echo "Não existem registos para visualizar<br>";
                                //echo "<br";	
                            }
                    
                            // Faz pergunta sobre a tabela
                            $existe = mysqli_query($ligaBD,$sql);
                            
                            //Nยบ de registos que resultam do SQL
                            $num_registo = mysqli_num_rows($existe);	
                            if ($num_registo == 1){ // se existe user
                                $registos = mysqli_fetch_array($existe);
                                //$perfil = $registos['ID'];
                            }

                            //Escrita dos registos devolvidos pela ação sobre a tabela
                            for ($i=0;$i<$num_linhas;$i++){
                                $dados = mysqli_fetch_array($resultado);		//leitura de um registo devolvido	
                                
                                if (!$dados){
                                    echo "<br> Erro: Leitura dos registos devolvidos pela ação sobre a BD";
                                    
                                }	
                                echo '<tr>';
                                echo '<td><input type="checkbox" name="check_edit" id="check_edit" value="'.$dados["Id_planta"].'"></td>';
                                echo '<td>'.$dados['Id_planta'].'</td>';
                                echo '<td>'.$dados['Nome_pt'].'</td>';
                                echo '<td>'.$dados['Nome_lt'].'</td>';
                                echo '<td>'.$dados['Descricao'].'</td>';
                                echo '<td>'.$dados['Cor_predominante'].'</td>';
                                echo '<td>'.$dados['Imagem'].'</td>';
                                switch($dados['Tipo']){
                                    case 1:
                                        echo '<td>'."Árvore".'</td>';
                                    break;
                                    
                                    case 2:
                                        echo '<td>'."Arbusto".'</td>';
                                    break;
            
                                    case 3:
                                        echo '<td>'."Não Definido".'</td>';
                                    break;
                                }
                                if($dados['Estado']==1){
                                    echo '<td>'."Ativo".'</td>';
                                }else{
                                    echo '<td>'."Desativado".'</td>';
                                }
                                //echo "<td><a href='plantas_eliminar2.php?Id=".$dados['id']."'>Eliminar</a></td>";
                                
                                echo '</tr>';
                            }	
                            ?>	
                        
          <!-- DataTables Example -->
                    </table>
                <button type="button" align="right" id="btn_eliminar" class="btn btn-secondary"  name="btn_eliminar" >Eliminar</button>
            </div> 
        </div>	
    </div>
</div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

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

                                <!-- Demo scripts for this page-->
    <script src="js/demo/datatables-demo.js"></script>
	<script>
		$(function() {
			var searchIDs = [];
			$('input[type="checkbox"]').bind('click', function() {
			if ($(this).is(':checked')) {
				searchIDs.push($(this).val());
				$("#btn_eliminar").attr("disabled", false);
				console.log(searchIDs);
			} else {
				var index = searchIDs.indexOf($(this).val());
				searchIDs.splice(index, 1);
				console.log(searchIDs.length);
			}
		});
			$('#btn_eliminar').click(function() {
				if (!window.confirm("Tem a certeza que pretende eliminar a planta selecionada?")) {
					alert("Eliminação Cancelada!");
				} else {
					var jsonString = JSON.stringify(searchIDs);
					$.ajax({
						type: "POST",
						data: {
							data: jsonString
						},
						url: "plantas_eliminar2.php",
							success: function(msg) {
							alert("Eliminação efetuado com sucesso!");	
							window.location.href = 'plantas_eliminar1.php';
						}
					});
				}
			});
		});
	</script>

</body>

</html>