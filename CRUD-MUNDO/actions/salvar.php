<?php


include "../config/conexao.php";


$tabela=$_POST['tabela'];


unset($_POST['tabela']);



$campos=[];

$valores=[];



foreach($_POST as $campo=>$valor){


$campos[]=$campo;


$valores[]="'".$conn->real_escape_string($valor)."'";


}



$sql="

INSERT INTO $tabela

(
".implode(",",$campos)."
)

VALUES

(
".implode(",",$valores)."
)

";



if($conn->query($sql)){


echo "

<script>

alert('Cadastro realizado com sucesso!');

window.history.back();

</script>


";


}else{


echo "

<h2>Erro ao cadastrar</h2>

";

echo $conn->error;


}



?>