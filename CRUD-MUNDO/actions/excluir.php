<?php

include "../config/conexao.php";
include "../config/auth.php";

exigirLogin("../pages/login.php", "../pages/trocar_senha.php");

$tabela = $_GET['tabela'];
$id = (int) $_GET['id'];

$tabelasPermitidas = ['paises', 'cidades', 'continentes', 'governantes'];

if (!in_array($tabela, $tabelasPermitidas, true)) {
    die("Tabela inválida.");
}

$conn->query(
    "DELETE FROM $tabela WHERE id=$id"
);

registrarLog($conn, $_SESSION['usuario_id'], $_SESSION['usuario_nome'], "Registro #$id excluído de '$tabela'");

header(
    "Location: ../index.php"
);

?>
