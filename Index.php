<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Controle de Trabalhos Escolares</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>EscolaExpress</h1>

<!-- Imagem ao lado do título -->
<img src="Captura de tela_17-11-2025_113027_www.canva.com.jpeg" class="logo-login">

        <p>Bem-vindos Alunos e Professores</p>
    </div>

    <div style="text-align: center; margin-top: 40px;">

        <main class="main-content">

            <!-- Login de Alunos -->
            <section class="login-section" id="student-login">
                <h2>Acesso do Aluno</h2>
                <div id="student-message"></div>

                <!-- Formulário do Aluno -->
                <form id="student-form" action="PainelAluno.php" method="post">
                    <div class="form-group">
                        <label for="student-name">Nome:</label>
                        <input type="text" id="student-name" name="student-name" required>
                    </div>

                    <div class="form-group">
                        <label for="student-id">Matrícula:</label>
                        <input type="text" id="student-id" name="student-id" required>
                    </div>

                    <div class="form-group">
                        <label for="student-password">Senha:</label>
                        <input type="password" id="student-password" name="student-password" required>
                    </div>

                    <button type="submit" class="btn btn-primary"  onclick="window.location.href='PainelAluno.php'">Entrar como Aluno</button>
                </form>
            </section>

            
            <!-- Login de Professores -->
            <section class="login-section" id="teacher-login" style="margin-top: 40px;">
                <h2>Acesso do Professor</h2>
                <div id="teacher-message"></div>

                <!-- Formulário do Professor -->
                <form id="teacher-form" action="PainelProf.php" method="post">
                    <div class="form-group">
                        <label for="teacher-username">Nome de Usuário:</label>
                        <input type="text" id="teacher-username" name="teacher-username" required>
                    </div>

                    <div class="form-group">
                        <label for="teacher-password">Senha:</label>
                        <input type="password" id="teacher-password" name="teacher-password" required>
                    </div>

                    <button type="submit" class="btn btn-primary"  onclick="window.location.href='PainelProf.php'">Entrar como Professor</button>


                </form>
            </section>

        </main>
    </div>

    <div class="footer">
        <p>© 2025 Sistema de Trabalhos Escolares - Desenvolvido para facilitar o controle acadêmico</p>
    </div>
</div>
</body>
</html>
