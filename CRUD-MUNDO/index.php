<?php

include "config/auth.php";

exigirLogin("pages/login.php", "pages/trocar_senha.php");

?>
<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>CRUD Mundo</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>


<body>


<nav>


<h1>🌎 Mundo</h1>


<a href="index.php">Dashboard</a>

<a href="pages/paises.php">Países</a>

<a href="pages/cidades.php">Cidades</a>

<a href="pages/continentes.php">Continentes</a>

<a href="pages/governantes.php">Governantes</a>


<div class="nav-user">

<span>👤 <?= htmlspecialchars($_SESSION['usuario_nome']) ?></span>

<a href="actions/logout.php" class="logout-link">Sair</a>

</div>


</nav>



<main>


<h2>Dashboard</h2>


<div class="cards">


<div class="card">

<h3>Países</h3>

<p>Cadastre e gerencie países</p>

</div>


<div class="card">

<h3>Cidades</h3>

<p>Controle cidades do mundo</p>

</div>


<div class="card">

<h3>Continentes</h3>

<p>Organização territorial</p>

</div>


<div class="card">

<h3>Governantes</h3>

<p>Administração política</p>

</div>


</div>


</main>



</body>

</html>
