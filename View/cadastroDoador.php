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
            $mensagemPrincipal = '';
            $classeMensagem = '';
            $tituloMensagem = '';

            // --- 1. PRIORIDADE: MENSAGEM DE REDIRECIONAMENTO PARA ADOÇÃO ---
            if (isset($_GET['msg']) && $_GET['msg'] === 'completeCadastro') {
                
                // Tenta extrair a ID da Cartinha salva no redirect_to da sessão
                $cartinhaTxt = '';
                if (isset($_SESSION['redirect_to']) && preg_match('/&id=(\d+)/', $_SESSION['redirect_to'], $matches)) {
                    $cartinhaId = $matches[1];
                    $cartinhaTxt = " para finalizar a adoção da cartinha **#$cartinhaId**!";
                }
                
                $tituloMensagem = '🛑 Quase lá! Cadastro Pendente';
                $mensagemPrincipal = 'Complete seu cadastro de Doador agora' . $cartinhaTxt . '<br>Após finalizar, você será automaticamente redirecionado para confirmar a adoção.';
                $classeMensagem = 'mensagem-aviso-importante'; // Usaremos a classe amarela/laranja
                
            } 
            // --- 2. SE NÃO HOUVER A MENSAGEM PRINCIPAL, VERIFICA ERROS DE SESSÃO ---
            elseif (isset($_SESSION['erro_doador'])) {
                
                $tituloMensagem = '❌ Erro no Formulário';
                $mensagemPrincipal = htmlspecialchars($_SESSION['erro_doador']); // Exibe a mensagem de erro
                $classeMensagem = 'mensagem-erro-sessao'; // Usaremos uma classe vermelha
                unset($_SESSION['erro_doador']); // Limpa a sessão após exibir
            }

            // --- 3. EXIBE A MENSAGEM (SE HOUVER ALGUMA) ---
            if ($mensagemPrincipal) {
                echo '<div class="' . $classeMensagem . '">';
                echo '<h3>' . $tituloMensagem . '</h3>';
                echo '<p>' . $mensagemPrincipal . '</p>';
                echo '</div>';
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