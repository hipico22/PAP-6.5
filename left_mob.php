
<div id="myNav" class="overlay1">
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
  <div class="overlay-content2">
    <a href="main.php" class="Home"><li>Home</li></a>
    <a class="openBtn" onclick="openSearch()"><li>Procurar</li></a>
    <a href="postar.php" ><li>Postar</li></a>
    <a href="perfil.php" ><li>Perfil</li></a>
    <a href="chat.php" ><li>PlantChat</li></a>
    <a href="plantas.php" ><li>Plantas</li></a>
    <a href="supp.php" ><li>Suporte</li></a>
    <a href="logout.php"><li>Logout</li></a>
  </div>
</div>

<span class="menubt" onclick="openNav()">&#9776;</span>

<script>
function openNav() {
  document.getElementById("myNav").style.width = "100%";
}

function closeNav() {
  document.getElementById("myNav").style.width = "0%";
}
</script>
