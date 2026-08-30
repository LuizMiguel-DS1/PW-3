<?php

include "../config/conexao.php";
include "../config/auth.php";

exigirLogin("login.php", "trocar_senha.php");

$result=$conn->query("SELECT * FROM governantes");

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



<h2>Cadastro de Governantes</h2>



<form action="../actions/salvar.php" method="POST">


<input type="hidden" name="tabela" value="governantes">



<label>
Nome

<input name="nome">

</label>



<label>
Partido

<input name="partido">

</label>



<label>
Nascimento

<input type="date" name="nascimento">

</label>



<label>
Idade

<input name="idade">

</label>



<label>
Inicio mandato

<input type="date" name="inicio_mandato">

</label>



<label>
Fim mandato

<input type="date" name="fim_mandato">

</label>




<button>
Cadastrar Governante
</button>


</form>





<table>


<thead>


<tr>

<th>Nome</th>
<th>Partido</th>
<th>Ação</th>

</tr>


</thead>


<tbody>



<?php while($g=$result->fetch_assoc()){ ?>


<tr>


<td><?=$g['nome']?></td>

<td><?=$g['partido']?></td>


<td>


<a class="delete"
onclick="return confirmar()"
href="../actions/excluir.php?tabela=governantes&id=<?=$g['id']?>">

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