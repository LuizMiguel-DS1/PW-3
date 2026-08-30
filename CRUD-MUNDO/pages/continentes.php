<?php

include "../config/conexao.php";
include "../config/auth.php";

exigirLogin("login.php", "trocar_senha.php");

$result=$conn->query("SELECT * FROM continentes");

?>


<!DOCTYPE html>

<html>

<head>

<link rel="stylesheet" href="../assets/css/style.css">

</head>


<body>



<nav>

<h1>🌎 Mundo</h1>

<a href="../index.php">Dashboard</a>
<a href="paises.php">Países</a>
<a href="cidades.php">Cidades</a>
<a href="continentes.php">Continentes</a>
<a href="governantes.php">Governantes</a>

<div class="nav-user">

<span>👤 <?= htmlspecialchars($_SESSION['usuario_nome']) ?></span>

<a href="../actions/logout.php" class="logout-link">Sair</a>

</div>

</nav>



<main>



<h2>Cadastro de Continentes</h2>



<form action="../actions/salvar.php" method="POST">


<input type="hidden" name="tabela" value="continentes">



<label>
Nome

<input name="nome">

</label>



<label>
População

<input name="populacao">

</label>



<label>
Área

<input name="area">

</label>



<label>
Total países

<input name="total_paises">

</label>



<button>
Cadastrar Continente
</button>



</form>





<table>


<thead>

<tr>

<th>ID</th>
<th>Nome</th>
<th>Ação</th>

</tr>


</thead>


<tbody>


<?php while($c=$result->fetch_assoc()){ ?>


<tr>


<td><?=$c['id']?></td>


<td><?=$c['nome']?></td>


<td>


<a class="delete"
onclick="return confirmar()"
href="../actions/excluir.php?tabela=continentes&id=<?=$c['id']?>">

Excluir

</a>


</td>


</tr>


<?php } ?>


</tbody>


</table>



</main>


<script src="../assets/js/script.js"></script>


</body>

</html>