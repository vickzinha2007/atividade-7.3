<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <link rel="stylesheet" href="style.css"> <!-- ✅ caminho certo -->

  <title>Cadastrar Funcionário</title>
</head>
<body>
  <h1>Novo Funcionário</h1>
  <form action="salvar.php" method="post">
    <label>Nome: <input type="text" name="nome" required></label><br><br>
    <label>Telefone: <input type="text" name="telefone" required></label><br><br>
    <label>Email: <input type="email" name="email" required></label><br><br>
    <label>Cargo: <input type="text" name="cargo" required></label><br><br>
    <label>Turno:
      <select name="turno" required>
        <option value="">--Selecione--</option>
        <option>Manhã</option>
        <option>Tarde</option>
        <option>Noite</option>
      </select>
    </label><br><br>
    <button type="submit">Salvar</button>
    <a href="index.php">Voltar</a>
  </form>
</body>
</html>
