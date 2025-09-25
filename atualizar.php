<?php
require "db.php";

$id       = (int)($_POST['id'] ?? 0);
$nome     = trim($_POST['nome'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$email    = trim($_POST['email'] ?? '');
$cargo    = trim($_POST['cargo'] ?? '');
$turno    = $_POST['turno'] ?? '';

if ($id <= 0) die("ID inválido <a href='index.php'>Voltar</a>");

// Mesmas validações do salvar.php
if (!$nome || !$telefone || !$email || !$cargo || !$turno) {
    die("Preencha todos os campos. <a href='editar.php?id=$id'>Voltar</a>");
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("E-mail inválido. <a href='editar.php?id=$id'>Voltar</a>");
}
if (!preg_match("/^[0-9+\-\(\) ]+$/", $telefone)) {
    die("Telefone inválido. <a href='editar.php?id=$id'>Voltar</a>");
}
if (!in_array($turno, ['Manhã', 'Tarde', 'Noite'])) {
    die("Turno inválido. <a href='editar.php?id=$id'>Voltar</a>");
}

$stmt = $conn->prepare("UPDATE funcionarios SET nome=?, telefone=?, email=?, cargo=?, turno=? WHERE id=?");
$stmt->bind_param("sssssi", $nome, $telefone, $email, $cargo, $turno, $id);

if ($stmt->execute()) {
    header("Location: index.php");
    exit;
} else {
    echo "Erro ao atualizar: " . $stmt->error . " <a href='editar.php?id=$id'>Voltar</a>";
}
