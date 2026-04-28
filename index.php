<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<?php
// 1. O session_start() deve vir antes de qualquer saída HTML
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include "php/conexao.php";
    $nomeUsu = $_POST['nomeUsu'];
    $senhaUsu = $_POST['senhaUsu'];

    // Dica: No futuro, use Prepared Statements aqui também por segurança!
    $sql = "SELECT * FROM funcionario WHERE nome_usuario = '$nomeUsu' AND senha_usuario = '$senhaUsu'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // --- O QUE ESTAVA FALTANDO AQUI ---
        $_SESSION['nomeUsu'] = $nomeUsu; // Salva o nome na sessão
        // ---------------------------------
        
        header("Location: php/dashboard.php");
        exit(); // Sempre use exit após um header Location
    } else {
        echo "<script>
            alert('Acesso Negado: Nome de usuário ou Senha incorretos.');
            window.location.href = 'index.php';
        </script>";
    }
}
?>
<body>
    <!-- Formulario para o login -->
    <form method="post">
        <label>Nome de usuário</label>
        <input type="text" id="nomeUs" name="nomeUsu">
        <label>Senha</label>
        <input type="password" id="senhaUs" name="senhaUsu">

        <input type="submit" value="Login">
    </form>
</body>
</html>