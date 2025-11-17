<!-- Painel do Aluno atualizado com tabela de trabalhos -->
<h2>Painel do Aluno</h2>

<link rel="stylesheet" href="EstiloAluno.css">

</div>
</div>

<div class="work-section">
  <h3>Enviar Trabalho</h3>
  <div class="work-form">
    <div id="submit-message"></div>
    <form id="submit-work-form">
      <div class="form-group">
        <label for="work-title">Título do Trabalho:</label>
        <input type="text" id="work-title" required placeholder="Ex: Redação sobre Meio Ambiente">
      </div>

      <div class="form-group">
        <label for="work-subject">Matéria:</label>
        <select id="work-subject" required>
          <option value="">Selecione a matéria...</option>
          <option value="Português">Português</option>
          <option value="Matemática">Matemática</option>
          <option value="História">História</option>
          <option value="Geografia">Geografia</option>
          <option value="Ciências">Ciências</option>
          <option value="Inglês">Inglês</option>
          <option value="Educação Física">Educação Física</option>
          <option value="Artes">Artes</option>
        </select>
      </div>

      <div class="form-group">
        <label for="work-description">Descrição do Trabalho:</label>
        <input type="text" id="work-description" required placeholder="Descreva brevemente o trabalho realizado">
      </div>

      <div class="form-group">
        <label for="work-teacher">Nome do Professor:</label>
        <input type="text" id="work-teacher" required placeholder="Ex: Professor Carlos">
      </div>

      <button type="submit" class="btn btn-primary">Enviar Trabalho</button>
    </form>
  </div>
</div>

<div class="work-section">
  <h3>Meus Trabalhos Enviados</h3>
  <div id="student-works"></div>

  <!-- Tabela de trabalhos enviados -->
  <table id="works-table" border="1" style="width:100%; margin-top:15px; border-collapse:collapse;">
    <thead>
      <tr>
        <th>Título</th>
        <th>Matéria</th>
        <th>Professor</th>
        <th>Tema</th>
        <th>Data de Envio</th>
        <th>Status</th>
        <th>Nota</th>
      </tr>
    </thead>
    <tbody id="works-body">
      <!-- Trabalho já existente -->
      <tr>
        <td>Trabalho de História</td>
        <td>História</td>
        <td>Carlos</td>
        <td>Ditadura Militar</td>
        <td>—</td>
        <td>Aguardando Avaliação</td>
        <td>—</td>
      </tr>
      <!-- Novos trabalhos serão adicionados aqui via JavaScript -->
    </tbody>
  </table>
</div>

<script>
// Função para adicionar novos trabalhos na tabela
const form = document.getElementById('submit-work-form');
const tbody = document.getElementById('works-body');

form.addEventListener('submit', function(event) {
    event.preventDefault();

    const title = document.getElementById('work-title').value;
    const subject = document.getElementById('work-subject').value;
    const description = document.getElementById('work-description').value;

    // Adiciona nova linha na tabela
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>${title}</td>
        <td>${subject}</td>
        <td>—</td>
        <td>${description}</td>
        <td>${new Date().toLocaleDateString()}</td>
        <td>Aguardando Avaliação</td>
        <td>—</td>
    `;

    tbody.appendChild(row);

    // Limpar formulário
    form.reset();

    // Mensagem de confirmação
    document.getElementById('submit-message').innerHTML = "<p style='color: green;'>Trabalho enviado com sucesso!</p>";
});
</script>
