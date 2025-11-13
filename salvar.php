<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Coleta os dados do formulário
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $ano = $_POST['ano'];
    $preco = $_POST['preco'];

    if (empty($marca) || empty($modelo) || empty($ano) || empty($preco)) {
        echo "Todos os campos são obrigatórios.";
        exit;
    }

    try {
        $sql = "INSERT INTO motos (marca, modelo, ano, preco) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        $stmt->execute([$marca, $modelo, $ano, $preco]);

        header("Location: index.php");
        exit();

    } catch(PDOException $e) {
        echo "Erro ao salvar registro: " . $e->getMessage();
    }
} else {
    header("Location: index.php");
    exit();
}
?>