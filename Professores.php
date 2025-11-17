<?php 
require_once __DIR__ . '/Conec.php';

// AÇÕES
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $acao = $_POST['acao'] ?? '';
  $usuario = trim($_POST['usuario'] ?? '');
  $senha = trim($_POST['senha'] ?? '');
  $original = $_POST['original'] ?? '';

  // ADICIONAR
  if ($acao === 'adicionar' && $usuario !== '' && $senha !== '') {
    $stmt = $pdo->prepare("INSERT INTO professor (usuario, senha) VALUES (:u, :s)");
    $stmt->execute([
      ':u' => $usuario,
      ':s' => password_hash($senha, PASSWORD_DEFAULT)
    ]);
  }

  // ATUALIZAR
  if ($acao === 'atualizar' && $original !== '' && $usuario !== '') {
    // Verifica duplicidade de nome de usuário
    if ($original !== $usuario) {
      $chk = $pdo->prepare("SELECT 1 FROM professor WHERE usuario = :u");
      $chk->execute([':u' => $usuario]);
      if ($chk->fetch()) {
        header('Location: Professores.php?erro=duplicidade');
        exit;
      }
      $sql = "UPDATE professor SET usuario=:u";
      $params = [':u' => $usuario, ':o' => $original];
      if ($senha !== '') {
        $sql .= ", senha=:s";
        $params[':s'] = password_hash($senha, PASSWORD_DEFAULT);
      }
      $sql .= " WHERE usuario=:o";
      $up = $pdo->prepare($sql);
      $up->execute($params);
    } else {
      $sql = "UPDATE professor SET usuario=:u";
      $params = [':u' => $usuario];
      if ($senha !== '') {
        $sql .= ", senha=:s";
        $params[':s'] = password_hash($senha, PASSWORD_DEFAULT);
      }
      $sql .= " WHERE usuario=:u";
      $up = $pdo->prepare($sql);
      $up->execute($params);
    }
  }
}

// EXCLUIR
if (($_GET['acao'] ?? '') === 'excluir') {
  $u = $_GET['usuario'] ?? '';
  if ($u !== '') {
    $del = $pdo->prepare("DELETE FROM professor WHERE usuario = :u");
    $del->execute([':u' => $u]);
  }
}

// MODO EDIÇÃO
$editando = false;
$professorEdit = ['usuario' => ''];
if (($_GET['acao'] ?? '') === 'editar') {
  $u = $_GET['usuario'] ?? '';
  if ($u !== '') {
    $s = $pdo->prepare("SELECT usuario FROM professor WHERE usuario = :u");
    $s->execute([':u' => $u]);
    if ($row = $s->fetch(PDO::FETCH_ASSOC)) {
      $editando = true;
      $professorEdit = $row;
    }
  }
}

// LISTA
$lista = $pdo->query("SELECT usuario FROM professor ORDER BY usuario")->fetchAll(PDO::FETCH_ASSOC);

// MENSAGEM
$msg = '';
if (isset($_GET['erro']) && $_GET['erro'] === 'duplicidade') {
  $msg = '<div class="alert alert-error">Nome de usuário já existente.</div>';
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>CRUD de Professores</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="estilo.css">
</head>
<body>

<header>
  <div class="container">
    <h1>Professores</h1>
    <nav><a href="Professores.php" class="btn">Novo</a></nav>
  </div>
</header>

<main class="container">
  <?= $msg ?>

  <!-- TABELA -->
  <table class="table">
    <thead>
      <tr>
        <th>Usuário</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($lista)): ?>
        <tr><td colspan="2">Nenhum professor cadastrado.</td></tr>
      <?php else: ?>
        <?php foreach ($lista as $p): ?>
          <tr>
            <td><?= htmlspecialchars($p['usuario']) ?></td>
            <td class="acao">
              <a class="btn btn-secondary" href="?acao=editar&usuario=<?= urlencode($p['usuario']) ?>">Editar</a>
              <a class="btn btn-danger" href="?acao=excluir&usuario=<?= urlencode($p['usuario']) ?>"
                 onclick="return confirm('Excluir este professor?');">Excluir</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>

  <!-- FORMULÁRIO -->
  <form class="form-card" method="post">
    <h2><?= $editando ? 'Editar Professor' : 'Adicionar Professor' ?></h2>

    <?php if ($editando): ?>
      <input type="hidden" name="original" value="<?= htmlspecialchars($professorEdit['usuario']) ?>">
    <?php endif; ?>

    <div class="form-row">
      <div class="form-group">
        <label for="usuario">Nome de Usuário (máx. 50)</label>
        <input type="text" id="usuario" name="usuario" maxlength="50" required
               value="<?= htmlspecialchars($professorEdit['usuario']) ?>">
      </div>
      <div class="form-group">
        <label for="senha">Senha <?= $editando ? '(deixe em branco para manter)' : '' ?></label>
        <input type="password" id="senha" name="senha" <?= $editando ? '' : 'required' ?>>
      </div>
    </div>

    <div class="form-actions">
      <?php if ($editando): ?>
        <input type="hidden" name="acao" value="atualizar">
        <button class="btn" type="submit">Salvar Alterações</button>
        <a class="btn btn-secondary" href="Professores.php">Cancelar</a>
      <?php else: ?>
        <input type="hidden" name="acao" value="adicionar">
        <button class="btn" type="submit">Adicionar</button>
      <?php endif; ?>
    </div>
  </form>
</main>

<footer>
  <div class="container">
    <small>&copy; <?= date('Y') ?> — Sistema Escola</small>
  </div>
</footer>
</body>
</html>
