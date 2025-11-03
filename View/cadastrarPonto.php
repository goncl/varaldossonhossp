<?php
// Inicia a sessão para lidar com possíveis mensagens de erro
if(!isset($_SESSION)) {
    session_start();
}

// Opcional: Incluir o header se estiver usando includes
require_once 'includes/header.php'; 
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastrar Novo Ponto de Coleta</title>
<link rel="stylesheet" href="estilo.css">

<style>
.main-cadastro {
    display: flex; /* Habilita o Flexbox */
    flex-direction: column; /* Coloca os filhos (header, container, footer) em coluna */
    align-items: center; /* Centraliza o conteúdo horizontalmente (o container) */
    justify-content: center; /* Centraliza o conteúdo verticalmente (se body tiver altura) */
    min-height: 100vh; /* Garante que o body ocupa 100% da altura da viewport */
    margin: 0; /* Remove margens padrão do body */
    padding: 20px; /* Adiciona um pequeno padding para não 'grudar' nas bordas */
    box-sizing: border-box;
}
/* 2. Estiliza o contêiner do formulário */
.container-cadastro {
    width: 90%; /* Largura padrão */
    max-width: 500px; /* Define uma largura máxima para não esticar muito */
    padding: 30px;
    background-color: #ffffff; /* Fundo branco para destaque */
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    
    /* Centraliza o TEXTO e os elementos de bloco dentro dele */
    text-align: center; 
}

/* 3. Garante que os campos fiquem em bloco e centraliza horizontalmente dentro do container */
.container-cadastro label,
.container-cadastro input[type="text"],
.container-cadastro button,
.container-cadastro .btn-secondary {
    display: block; /* Garante que cada item ocupe uma linha (um em cima do outro) */
    width: 100%; /* Ocupa 100% da largura do container */
    margin-left: auto; /* Centralização mágica de bloco horizontal */
    margin-right: auto; /* Centralização mágica de bloco horizontal */
    margin-bottom: 15px; /* Espaçamento entre os campos */
}

.container-cadastro input[type="text"] {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

/* 4. Centraliza o H1 */
.container-cadastro h1 {
    text-align: center;
    margin-bottom: 25px;
}
</style> 
</head>
<?php require_once 'includes/header.php'; ?>
    <main class="main-cadastro">    
        <div class="container-cadastro">
            
            <h1>📍 Cadastrar Ponto de Coleta</h1>

            <p>Preencha os dados abaixo para registrar um novo local de coleta.</p>

            <?php 
            // 🚨 Exibir mensagem de erro da sessão, se houver 🚨
            if (isset($_SESSION['erro_cadastro_ponto'])) {
                echo "<p style='color: red; background-color: #ffe0e0; padding: 10px; border-radius: 5px;'>❌ **Erro:** " . htmlspecialchars($_SESSION['erro_cadastro_ponto']) . "</p>";
                // Limpa a variável de sessão para que a mensagem não apareça novamente
                unset($_SESSION['erro_cadastro_ponto']);
            }
            ?>

            <form action="../Controller/Navegacao.php" method="POST">
                
                <label for="txtNome">Nome do Local/Ponto:</label>
                <input type="text" id="txtNome" name="txtNome" required maxlength="100">

                <label for="txtEndereco">Endereço Completo:</label>
                <input type="text" id="txtEndereco" name="txtEndereco" required maxlength="255">
                
                <label for="txtTelefone">Telefone para Contato:</label>
                <input type="text" id="txtTelefone" name="txtTelefone" placeholder="(XX) XXXXX-XXXX" maxlength="15">
                
                <label for="txtHorario">Horário de Funcionamento (Ex: Seg a Sex, 9h-18h):</label>
                <input type="text" id="txtHorario" name="txtHorario" required maxlength="150">

                <br>
                <button type="submit" name="btnCadastrarPonto" class="btn">
                    Salvar Ponto de Coleta
                </button>
                
                <a href="gerenciarPonto.php" class="btn" style="display: inline-block; margin-top: 10px;">
                    Cancelar e Voltar
                </a>
                
            </form>
        </div>
    </main>
<?php require_once 'includes/footer.php'; ?>