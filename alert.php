<?php
if($_GET['erro']==4){
echo '<div class="d-flex justify-content-center alert alert-danger alert-dismissible fade show encima" role="alert">
  User ou Password incorretas!
</div>';
}elseif ($_GET['erro']==5) {
  echo '<div class="d-flex justify-content-center alert alert-danger alert-dismissible fade show encima" role="alert">
    Email ou User já existem!
  </div>';
}
?>
