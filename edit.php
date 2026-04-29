<?php
include 'config.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM usuarios WHERE id = $id");
$user = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome  = $_POST['nome'];
    $email = $_POST['email'];

    mysqli_query($conn, "UPDATE usuarios SET nome='$nome', email='$email' WHERE id=$id");
    header("Location: index.php");
}

include 'header.php';
?>

<div class="card">
  <div class="card-header">
    <span class="card-title">Editar Usuário</span>
    <a href="index.php" class="btn btn-secondary">← Voltar</a>
  </div>
  <div class="form-wrap">
    <form method="post">
      <div class="form-group">
        <label for="nome">Nome</label>
        <input type="text" id="nome" name="nome" class="form-control" value="<?= $user['nome'] ?>" required>
      </div>
      <div class="form-group">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" class="form-control" value="<?= $user['email'] ?>" required>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">✓ Atualizar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
      </div>
    </form>
  </div>
</div>

<?php include 'footer.php'; ?>
