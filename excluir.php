<?php
require "db.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) die("ID inválido <a href='index.php'>Voltar</a>");

$stmt = $conn->prepare("DELETE FROM funcionarios WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php");
    exit;
} else {
    echo "Erro ao excluir: " . $stmt->error . " <a href='index.php'>Voltar</a>";
}
