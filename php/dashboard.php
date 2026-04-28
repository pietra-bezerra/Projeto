<?php
include "conexao.php";
session_start();

// Verifica se a sessão existe
if (!isset($_SESSION['nomeUsu'])) {
    // Se não houver sessão, manda de volta para o login
    header("Location: ../index.php");
    exit();
}

$nomeUsu = $_SESSION['nomeUsu'];

// Busca o nome real do funcionário
$stmt = $conn->prepare("SELECT nome_funci FROM funcionario WHERE nome_usuario = ?");
$stmt->bind_param("s", $nomeUsu);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $nomeExibicao = htmlspecialchars($row['nome_funci']);
} else {
    $nomeExibicao = "Usuário desconhecido";
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <div id="usuario">
        <h3>Bem-vindo, <?php echo $nomeExibicao; ?></h3>
        <button onclick="sair()">Sair</button>
    </div>

    <div id="sidBar">
        <ul>
            <li><a href="cadastro.php">Cadastro</a></li>
            <li><a href="gestão.php">Gestão de Estoque</a></li>
        </ul>
    </div>
    <script src="../script/dashboard.js"></script>
</body>
</html>