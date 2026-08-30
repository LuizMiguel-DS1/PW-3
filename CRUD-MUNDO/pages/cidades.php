<?php

include "../config/conexao.php";
include "../config/auth.php";

exigirLogin("login.php", "trocar_senha.php");

$result=$conn->query(
"SELECT * FROM cidades"
);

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



<h2>Cadastro de Cidades</h2>



<form action="../actions/salvar.php" method="POST">


<input type="hidden" name="tabela" value="cidades">



<label>

Nome da cidade


<input
name="nome"
placeholder="São Paulo"
required>


</label>





<label>

País


<select name="pais_id" required>


<option value="">
Selecione
</option>



<?php


$paises=$conn->query(
"SELECT * FROM paises"
);



while($p=$paises->fetch_assoc()){


echo "

<option value='{$p['id']}'>

{$p['nome']}

</option>

";


}


?>


</select>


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

Clima

<input name="clima">


</label>




<label>

Fundação

<input 
type="date"
name="fundacao">


</label>




<button>

Cadastrar Cidade

</button>



</form>




<table>


<thead>


<tr>

<th>ID</th>
<th>Cidade</th>
<th>Clima</th>
<th>Ação</th>


</tr>


</thead>



<tbody>


<?php while($c=$result->fetch_assoc()){ ?>

<tr>


<td>
<?=$c['id']?>
</td>


<td>
<?=$c['nome']?>
</td>


<td>
<?=$c['clima']?>
</td>


<td>


<a class="delete"
onclick="return confirmar()"
href="../actions/excluir.php?tabela=cidades&id=<?=$c['id']?>">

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