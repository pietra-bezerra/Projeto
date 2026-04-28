<?php
include "conexao.php";
session_start();

if (!isset($_SESSION['nomeUsu'])) {
    header("Location: ../index.php");
    exit();
}

$nomeUsu = $_SESSION['nomeUsu'];
$idFuncionario = 1; 
$stmt = $conn->prepare("SELECT idFuncionario FROM funcionario WHERE nome_usuario = ?");
$stmt->bind_param("s", $nomeUsu);
$stmt->execute();
$resFunci = $stmt->get_result();
if ($rowFunci = $resFunci->fetch_assoc()) {
    $idFuncionario = $rowFunci['idFuncionario'];
}

$mensagem = "";
$alertaEstoque = "";
$alertaTipo = "success"; 

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao']) && $_POST['acao'] == 'movimentar') {
    $id_produto = $_POST['produto_id'];
    $tipo_movi = $_POST['tipo_movi'];
    $data_movi = $_POST['data_movi'];
    $quantidade = (int)$_POST['quantidade'];

    if ($quantidade > 0) {
        $stmt_insert = $conn->prepare("INSERT INTO movimentacao (Funcionario_idFuncionario, Produto_id_produto, data_movi, tipo_movi, quantidade) VALUES (?, ?, ?, ?, ?)");
        $stmt_insert->bind_param("iissi", $idFuncionario, $id_produto, $data_movi, $tipo_movi, $quantidade);
        
        if ($stmt_insert->execute()) {
            $mensagem = "Movimentação de $tipo_movi registrada com sucesso!";
            
            if (mb_strtolower($tipo_movi) === 'saída' || mb_strtolower($tipo_movi) === 'saida') {
                $stmt_estoque = $conn->prepare("
                    SELECT 
                        (SELECT COALESCE(SUM(quantidade), 0) FROM movimentacao WHERE Produto_id_produto = ? AND tipo_movi IN ('Entrada', 'entrada', 'Cadastro')) - 
                        (SELECT COALESCE(SUM(quantidade), 0) FROM movimentacao WHERE Produto_id_produto = ? AND tipo_movi IN ('Saída', 'saída')) AS estoque_atual
                ");
                $stmt_estoque->bind_param("ii", $id_produto, $id_produto);
                $stmt_estoque->execute();
                $res_estoque = $stmt_estoque->get_result();
                $estoque_atual = 0;
                if ($row_est = $res_estoque->fetch_assoc()) {
                    $estoque_atual = $row_est['estoque_atual'];
                }
                
                $stmt_min = $conn->prepare("SELECT produto, quantidade_minima FROM produto WHERE id_produto = ?");
                $stmt_min->bind_param("i", $id_produto);
                $stmt_min->execute();
                $res_min = $stmt_min->get_result();
                if ($row_min = $res_min->fetch_assoc()) {
                    $qtd_minima = $row_min['quantidade_minima'];
                    $nome_prod = $row_min['produto'];
                    
                    if ($estoque_atual < $qtd_minima) {
                        $alertaEstoque = "<strong>Atenção!</strong> O estoque de <em>$nome_prod</em> está em <strong>$estoque_atual</strong>, ficando abaixo do limite mínimo configurado ($qtd_minima unidades)!";
                    }
                }
            }
        } else {
            $mensagem = "Erro ao registrar a movimentação.";
            $alertaTipo = "error";
        }
    } else {
        $mensagem = "A quantidade deve ser maior que zero.";
        $alertaTipo = "error";
    }
}

