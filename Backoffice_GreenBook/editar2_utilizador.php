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
                    <h1 class="h3 mb-2 text-gray-800">Editar Planta</h1>
                    <!--<p class="mb-4">Editar
                            </p>
-->
                    <!-- DataTales Example -->
                    <div id="content-wrapper">
		<div class="container">
			<div class="card card-register mx-auto mt-5">
				<div class="card-header" >Tabela Plantas</div>
					<div class="card-body">
						<?php
							//ligar a base de dados
							include ("ligacaobd.php");
							// seleciona registos com email ou user igual aos inseridos no formulário		
							$id= $_GET['Id'];
							$sql="SELECT * FROM utilizador 
									WHERE Id_Utilizador = '$id'";
							
							$ligaBD->next_result();		
							$resultado = mysqli_query($ligaBD,$sql);
							if (!$resultado){
								echo "<br> Erro: Acesso negado da consulta da tabela";
								exit;
							}	
							
							//Nº de registos devolvidos na ação sobre a tabela
							$num_linhas = mysqli_num_rows($resultado);
							
							// Verifica se existem registos
							if ($num_linhas == 0){
								echo "Não existem registos para listar<br>";
								exit;		
							}
							
							$dados = mysqli_fetch_array($resultado);
							
								if (!$dados){
									echo "<br> Erro: Leitura dos registos devolvidos pela ação sobre a BD";
									exit;
								}	
								$ligaBD->next_result();
								$Nome = $dados['Nome'];
								$User = $dados['User'];
								$Email = $dados['Email'];
                                $Idade = $dados['Idade'];
								$Imagem = $dados['Imagem'];
                                $Pais = $dados['Pais'];
                                $Criacao = $dados['Criacao'];
								$Estado = $dados['Estado'];							
								
						?>			
                        	
						<form name="form" method="POST" action="editado_utilizador.php" enctype="multipart/form-data" onsubmit="return validateForm()">
							<div class="form-group">
									<div class="form-row">
										<div class="col-md-12">
											<div class="form-label-group">
												<input type="number" id="id" name="id"  value="<?php echo $id;?>" class="form-control" placeholder="Id" readonly="readonly">
												<label>Id Utilizador</label>
											</div>
											<br>
											<div class="form-label-group">
												<input type="text" id="nome" name="nome"  value="<?php echo $Nome;?>" class="form-control" placeholder="Nome" required="required" autofocus="autofocus">
												<label>Nome</label>
											</div>
                                            <br>
											<div class="form-label-group">
												<input type="text" id="nome" name="user"  value="<?php echo $User;?>" class="form-control" placeholder="User" required="required" autofocus="autofocus">
												<label>User</label>
											</div>
                                            <br>
											<div class="form-label-group">
												<input type="text" id="nome" name="email"  value="<?php echo $Email;?>" class="form-control" placeholder="Email" required="required" autofocus="autofocus">
												<label>Email</label>
											</div>
                                            <br>
											<div class="form-label-group">
												<input type="number" id="nome" name="idade"  value="<?php echo $Idade;?>" class="form-control" placeholder="Idade" required="required" autofocus="autofocus">
												<label>Idade</label>
											</div>
                                            <br>
											<div class="form-label-group">
												<input type="text" id="nome" name="imagem"  value="<?php echo $Imagem;?>" class="form-control" placeholder="Imagem" required="required" autofocus="autofocus">
												<label>Imagem</label>
											</div>
                                            <br>
                                            <div class="form-label-group">
												<input type="text" id="nome" name="pais"  value="<?php echo $Pais;?>" class="form-control" placeholder="Pais" required="required" autofocus="autofocus">
												<label>Pais</label>
											</div>
                                            <br>
                                            <div class="form-label-group">
												<input type="text" id="nome" name="criacao"  value="<?php echo $Criacao;?>" class="form-control" placeholder="Criação" required="required" autofocus="autofocus">
												<label>Criação</label>
											</div>
                                            <br>
										<div class="col-md-12">
											<div class="form-label-group" required="required">
												<?php
												$queryEstado = "Select * From estado";
												$result = mysqli_query($ligaBD,$queryEstado);					
												?>
												<select name="estado"> 
													<?php
                                                    echo $dados['Nome_Estado'];
														while($row = mysqli_fetch_array($result)){
															if($row['Id_Estado']==$dados['Nome_Estado']){
																echo '<option selected value="'.$row['Id_Estado'].'">'.$row['Nome_Estado'].'</option>';
															}else{
																echo '<option value="'.$row['Id_Estado'].'">'.$row['Nome_Estado'].'</option>';
															}
														}
													?>											
												</select>
											</div>
										</div>
										<br>
									</div>
							</div>
							<input class="btn btn-primary btn-block" type="submit" value="Editar Utilizador"></input>
							<div>
								<table>
									<tr>
									<td>
										<div>
											<input align="right" type="reset" class="btn btn-secondary" value="Repor tudo" ></input>
											
										</div>
									</td>
									<td>
										<div>
											<a href="editar1_utilizador.php">
												<input align="right" type="button" class="btn btn-secondary" value="Voltar"></input>
											</a>
										</div>
									</td>       
									</tr>
								</table>
							</div>		
						</form>
					</div>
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

</body>

</html>