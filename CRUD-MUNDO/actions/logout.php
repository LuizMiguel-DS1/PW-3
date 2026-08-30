<?php

include "../config/conexao.php";
include "../config/auth.php";

if (!empty($_SESSION['usuario_id'])) {
    registrarLog($conn, $_SESSION['usuario_id'], $_SESSION['usuario_nome'], "Logout realizado");
}

session_unset();
session_destroy();

header("Location: ../pages/login.php");
exit;
