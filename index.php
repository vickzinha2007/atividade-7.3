<?php
require "db.php";

// Buscar registros
$sql = "SELECT * FROM funcionarios ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!doctype html>
<html lang="pt-br">
<head>
  <link rel="stylesheet" href="style.css"> <!-- ✅ conexão correta -->
  <meta charset="utf-8">
  <title>Agenda de Funcionários</title>

  <style>
    /* Botão editar (azul) */
    .btn-editar {
        background-color: #4a90e2;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
    }
    .btn-editar:hover {
        background-color: #357ab8;
    }

    /* Botão excluir (vermelho) */
    .btn-excluir {
        background-color: #e94e4e;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
    }
    .btn-excluir:hover {
        background-color: #c0392b;
    }
  </style>
</head>
<body>
  <h1>Agenda de Funcionários</h1>
  <a href="criar.php">Cadastrar novo</a>
  <table border="1" cellpadding="5">
    <tr>
      <th>ID</th><th>Nome</th><th>Telefone</th><th>Email</th>
      <th>Cargo</th><th>Turno</th><th>Ações</th>
    </tr>
    <?php if ($result && $result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['nome']) ?></td>
          <td><?= htmlspecialchars($row['telefone']) ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= htmlspecialchars($row['cargo']) ?></td>
          <td><?= htmlspecialchars($row['turno']) ?></td>
          <td>
            <a href="editar.php?id=<?= $row['id'] ?>" class="btn-editar">Editar</a>
            <a href="excluir.php?id=<?= $row['id'] ?>" 
               onclick="return confirm('Tem certeza que deseja excluir?')" 
               class="btn-excluir">Excluir</a>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="7">Nenhum funcionário cadastrado.</td></tr>
    <?php endif; ?>
  </table>
</body>
</html>

