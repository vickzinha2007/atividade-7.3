<?php
$host = "localhost";
$user = "root"; // padrão do Laragon
$pass = "";     // senha geralmente vazia
$db   = "agenda";

$conn = new mysqli($host, $user, $pass, $db);

// Verifica conexão
if ($conn->connect_error) {
    die("Erro ao conectar ao banco: " . $conn->connect_error);
}

// Define charset
$conn->set_charset("utf8mb4");

// (teste temporário)
// echo "Conexão OK!";
?>
