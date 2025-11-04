<?php 
    // Inicia a sessão para checar se há mensagem de erro
    if (!isset($_SESSION)) {
        session_start();
    }
    $erro_login = $_SESSION['erro_login'] ?? '';
    
    // Limpa a variável de sessão após carregar a mensagem (para não reexibir)
    if (isset($_SESSION['erro_login'])) {
        unset($_SESSION['erro_login']);
    }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Varal dos Sonhos</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Estilo simples para a mensagem de erro */
        .mensagem-erro {
            color: #ff3333;
            font-weight: bold;
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #ff3333;
            border-radius: 4px;
            background-color: #ffe6e6;
        }
    </style>
</head>
<?php require_once 'includes/header.php'; ?>

    <main class="form-container">
        <section class="apresentacao form-section card">
            <div class="container-apresentacao">
                <img src="../img/logo-sem-fundo.png" alt="nuvem" class="nuvem" width="400">
            </div> 
            <h2>Login</h2>
            
            <?php if (!empty($erro_login)): ?>
                <div class="mensagem-erro">
                    <?php echo htmlspecialchars($erro_login); ?>
                </div>
            <?php endif; ?>

            <form class="formulario" action="../Controller/Navegacao.php" method="POST">
                
                <input type="text" name="txtEmail" placeholder="Email" required>
                
                <input type="password" name="txtSenha" placeholder="Senha" required>
                
                <button type="submit" name="btnLogar" class="btn">Iniciar</button>
            </form>
            <p>Não tem cadastro? <a href="../View/cadastro.php">Faça seu cadastro aqui</a></p>
        </section>
    </main>

<?php require_once 'includes/footer.php'; ?>
