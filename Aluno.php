<?php 
require_once __DIR__ . '/Conec.php';

// =============================
// AÇÕES
// =============================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $acao = $_POST['acao'] ?? '';
  $matricula = trim($_POST['matricula'] ?? '');
  $usuario = trim($_POST['usuario'] ?? '');
  $senha = trim($_POST['senha'] ?? '');
  $original = $_POST['original'] ?? '';

  // ADICIONAR ALUNO
  if ($acao === 'adicionar' && $matricula !== '' && $usuario !== '' && $senha !== '') {
    // Evita duplicidade
    $chk = $pdo->prepare("SELECT 1 FROM aluno WHERE matricula = :m OR usuario = :u");
    $chk->execute([':m' => $matricula, ':u' => $usuario]);
    if ($chk->fetch()) {
      header('Location: Alunos.php?erro=duplicidade');
      exit;
    }

    $stmt = $pdo->prepare("INSERT INTO aluno (matricula, usuario, senha) VALUES (:m, :u, :s)");
    $stmt->execute([
      ':m' => $matricula,
      ':u' => $usuario,
      ':s' => password_hash($senha, PASSWORD_DEFAULT)
    ]);
  }

  // ATUALIZAR ALUNO
  if ($acao === 'atualizar' && $original !== '' && $matricula !== '' && $usuario !== '') {
    // Verifica duplicidade de matrícula ou usuário se alterados
    $chk = $pdo->prepare("SELECT 1 FROM aluno WHERE (matricula = :m OR usuario = :u) AND matricula != :o");
    $chk->execute([':m' => $matricula, ':u' => $usuario, ':o' => $original]);
    if ($chk->fetch()) {
      header('Location: Alunos.php?erro=duplicidade');
      exit;
    }

    $sql = "UPDATE aluno SET matricula=:m, usuario=:u";
    $params = [':m' => $matricula, ':u' => $usuario, ':o' => $original];
    if ($senha !== '') {
      $sql .= ", senha=:s";
      $params[':s'] = password_hash($senha, PASSWORD_DEFAULT);
    }
    $sql .= " WHERE matricula=:o";
    $up = $pdo->prepare($sql);
    $up->execute($params);
  }
}

// EXCLUIR ALUNO
if (($_GET['acao'] ?? '') === 'excluir') {
  $m = $_GET['matricula'] ?? '';
  if ($m !== '') {
    $del = $pdo->prepare("DELETE FROM aluno WHERE matricula = :m");
    $del->execute([':m' => $m]);
  }
}

// =============================
// MODO EDIÇÃO
// =============================
$editando = false;
$alunoEdit = ['matricula' => '', 'usuario' => ''];
if (($_GET['acao'] ?? '') === 'editar') {
  $m = $_GET['matricula'] ?? '';
  if ($m !== '') {
    $s = $pdo->prepare("SELECT matricula, usuario FROM aluno WHERE matricula = :m");
    $s->execute([':m' => $m]);
    if ($row = $s->fetch(PDO::FETCH_ASSOC)) {
      $editando = true;
      $alunoEdit = $row;
    }
  }
}

// =============================
// LISTA
// =============================
$lista = $pdo->query("SELECT matricula, usuario FROM aluno ORDER BY usuario")->fetchAll(PDO::FETCH_ASSOC);

// =============================
// MENSAGEM
// =============================
$msg = '';
if (isset($_GET['erro']) && $_GET['erro'] === 'duplicidade') {
  $msg = '<div class="alert alert-error">Matrícula ou nome de usuário já existente.</div>';
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>CRUD de Alunos</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="estilo.css">
</head>
<body>

<header>
  <div class="container">
    <h1>Alunos</h1>
    <nav><a href="Alunos.php" class="btn">Novo</a></nav>
  </div>
</header>

<main class="container">
  <?= $msg ?>

  <!-- TABELA -->
  <table class="table">
    <thead>
      <tr>
        <th>Matrícula</th>
        <th>Usuário</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($lista)): ?>
        <tr><td colspan="3">Nenhum aluno cadastrado.</td></tr>
      <?php else: ?>
        <?php foreach ($lista as $a): ?>
          <tr>
            <td><?= htmlspecialchars($a['matricula']) ?></td>
            <td><?= htmlspecialchars($a['usuario']) ?></td>
            <td class="acao">
              <a class="btn btn-secondary" href="?acao=editar&matricula=<?= urlencode($a['matricula']) ?>">Editar</a>
              <a class="btn btn-danger" href="?acao=excluir&matricula=<?= urlencode($a['matricula']) ?>"
                 onclick="return confirm('Excluir este aluno?');">Excluir</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>

  <!-- FORMULÁRIO -->
  <form class="form-card" method="post">
    <h2><?= $editando ? 'Editar Aluno' : 'Adicionar Aluno' ?></h2>

    <?php if ($editando): ?>
      <input type="hidden" name="original" value="<?= htmlspecialchars($alunoEdit['matricula']) ?>">
    <?php endif; ?>

    <div class="form-row">
      <div class="form-group">
        <label for="matricula">Matrícula (máx. 10)</label>
        <input type="text" id="matricula" name="matricula" maxlength="10" required
               value="<?= htmlspecialchars($alunoEdit['matricula']) ?>">
      </div>
      <div class="form-group">
        <label for="usuario">Nome de Usuário (máx. 50)</label>
        <input type="text" id="usuario" name="usuario" maxlength="50" required
               value="<?= htmlspecialchars($alunoEdit['usuario']) ?>">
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
        <a class="btn btn-secondary" href="Alunos.php">Cancelar</a>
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
