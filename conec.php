<?php
$host = "localhost";
$db   = "escola";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} 
catch (PDOException $e) {
    echo "Erro ao conectar: " . $e->getMessage();
}
?>


<?php
include "db.php";

$title       = $_POST['title'];
$subject     = $_POST['subject'];
$description = $_POST['description'];
$professor   = $_POST['professor']; 

$student_name = "Aluno Exemplo"; // depois você coloca login real

$sql = $pdo->prepare("INSERT INTO submissions 
(title, subject, description, professor, student_name) 
VALUES (?, ?, ?, ?, ?)");

$sql->execute([$title, $subject, $description, $professor, $student_name]);

header("Location: painelaluno.php?ok=1");
?>


<?php 
include "db.php";
$student_name = "Aluno Exemplo";

$sql = $pdo->prepare("SELECT * FROM submissions WHERE student_name = ?");
$sql->execute([$student_name]);
$rows = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Painel do Aluno</h2>

<form action="submit_work.php" method="post">

    <label>Título</label>
    <input type="text" name="title" required>

    <label>Matéria</label>
    <select name="subject" required>
        <option value="Português">Português</option>
        <option value="Matemática">Matemática</option>
        <option value="História">História</option>
        <option value="Geografia">Geografia</option>
    </select>

    <label>Descrição</label>
    <input type="text" name="description" required>

    <label>Professor</label>
    <input type="text" name="professor" required>

    <button type="submit">Enviar Trabalho</button>
</form>

<h3>Meus Trabalhos</h3>

<table border="1" width="100%">
<tr>
    <th>Título</th>
    <th>Matéria</th>
    <th>Professor</th>
    <th>Data Envio</th>
    <th>Status</th>
    <th>Nota</th>
    <th>Avaliado em</th>
</tr>

<?php foreach($rows as $r): ?>
<tr>
    <td><?= $r['title'] ?></td>
    <td><?= $r['subject'] ?></td>
    <td><?= $r['professor'] ?></td>
    <td><?= date("d/m/Y", strtotime($r['sent_date'])) ?></td>
    <td><?= $r['status'] ?></td>
    <td><?= $r['grade'] ? $r['grade'] : "—" ?></td>
    <td><?= $r['graded_at'] ? date("d/m/Y", strtotime($r['graded_at'])) : "—" ?></td>
</tr>
<?php endforeach; ?>
</table>



<?php
include "db.php";

$id = $_POST['submission_id'];
$grade = $_POST['grade'];
$feedback = $_POST['feedback'];

$sql = $pdo->prepare("
UPDATE submissions SET 
grade = ?, 
feedback = ?, 
status = 'Avaliado',
graded_at = NOW()
WHERE id = ?
");

$sql->execute([$grade, $feedback, $id]);

header("Location: painelprof.php?ok=1");
?>
 


 <?php
include "db.php";

$sql = $pdo->query("SELECT * FROM submissions ORDER BY sent_date DESC");
$rows = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Painel do Professor</h1>

<h2>Trabalhos Enviados</h2>

<table border="1" width="100%">
<tr>
    <th>ID</th>
    <th>Aluno</th>
    <th>Título</th>
    <th>Matéria</th>
    <th>Descrição</th>
    <th>Professor</th>
    <th>Data</th>
    <th>Status</th>
    <th>Avaliar</th>
</tr>

<?php foreach($rows as $r): ?>
<tr>
    <td><?= $r['id'] ?></td>
    <td><?= $r['student_name'] ?></td>
    <td><?= $r['title'] ?></td>
    <td><?= $r['subject'] ?></td>
    <td><?= $r['description'] ?></td>
    <td><?= $r['professor'] ?></td>
    <td><?= date("d/m/Y", strtotime($r['sent_date'])) ?></td>
    <td><?= $r['status'] ?></td>
    <td>
        <form action="grade_submission.php" method="post">
            <input type="hidden" name="submission_id" value="<?= $r['id'] ?>">

            <input type="number" name="grade" min="0" max="10" step="0.1" required>

            <textarea name="feedback" placeholder="Feedback"></textarea>

            <button type="submit">Salvar</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>
 



