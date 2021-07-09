<?php

include('valida.php');
include("ligacaobd.php");
$data = json_decode(stripslashes($_POST['data']));
    $i=0;
    while($i<sizeof($data)){
        $query = "UPDATE utilizador SET Estado = 2 WHERE Id_Utilizador = ".$data[$i].""; 

        $result = mysqli_query($ligaBD,$query);
        $i++;
    }
    if($i==sizeof($data)){
        echo $query;
    }
?>
