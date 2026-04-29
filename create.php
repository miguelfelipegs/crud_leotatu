<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome  = $_POST['nome'];
    $email = $_POST['email'];

    mysqli_query($conn, "INSERT INTO usuarios (nome, email) VALUES ('$nome', '$email')");
    header("Location: index.php");
}

include 'header.php';
?>

<div class="card">
  <div class="card-header">
    <span class="card-title">Novo Usuário</span>
    <a href="index.php" class="btn btn-secondary">← Voltar</a>
  </div>
  <div class="form-wrap">
    <form method="post">
      <div class="form-group">
        <label for="nome">Nome</label>
        <input type="text" id="nome" name="nome" class="form-control" placeholder="Digite o nome completo" required>
      </div>
      <div class="form-group">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" class="form-control" placeholder="exemplo@email.com" required>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">✓ Salvar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
      </div>
    </form>
  </div>
</div>

<?php include 'footer.php'; ?>
