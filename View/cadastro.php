<?php 
    // Garante que a sessão está iniciada
    if(!isset($_SESSION)) {
        session_start();
    }
    
    // 1. CHECA E CARREGA MENSAGEM DE ERRO (se houver)
    $erro_cadastro = $_SESSION['erro_cadastro'] ?? '';
    
    // 2. LIMPA A VARIÁVEL DE SESSÃO para não reexibir
    if (isset($_SESSION['erro_cadastro'])) {
        unset($_SESSION['erro_cadastro']);
    }
    
    // include_once '../Model/Usuarios.php'; // Esta linha não é estritamente necessária aqui na View
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Varal dos Sonhos</title>
    <link rel="stylesheet" href="../css/style.css"> 
    <style>
        /* Estilo simples para a mensagem de erro */
        .mensagem-erro {
            color: #ff3333;
            font-weight: bold;
            margin: 15px 0;
            padding: 10px;
            border: 1px solid #ff3333;
            border-radius: 4px;
            background-color: #ffe6e6;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }
    </style>
</head>
<?php require_once 'includes/header.php'; ?>
    <main>
        <section class="apresentacao">
            <h2>Cadastro</h2>
            
            <?php if (!empty($erro_cadastro)): ?>
                <div class="mensagem-erro">
                    <?php echo htmlspecialchars($erro_cadastro); ?>
                </div>
            <?php endif; ?>
            
            <form class="formulario" action="../Controller/Navegacao.php" method="POST">
                
                <div>
                    <input type="text" name="txtNome" placeholder="Nome Completo" required>
                </div>

                <div>
                    <input type="email" name="txtEmail" placeholder="E-mail" required>
                </div>

                <div>
                    <input type="password" name="txtSenha" placeholder="Senha" required>
                </div>

                <div>
                    <label><input type="checkbox" name="checkNotificacao"> Aceito receber notificações de novas cartinhas</label>
                </div>

                <div>
                    <button type="submit" name="btnCadastrar" class="btn">Cadastrar</button>
                </div>
                        
            </form>
        </section>
    </main>

<?php require_once 'includes/footer.php'; ?>
