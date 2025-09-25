<?php
require "db.php";

$nome     = trim($_POST['nome'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$email    = trim($_POST['email'] ?? '');
$cargo    = trim($_POST['cargo'] ?? '');
$turno    = $_POST['turno'] ?? '';

// Validações
if (!$nome || !$telefone || !$email || !$cargo || !$turno) {
    die("Preencha todos os campos. <a href='criar.php'>Voltar</a>");
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("E-mail inválido. <a href='criar.php'>Voltar</a>");
}
if (!preg_match("/^[0-9+\-\(\) ]+$/", $telefone)) {
    die("Telefone inválido. <a href='criar.php'>Voltar</a>");
}
if (!in_array($turno, ['Manhã', 'Tarde', 'Noite'])) {
    die("Turno inválido. <a href='criar.php'>Voltar</a>");
}

// Insert com prepared statement
$stmt = $conn->prepare(
    "INSERT INTO funcionarios (nome, telefone, email, cargo, turno) VALUES (?, ?, ?, ?, ?)"
);
$stmt->bind_param("sssss", $nome, $telefone, $email, $cargo, $turno);

if ($stmt->execute()) {
    header("Location: index.php");
    exit;
} else {
    echo "Erro ao salvar: " . $stmt->error . " <a href='criar.php'>Voltar</a>";
}
