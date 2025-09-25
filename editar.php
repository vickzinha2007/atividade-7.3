<?php
require "db.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) die("ID inválido <a href='index.php'>Voltar</a>");

$stmt = $conn->prepare("SELECT * FROM funcionarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$func = $res->fetch_assoc();

if (!$func) die("Funcionário não encontrado. <a href='index.php'>Voltar</a>");
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <link rel="stylesheet" href="style.css"> <!-- ✅ caminho correto -->

  <title>Editar Funcionário</title>
</head>
<body>
  <h1>Editar Funcionário</h1>
  <form action="atualizar.php" method="post">
    <input type="hidden" name="id" value="<?= $func['id'] ?>">
    <label>Nome: <input type="text" name="nome" value="<?= htmlspecialchars($func['nome']) ?>" required></label><br><br>
    <label>Telefone: <input type="text" name="telefone" value="<?= htmlspecialchars($func['telefone']) ?>" required></label><br><br>
    <label>Email: <input type="email" name="email" value="<?= htmlspecialchars($func['email']) ?>" required></label><br><br>
    <label>Cargo: <input type="text" name="cargo" value="<?= htmlspecialchars($func['cargo']) ?>" required></label><br><br>
    <label>Turno:
      <select name="turno" required>
        <option <?= $func['turno']=="Manhã"?"selected":"" ?>>Manhã</option>
        <option <?= $func['turno']=="Tarde"?"selected":"" ?>>Tarde</option>
        <option <?= $func['turno']=="Noite"?"selected":"" ?>>Noite</option>
      </select>
    </label><br><br>
    <button type="submit">Atualizar</button>
    <a href="index.php">Voltar</a>
  </form>
</body>
</html>