// Lógica de Listagem e Ordenação em PHP (Bubble Sort)
$produtos = [];
$result_produtos = $conn->query("SELECT id_produto, produto, tipo_produto, tensão, quantidade_minima FROM Produto");
if ($result_produtos && $result_produtos->num_rows > 0) {
    while ($row = $result_produtos->fetch_assoc()) {
        $id_p = $row['id_produto'];
        $stmt_est = $conn->prepare("
            SELECT 
                (SELECT COALESCE(SUM(quantidade), 0) FROM movimentacao WHERE Produto_id_produto = ? AND tipo_movi IN ('Entrada', 'entrada', 'Cadastro')) - 
                (SELECT COALESCE(SUM(quantidade), 0) FROM movimentacao WHERE Produto_id_produto = ? AND tipo_movi IN ('Saída', 'saída')) AS estoque
        ");
        $stmt_est->bind_param("ii", $id_p, $id_p);
        $stmt_est->execute();
        $r_est = $stmt_est->get_result();
        $row['estoque_atual'] = 0;
        if ($estoqueRow = $r_est->fetch_assoc()) {
            $row['estoque_atual'] = $estoqueRow['estoque'];
        }
        $produtos[] = $row;
    }
}

// Algoritmo de ordenação Bubble Sort em ordem alfabética do nome do produto
$n = count($produtos);
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - $i - 1; $j++) {
        if (strcasecmp($produtos[$j]['produto'], $produtos[$j + 1]['produto']) > 0) {
            $temp = $produtos[$j];
            $produtos[$j] = $produtos[$j + 1];
            $produtos[$j + 1] = $temp;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Estoque</title>
    <script src="../script/dashboard.js"></script>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .form-section { margin-bottom: 30px; background: #fff; padding: 15px; border: 1px solid #ddd; }
        .alert { padding: 10px; margin-bottom: 20px; border: 1px solid transparent; border-radius: 4px; }
        .alert-success { color: #3c763d; background-color: #dff0d8; border-color: #d6e9c6; }
        .alert-error { color: #a94442; background-color: #f2dede; border-color: #ebccd1; }
        .alert-warning { color: #8a6d3b; background-color: #fcf8e3; border-color: #faebcc; }
        #sidBar { margin-top: 30px; border-top: 1px solid #ddd; padding-top: 10px; }
    </style>
</head>
<body>
    <h1>Gestão de Estoque</h1>

    <?php if (!empty($mensagem)): ?>
        <div class="alert <?php echo $alertaTipo == 'error' ? 'alert-error' : 'alert-success'; ?>">
            <?php echo $mensagem; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($alertaEstoque)): ?>
        <div class="alert alert-warning">
            <?php echo $alertaEstoque; ?>
        </div>
    <?php endif; ?>

    <div class="form-section">
        <h2>Nova Movimentação</h2>
        <form method="post" action="gestão.php">
            <input type="hidden" name="acao" value="movimentar">
            
            <label>Produto:</label><br>
            <select name="produto_id" required>
                <option value="">Selecione o produto...</option>
                <?php foreach ($produtos as $p): ?>
                    <option value="<?php echo $p['id_produto']; ?>">
                        <?php echo htmlspecialchars($p['produto']); ?>
                    </option>
                <?php endforeach; ?>
            </select><br><br>

            <label>Tipo de Movimentação:</label><br>
            <select name="tipo_movi" required>
                <option value="">Entrada ou Saída</option>
                <option value="Entrada">Entrada</option>
                <option value="Saída">Saída</option>
            </select><br><br>

            <label>Data da Movimentação:</label><br>
            <input type="date" name="data_movi" required value="<?php echo date('Y-m-d'); ?>"><br><br>

            <label>Quantidade:</label><br>
            <input type="number" name="quantidade" min="1" step="1" required><br><br>

            <input type="submit" value="Registrar Movimentação">
        </form>
    </div>

    <h2>Estoque Atual (Ordem Alfabética)</h2>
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
                <th>Estoque Mín.</th>
                <th>Qtd. Atual</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($produtos) > 0): ?>
                <?php foreach ($produtos as $p): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($p['produto']); ?></td>
                        <td><?php echo htmlspecialchars($p['tipo_produto']); ?></td>
                        <td><?php echo htmlspecialchars($p['tensão']); ?></td>
                        <td><?php echo htmlspecialchars($p['dimensões']); ?></td>
                        <td><?php echo htmlspecialchars($p['resolução_tela']); ?></td>
                        <td><?php echo htmlspecialchars($p['capaci_armaze']); ?></td>
                        <td><?php echo htmlspecialchars($p['conectividade']); ?></td>
                        <td><?php echo $p['quantidade_minima']; ?></td>
                        <td>
                            <?php 
                                echo $p['estoque_atual']; 
                                if ((int)$p['estoque_atual'] < (int)$p['quantidade_minima']) {
                                    echo " (Estoque Baixo)";
                                }
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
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
            <li><a href="cadastro.php">Cadastro de Produtos</a></li>
        </ul>
    </div>
</body>
</html>