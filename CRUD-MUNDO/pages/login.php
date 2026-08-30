<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Se já estiver logado, manda direto pro sistema
if (!empty($_SESSION['usuario_id'])) {
    if (!empty($_SESSION['forcar_troca_senha'])) {
        header("Location: trocar_senha.php");
    } else {
        header("Location: ../index.php");
    }
    exit;
}

$erro = $_GET['erro'] ?? '';

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login - CRUD Mundo</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-body">

<div class="login-card">

    <h1>🌎 Mundo</h1>
    <p class="login-subtitle">Acesse o sistema para continuar</p>

    <?php if ($erro): ?>
        <div class="alert alert-erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form action="../actions/autenticar.php" method="POST" class="login-form">

        <label>
            Usuário
            <input type="text" name="usuario" placeholder="admin" required autofocus>
        </label>

        <label>
            Senha
            <input type="password" name="senha" placeholder="••••••••" required>
        </label>

        <button>Entrar</button>

    </form>

    <p class="login-hint">Usuário padrão: <strong>admin</strong> &nbsp;|&nbsp; Senha: <strong>admin123</strong></p>

</div>

</body>
</html>
