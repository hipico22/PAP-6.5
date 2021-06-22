
<div id="myNav" class="overlay1">
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
  <div class="overlay-content2">
    <a href="main.php" class="Home"><li>Home</li></a>
    <a class="openBtn" onclick="openSearch(); closeNav();"><li>Procurar</li></a>
    <a href="postar.php" onclick="closeNav()"><li>Postar</li></a>
    <a href="perfil.php" onclick="closeNav()"><li>Perfil</li></a>
    <a href="chat.php" onclick="closeNav()"><li>PlantChat</li></a>
    <a href="plantas.php" onclick="closeNav()"><li>Plantas</li></a>
    <a href="supp.php" onclick="closeNav()"><li>Suporte</li></a>
    <a href="logout.php" onclick="closeNav()"><li>Logout</li></a>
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
