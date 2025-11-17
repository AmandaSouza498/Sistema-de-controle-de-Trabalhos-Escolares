<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Painel do Professor</title>
    <link rel="stylesheet" href="EstiloProf.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Painel do Professor</h1>
       
    </header>

    <?php if (!empty($messages)): ?>
        <div class="messages">
            <?php foreach($messages as $m): ?>
                <div class="msg <?= $m['type'] ?>"><?= ($m['text']) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="grid">
        <div>
            <div class="card">
               
                <form method="post">
                    <input type="hidden" name="action" value="create_assignment">
                    <label>Título</label>
                    <input type="text" name="title" required>
                    <label>Descrição</label>
                    <textarea name="description" rows="4"></textarea>
                    <label>Data de entrega</label>
                    <input type="date" name="due_date">
                    <button type="submit">Criar trabalho</button>
                </form>
            </div>

            <div class="card" style="margin-top:12px">
                <h2>Registrar submissão</h2>
                <p class="small">Envio manual para arquivos recebidos por email.</p>
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="submit_submission">
                    <label>Matéria</label>
<select name="subject" required>
    <option value="Português">Português</option>
    <option value="Matemática">Matemática</option>
    <option value="Geografia">Geografia</option>
    <option value="História">História</option>
</select>

                    </select>
                    <label>Nome do aluno</label>
                    <input type="text" name="student_name">



                    <label>Arquivo</label>
<input type="file" name="submission_file" id="fileInput" required>

<!-- Espaço de visualização -->
<div id="filePreview" style="margin-top:10px; display:none;">
    <strong>Arquivo selecionado:</strong>
    <p id="fileName"></p>

    <!-- Botão para visualizar / baixar -->
    <a id="downloadLink" href="#" download style="
        display:inline-block;
        padding:6px 10px;
        background:#4361ee;
        color:white;
        border-radius:6px;
        text-decoration:none;
        margin-top:6px;">
        Visualizar / Baixar
    </a>
</div>

<script>
document.getElementById("fileInput").addEventListener("change", function () {
    const file = this.files[0];
    const preview = document.getElementById("filePreview");
    const nameField = document.getElementById("fileName");
    const download = document.getElementById("downloadLink");

    if (file) {
        preview.style.display = "block";
        nameField.textContent = file.name;

        // Cria link temporário para visualização
        const url = URL.createObjectURL(file);
        download.href = url;
        download.download = file.name;
    } else {
        preview.style.display = "none";
    }
});
</script>



                    <button type="submit">Registrar submissão</button>
                </form>
            </div>

            
    <h2>Avaliar Trabalhos</h2>

            </p>

            <form method="post">
                <input type="hidden" name="action" value="grade_submission">
                <input type="hidden" name="submission_id" value="<?= ($s['id']) ?>">

                <p>Digite a nota</p>
<input type="number" name="grade" min="1" max="10" step="0.01" required
       placeholder="Digite a nota">

      <p> <label>Feedback do professor</label> </p>
<textarea name="feedback" rows="4" 
          placeholder="Escreva aqui seu comentário sobre o trabalho..."
          style="width:100%;padding:8px;border-radius:6px;border:1px solid #ccc;"></textarea>


                          
            <button> Salvar Avaliação </button>

            </form>

        </div>
 
</div>
                
</div>
</body>
</html>
