<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Garante que existe um usuário autenticado na sessão.
 * - Se ninguém estiver logado, manda para a tela de login.
 * - Se o usuário estiver no primeiro acesso (ou tiver acabado de
 *   ter a senha resetada), obriga a troca de senha antes de liberar
 *   qualquer outra página do sistema.
 */
function exigirLogin($paginaLogin, $paginaTrocarSenha)
{
    if (empty($_SESSION['usuario_id'])) {
        header("Location: $paginaLogin");
        exit;
    }

    $scriptAtual = basename($_SERVER['SCRIPT_NAME']);
    $telasLiberadasNoPrimeiroAcesso = ['trocar_senha.php', 'atualizar_senha.php', 'logout.php'];

    if (!empty($_SESSION['forcar_troca_senha']) && !in_array($scriptAtual, $telasLiberadasNoPrimeiroAcesso, true)) {
        header("Location: $paginaTrocarSenha");
        exit;
    }
}

/**
 * Registra uma ação no histórico do sistema (tabela logs).
 * Guarda o nome do usuário além do id para o histórico continuar
 * legível mesmo que o usuário seja excluído no futuro.
 */
function registrarLog($conn, $usuarioId, $usuarioNome, $acao)
{
    $acaoEscapada = $conn->real_escape_string($acao);
    $nomeEscapado = $conn->real_escape_string($usuarioNome ?? '');
    $idSql = $usuarioId === null ? "NULL" : (int) $usuarioId;

    $conn->query(
        "INSERT INTO logs (usuario_id, usuario_nome, acao) VALUES ($idSql, '$nomeEscapado', '$acaoEscapada')"
    );
}
