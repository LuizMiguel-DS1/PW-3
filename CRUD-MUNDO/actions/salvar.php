<?php

include "../config/conexao.php";
include "../config/auth.php";

exigirLogin("../pages/login.php", "../pages/trocar_senha.php");

$tabela = $_POST['tabela'];
unset($_POST['tabela']);

$tabelasPermitidas = ['paises', 'cidades', 'continentes', 'governantes'];

if (!in_array($tabela, $tabelasPermitidas, true)) {
    die("Tabela inválida.");
}

$campos = [];
$valores = [];

foreach ($_POST as $campo => $valor) {

    if ($valor === '') {
        continue; // campo em branco fica com o valor padrão do banco
    }

    $campos[] = $campo;
    $valores[] = "'" . $conn->real_escape_string($valor) . "'";
}

$sql = "
INSERT INTO $tabela
(
" . implode(",", $campos) . "
)
VALUES
(
" . implode(",", $valores) . "
)
";

if ($conn->query($sql)) {

    registrarLog($conn, $_SESSION['usuario_id'], $_SESSION['usuario_nome'], "Cadastro realizado em '$tabela'");

    echo "
    <script>
    alert('Cadastro realizado com sucesso!');
    window.history.back();
    </script>
    ";

} else {

    echo "<h2>Erro ao cadastrar</h2>";
    echo $conn->error;

}

?>
