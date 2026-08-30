<?php

include "../config/conexao.php";
include "../config/auth.php";

exigirLogin("login.php", "trocar_senha.php");

$erro = $_GET['erro'] ?? '';

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Trocar Senha - CRUD Mundo</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-body">

<div class="login-card">

    <h1>🔒 Trocar Senha</h1>

    <p class="login-subtitle">
        <?php if (!empty($_SESSION['forcar_troca_senha'])): ?>
            Este é o seu primeiro acesso. Defina uma nova senha para continuar.
        <?php else: ?>
            Defina uma nova senha para sua conta.
        <?php endif; ?>
    </p>

    <?php if ($erro): ?>
        <div class="alert alert-erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form action="../actions/atualizar_senha.php" method="POST" class="login-form">

        <label>
            Nova senha
            <input type="password" name="nova_senha" minlength="6" required autofocus>
        </label>

        <label>
            Confirmar nova senha
            <input type="password" name="confirmar_senha" minlength="6" required>
        </label>

        <button>Salvar nova senha</button>

    </form>

</div>

</body>
</html>
