<?php

include "../config/conexao.php";
include "../config/auth.php";

exigirLogin("login.php", "trocar_senha.php");

$result=$conn->query("SELECT * FROM paises");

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


<h2>Cadastro de Países</h2>



<form action="../actions/salvar.php" method="POST">


<input type="hidden" name="tabela" value="paises">



<label>
Nome do país

<input 
type="text"
name="nome"
placeholder="Ex: Brasil"
required>

</label>



<label>
Continente


<select name="continente_id" required>


<option value="">
Selecione
</option>


<?php

$continentes=$conn->query(
"SELECT * FROM continentes"
);


while($c=$continentes->fetch_assoc()){


echo "

<option value='{$c['id']}'>

{$c['nome']}

</option>

";


}

?>


</select>


</label>





<label>
População

<input 
type="number"
name="populacao"
placeholder="Ex: 215000000">

</label>




<label>
Área km²

<input 
name="area"
placeholder="Ex: 8515767">

</label>




<label>
Idioma

<input 
name="idioma"
placeholder="Português">

</label>




<label>
Clima

<input 
name="clima"
placeholder="Tropical">

</label>




<label>
Regime

<input 
name="regime"
placeholder="República">

</label>




<label>
Moeda

<input 
name="moeda"
placeholder="Real">

</label>




<button>
Cadastrar País
</button>


</form>





<table>


<thead>

<tr>

<th>ID</th>
<th>Nome</th>
<th>Idioma</th>
<th>Ação</th>

</tr>

</thead>



<tbody>


<?php while($p=$result->fetch_assoc()){ ?>


<tr>


<td><?=$p['id']?></td>

<td><?=$p['nome']?></td>

<td><?=$p['idioma']?></td>



<td>


<a class="delete"
onclick="return confirmar()"
href="../actions/excluir.php?tabela=paises&id=<?=$p['id']?>">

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