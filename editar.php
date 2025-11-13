<?php
require 'db.php';

if (empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

try {
    $sql = "SELECT * FROM motos WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $moto = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$moto) {
        header("Location: index.php");
        exit;
    }

} catch (PDOException $e) {
    die("Erro ao buscar moto: " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coleta os dados do formulário
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $ano = $_POST['ano'];
    $preco = $_POST['preco'];

    if (empty($marca) || empty($modelo) || empty($ano) || empty($preco)) {
        $error = "Todos os campos são obrigatórios.";
    } else {
        try {
            $update_sql = "UPDATE motos SET marca = ?, modelo = ?, ano = ?, preco = ? WHERE id = ?";
            $update_stmt = $pdo->prepare($update_sql);
            $update_stmt->execute([$marca, $modelo, $ano, $preco, $id]);

            // Redireciona para o index
            header("Location: index.php");
            exit;

        } catch (PDOException $e) {
            $error = "Erro ao atualizar a moto: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Moto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>✏️ Editar Moto</h1>

    <div class="container">
        <form action="editar.php?id=<?= $id ?>" method="POST">
            
            <?php if (isset($error)): ?>
                <p style="color: red; grid-column: 1 / -1;"><?= $error ?></p>
            <?php endif; ?>

            <div>
                <label for="marca">Marca:</label>
                <input type="text" id="marca" name="marca" value="<?= htmlspecialchars($moto['marca']) ?>" required>
            </div>
            <div>
                <label for="modelo">Modelo:</label>
                <input type="text" id="modelo" name="modelo" value="<?= htmlspecialchars($moto['modelo']) ?>" required>
            </div>
            <div>
                <label for="ano">Ano:</label>
                <input type="number" id="ano" name="ano" min="1900" max="2099" value="<?= $moto['ano'] ?>" required>
            </div>
            <div>
                <label for="preco">Preço (R$):</label>
                <input type="number" id="preco" name="preco" step="0.01" min="0" value="<?= $moto['preco'] ?>" required>
            </div>
            <div class="form-actions">
                <button type="submit">Salvar Alterações</button>
                <a href="index.php" style="margin-left: 10px;">Cancelar</a>
            </div>
        </form>
    </div>

</body>
</html>