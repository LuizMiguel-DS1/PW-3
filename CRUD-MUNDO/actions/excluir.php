<?php

include "../config/conexao.php";


$tabela=$_GET['tabela'];

$id=$_GET['id'];



$conn->query(

"DELETE FROM $tabela WHERE id=$id"

);



header(
"Location: ../index.php"
);


?>