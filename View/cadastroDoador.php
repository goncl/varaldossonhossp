<?php 
// --- É crucial iniciar a sessão antes de acessar $_SESSION ---
if(!isset($_SESSION)) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar Cadastro de Doador</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<?php require_once 'includes/header.php'; ?>

    <main>
        <?php
        if (isset($_SESSION['erro_doador'])) {
            echo '<div style="color: red; padding: 10px; border: 1px solid red;">';
            echo htmlspecialchars($_SESSION['erro_doador']); // Exibe a mensagem de erro
            echo '</div>';
            unset($_SESSION['erro_doador']); // Limpa a sessão após exibir
        }
        ?>
        <h1>Complete seu Cadastro</h1>
        <p>Insira suas informações de contato para finalizar o registro como Doador.</p>
        <br/>
        <form action="../Controller/Navegacao.php" method="POST">
            
            <fieldset>
                <legend>Dados de Contato e Endereço</legend>

                <div>
                    <label for="telefone">Telefone:</label>
                    <input type="tel" id="telefone" name="telefone" 
                        placeholder="(99) 99999-9999" required 
                        pattern="[0-9]{2} [0-9]{5}-[0-9]{4}">
                    <small>Formato: 99 99999-9999</small>
                </div>

                <div>
                    <label for="endereco">Endereço Completo:</label>
                    <textarea id="endereco" name="endereco" rows="3" 
                            placeholder="Rua, Número, Bairro, Cidade - Estado" 
                            required></textarea>
                </div>
            </fieldset>

            <button type="submit" name="btnFinalizarDoador">
                Finalizar Cadastro e Ser Doador
            </button>
            
        </form>

    </main>
<?php require_once 'includes/footer.php'; ?>