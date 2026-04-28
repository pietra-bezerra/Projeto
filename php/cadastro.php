<?php
include "conexao.php";

$mensagem = "";
$produto_para_editar = null;

// Lógica de Exclusão
if (isset($_GET['acao']) && $_GET['acao'] == 'excluir' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM Produto WHERE id_produto = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $mensagem = "Produto excluído com sucesso!";
    } else {
        $mensagem = "Erro ao excluir: " . $stmt->error;
    }
    $stmt->close();
}

// Lógica de Busca de Dados para Edição
if (isset($_GET['acao']) && $_GET['acao'] == 'editar' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM Produto WHERE id_produto = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $produto_para_editar = $result->fetch_assoc();
    $stmt->close();
}

// Lógica de Cadastro ou Alteração
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao'])) {
    $tipoProduto   = trim($_POST['tipoProduto']);
    $nomeProduto   = trim($_POST['nomeProduto']);
    $tensao        = trim($_POST['tensao']);
    $dimensoes     = trim($_POST['dimensoes']);
    $resolucaoTela = trim($_POST['resolucaoTela']);
    $capaciArmaze  = trim($_POST['capaciArmaze']); 
    $conectividade = trim($_POST['conectividade']);
    $quantiMin     = trim($_POST['quantiMin']);

    // Validação Básica
    if (empty($tipoProduto) || empty($nomeProduto) || empty($quantiMin)) {
        $mensagem = "Por favor, preencha todos os campos obrigatórios (Tipo, Nome e Quantidade).";
    } elseif (!is_numeric($quantiMin)) {
        $mensagem = "A quantidade mínima deve ser um valor numérico.";
    } else {
        if ($_POST['acao'] == 'cadastrar') {
            $sql = "INSERT INTO Produto (`tipo_produto`, `produto`, `tensão`, `dimensões`, `resolução_tela`, `capaci_armaze`, `conectividade`, `quantidade_minima`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssss", $tipoProduto, $nomeProduto, $tensao, $dimensoes, $resolucaoTela, $capaciArmaze, $conectividade, $quantiMin);
            if ($stmt->execute()) {
                $mensagem = "Produto cadastrado com sucesso!";
            } else {
                $mensagem = "Erro ao cadastrar: " . $stmt->error;
            }
            $stmt->close();
        } elseif ($_POST['acao'] == 'editar' && isset($_POST['id_produto'])) {
            $id_produto = $_POST['id_produto'];
            $sql = "UPDATE Produto SET `tipo_produto`=?, `produto`=?, `tensão`=?, `dimensões`=?, `resolução_tela`=?, `capaci_armaze`=?, `conectividade`=?, `quantidade_minima`=? WHERE id_produto=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssssi", $tipoProduto, $nomeProduto, $tensao, $dimensoes, $resolucaoTela, $capaciArmaze, $conectividade, $quantiMin, $id_produto);
            if ($stmt->execute()) {
                $mensagem = "Produto atualizado com sucesso!";
                $produto_para_editar = null; // Limpa o estado de edição
            } else {
                $mensagem = "Erro ao atualizar: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

// Lógica de Busca e Listagem
$termoBusca = isset($_GET['busca']) ? $_GET['busca'] : '';
if (!empty($termoBusca)) {
    $stmt_list = $conn->prepare("SELECT * FROM Produto WHERE produto LIKE ? OR tipo_produto LIKE ?");
    $likeTermo = "%$termoBusca%";
    $stmt_list->bind_param("ss", $likeTermo, $likeTermo);
    $stmt_list->execute();
    $result_list = $stmt_list->get_result();
} else {
    $result_list = $conn->query("SELECT * FROM Produto ORDER BY id_produto DESC");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Produtos</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .form-section { margin-bottom: 30px; background: #fff; padding: 15px; border: 1px solid #ddd; }
        .search-section { margin-bottom: 20px; background: #f9f9f9; padding: 10px; border: 1px solid #ddd; }
        .alert { padding: 10px; margin-bottom: 20px; border: 1px solid transparent; border-radius: 4px; }
        .alert-info { color: #31708f; background-color: #d9edf7; border-color: #bce8f1; }
        .btn-excluir { color: red; text-decoration: none; margin-left: 10px; }
        .btn-editar { color: blue; text-decoration: none; }
    </style>
    <script src="../script/dashboard.js"></script>
</head>
<body>
    <h1>Gerenciamento de Produtos</h1>

    <?php if ($mensagem): ?>
        <div class="alert alert-info"><?php echo $mensagem; ?></div>
    <?php endif; ?>
    
    <div class="form-section">
        <h2><?php echo $produto_para_editar ? "Editar Produto" : "Novo Produto"; ?></h2>
        <form method="post" action="cadastro.php">
            <input type="hidden" name="acao" value="<?php echo $produto_para_editar ? 'editar' : 'cadastrar'; ?>">
            <?php if ($produto_para_editar): ?>
                <input type="hidden" name="id_produto" value="<?php echo $produto_para_editar['id_produto']; ?>">
            <?php endif; ?>

            <label>Tipo do Produto (Obrigatório):</label><br>
            <input type="text" name="tipoProduto" value="<?php echo $produto_para_editar ? htmlspecialchars($produto_para_editar['tipo_produto']) : ''; ?>" required><br>
            <label>Nome do Produto (Obrigatório):</label><br>
            <input type="text" name="nomeProduto" value="<?php echo $produto_para_editar ? htmlspecialchars($produto_para_editar['produto']) : ''; ?>" required><br>
            <label>Tensão:</label><br>
            <input type="text" name="tensao" value="<?php echo $produto_para_editar ? htmlspecialchars($produto_para_editar['tensão']) : ''; ?>"><br>
            <label>Dimensões:</label><br>
            <input type="text" name="dimensoes" value="<?php echo $produto_para_editar ? htmlspecialchars($produto_para_editar['dimensões']) : ''; ?>"><br>
            <label>Resolução da Tela:</label><br>
            <input type="text" name="resolucaoTela" value="<?php echo $produto_para_editar ? htmlspecialchars($produto_para_editar['resolução_tela']) : ''; ?>"><br>
            <label>Capacidade de Armazenamento:</label><br>
            <input type="text" name="capaciArmaze" value="<?php echo $produto_para_editar ? htmlspecialchars($produto_para_editar['capaci_armaze']) : ''; ?>"><br>
            <label>Conectividade:</label><br>
            <input type="text" name="conectividade" value="<?php echo $produto_para_editar ? htmlspecialchars($produto_para_editar['conectividade']) : ''; ?>"><br>
            <label>Quantidade Mínima (Obrigatório):</label><br>
            <input type="text" name="quantiMin" value="<?php echo $produto_para_editar ? htmlspecialchars($produto_para_editar['quantidade_minima']) : ''; ?>" required><br><br>
            <input type="submit" value="<?php echo $produto_para_editar ? 'Atualizar Produto' : 'Cadastrar Produto'; ?>">
            <?php if ($produto_para_editar): ?>
                <a href="cadastro.php">Cancelar Edição</a>
            <?php endif; ?>
        </form>
    </div>
    <hr>
    <h2>Produtos Cadastrados</h2>
    <div class="search-section">
        <form method="get">
            <label>Buscar Produto:</label>
            <input type="text" name="busca" value="<?php echo htmlspecialchars($termoBusca); ?>" placeholder="Nome ou tipo...">
            <input type="submit" value="Pesquisar">
            <?php if (!empty($termoBusca)): ?>
                <a href="cadastro.php">Limpar Busca</a>
            <?php endif; ?>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produto</th>
                <th>Tipo</th>
                <th>Tensão</th>
                <th>Dimensões</th>
                <th>Resolução</th>
                <th>Armazenamento</th>
                <th>Conectividade</th>
                <th>Qtd. Mín.</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result_list && $result_list->num_rows > 0): ?>
                <?php while($row = $result_list->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['produto']); ?></td>
                        <td><?php echo htmlspecialchars($row['tipo_produto']); ?></td>
                        <td><?php echo htmlspecialchars($row['tensão']); ?></td>
                        <td><?php echo htmlspecialchars($row['dimensões']); ?></td>
                        <td><?php echo htmlspecialchars($row['resolução_tela']); ?></td>
                        <td><?php echo htmlspecialchars($row['capaci_armaze']); ?></td>
                        <td><?php echo htmlspecialchars($row['conectividade']); ?></td>
                        <td><?php echo htmlspecialchars($row['quantidade_minima']); ?></td>
                        <td>
                            <a href="cadastro.php?acao=editar&id=<?php echo $row['id_produto']; ?>" class="btn-editar">Editar</a>
                            <a href="javascript:void(0)" onclick="confirmarExclusao(<?php echo $row['id_produto']; ?>)" class="btn-excluir">Excluir</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9">Nenhum produto encontrado.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div id="sidBar">
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="gestão.php">Gestão de Estoque</a></li>
        </ul>
    </div>
</body>
</html>