<?php
require 'db.php';

if (empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

try {
    $sql = "DELETE FROM motos WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    header("Location: index.php");
    exit;

} catch (PDOException $e) {
    die("Erro ao excluir moto: " . $e->getMessage());
}
?>