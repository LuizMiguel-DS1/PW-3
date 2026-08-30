<?php

include "../config/conexao.php";
include "../config/auth.php";

exigirLogin("../pages/login.php", "../pages/trocar_senha.php");

$novaSenha = $_POST['nova_senha'] ?? '';
$confirmarSenha = $_POST['confirmar_senha'] ?? '';

if (strlen($novaSenha) < 6) {
    header("Location: ../pages/trocar_senha.php?erro=" . urlencode("A senha deve ter pelo menos 6 caracteres."));
    exit;
}

if ($novaSenha !== $confirmarSenha) {
    header("Location: ../pages/trocar_senha.php?erro=" . urlencode("As senhas não coincidem."));
    exit;
}

$hash = password_hash($novaSenha, PASSWORD_DEFAULT);
$id = (int) $_SESSION['usuario_id'];

$conn->query("UPDATE usuarios SET senha = '$hash', primeiro_acesso = 0 WHERE id = $id");

unset($_SESSION['forcar_troca_senha']);

registrarLog($conn, $id, $_SESSION['usuario_nome'], "Senha alterada com sucesso");

header("Location: ../index.php");
exit;
