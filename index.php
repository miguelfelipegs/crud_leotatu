<?php
include 'config.php';
$result = mysqli_query($conn, "SELECT * FROM usuarios");

include 'header.php';
?>

<div class="card">
  <div class="card-header">
    <span class="card-title">Usuários</span>
    <a href="create.php" class="btn btn-primary">+ Novo Usuário</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#ID</th>
          <th>Nome</th>
          <th>E-mail</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['nome'] ?></td>
          <td><?= $row['email'] ?></td>
          <td>
            <div class="btn-actions">
              <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning">✏️ Editar</a>
              <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger"
                 onclick="return confirm('Deseja excluir?')">🗑️ Excluir</a>
            </div>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<?php include 'footer.php'; ?>
