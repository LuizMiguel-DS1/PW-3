<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "../config/conexao.php";
include "../config/auth.php";

$usuario = trim($_POST['usuario'] ?? '');
$senha = $_POST['senha'] ?? '';

if ($usuario === '' || $senha === '') {
    header("Location: ../pages/login.php?erro=" . urlencode("Informe usuário e senha."));
    exit;
}

$usuarioEscapado = $conn->real_escape_string($usuario);
$result = $conn->query("SELECT * FROM usuarios WHERE usuario = '$usuarioEscapado'");
$dados = $result ? $result->fetch_assoc() : null;

// Usuário não existe
if (!$dados) {
    registrarLog($conn, null, $usuario, "Tentativa de login com usuário inexistente ('$usuario')");
    header("Location: ../pages/login.php?erro=" . urlencode("Usuário ou senha inválidos."));
    exit;
}

// Conta já bloqueada
if ((int) $dados['bloqueado'] === 1) {
    registrarLog($conn, $dados['id'], $dados['nome'], "Tentativa de login em conta bloqueada");
    header("Location: ../pages/login.php?erro=" . urlencode("Conta bloqueada após 3 tentativas incorretas. Fale com o administrador do sistema."));
    exit;
}

// Senha incorreta
if (!password_verify($senha, $dados['senha'])) {

    $tentativas = (int) $dados['tentativas'] + 1;

    if ($tentativas >= 3) {
        $conn->query("UPDATE usuarios SET tentativas = $tentativas, bloqueado = 1 WHERE id = {$dados['id']}");
        registrarLog($conn, $dados['id'], $dados['nome'], "Conta bloqueada após 3 tentativas de senha incorreta");
        header("Location: ../pages/login.php?erro=" . urlencode("Senha incorreta. Sua conta foi bloqueada após 3 tentativas."));
    } else {
        $conn->query("UPDATE usuarios SET tentativas = $tentativas WHERE id = {$dados['id']}");
        registrarLog($conn, $dados['id'], $dados['nome'], "Tentativa de login com senha incorreta ($tentativas/3)");
        $restantes = 3 - $tentativas;
        header("Location: ../pages/login.php?erro=" . urlencode("Senha incorreta. Você tem mais $restantes tentativa(s) antes do bloqueio."));
    }

    exit;
}

// Login correto: zera as tentativas e cria a sessão
$conn->query("UPDATE usuarios SET tentativas = 0 WHERE id = {$dados['id']}");

$_SESSION['usuario_id'] = $dados['id'];
$_SESSION['usuario_nome'] = $dados['nome'];
$_SESSION['usuario_login'] = $dados['usuario'];

registrarLog($conn, $dados['id'], $dados['nome'], "Login realizado com sucesso");

if ((int) $dados['primeiro_acesso'] === 1) {
    $_SESSION['forcar_troca_senha'] = true;
    header("Location: ../pages/trocar_senha.php");
} else {
    header("Location: ../index.php");
}
exit;
