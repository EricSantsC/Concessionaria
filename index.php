<?php
require 'db.php';

$stmt = $pdo->query('SELECT * FROM motos ORDER BY data_cadastro DESC');
$motos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Concessionária - Venda de Motos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>🏍️ Concessionária de Motos</h1>

    <div class="container">
        <h2>Cadastrar Nova Moto</h2>
        <form action="salvar.php" method="POST">
            <div>
                <label for="marca">Marca:</label>
                <input type="text" id="marca" name="marca" required>
            </div>
            <div>
                <label for="modelo">Modelo:</label>
                <input type="text" id="modelo" name="modelo" required>
            </div>
            <div>
                <label for="ano">Ano:</label>
                <input type="number" id="ano" name="ano" min="1900" max="2099" required>
            </div>
            <div>
                <label for="preco">Preço (R$):</label>
                <input type="number" id="preco" name="preco" step="0.01" min="0" required>
            </div>
            <div class="form-actions">
                <button type="submit">Cadastrar</button>
            </div>
        </form>
    </div>

    <div class="container">
        <h2>Motos em Estoque</h2>
        <table>
            <thead>
                <tr>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Ano</th>
                    <th>Preço (R$)</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($motos) > 0): ?>
                    <?php foreach ($motos as $moto): ?>
                        <tr>
                            <td><?= htmlspecialchars($moto['marca']) ?></td>
                            <td><?= htmlspecialchars($moto['modelo']) ?></td>
                            <td><?= $moto['ano'] ?></td>
                            <td>R$ <?= number_format($moto['preco'], 2, ',', '.') ?></td>
                            <td class="action-links">
                                <a href="editar.php?id=<?= $moto['id'] ?>" class="link-editar">Editar</a>
                                
                                <a href="excluir.php?id=<?= $moto['id'] ?>" 
                                   class="link-excluir" 
                                   onclick="return confirm('Tem certeza que deseja excluir esta moto?');">
                                   Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">Nenhuma moto cadastrada ainda.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>