<?php
if (!isset($_SESSION)) {
    session_start();
}

    // --- 1. PREPARAÇÃO DA SESSÃO ---
    // Verifica se há um usuário logado e qual é o tipo (para controle de botão)
    $isDoador = false;
    if (isset($_SESSION['Usuarios'])) {
        require_once '../Model/Usuarios.php';
        $usuarioLogado = unserialize($_SESSION['Usuarios']);
        // Verifica se o objeto existe e se o tipo é Doador
        if ($usuarioLogado && $usuarioLogado->getTipo() === 'Doador') {
            $isDoador = true;
        }
    }

    // 1. Incluir e Instanciar o Controller
    require_once '../Controller/CartinhasController.php';
    
    $cartinhasController = new CartinhasController();

    $cartinhas = $cartinhasController->listarPorStatus('Disponivel');

    $num_cartinhas = 0;
    if ($cartinhas) {
        $num_cartinhas = $cartinhas->num_rows;
    }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Varal Virtual - Varal dos Sonhos</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<?php require_once 'includes/header.php'; ?>
    <main>
        <div class="varal-virtual-container">
            <h1>Varal Virtual</h1>
            <p>Escolha uma cartinha e realize o sonho de uma criança.</p> 
            <p>Cada adoção é um sorriso transformado em realidade.</p>
            <?php
                // Bloco para exibir mensagens de Adoção
                if (isset($_GET['msg'])) {
                    $mensagem = '';
                    $classe = '';
                    
                    switch ($_GET['msg']) {
                        case 'falhaAdocao':
                            $mensagem = '❌ Ops! Esta cartinha não pôde ser adotada. Ela pode ter sido adotada por outra pessoa agora mesmo.';
                            $classe = 'mensagem-erro';
                            break;
                        case 'erroAdocao':
                            // Se houver detalhe do erro (exceção), exibe
                            $detalhe = $_GET['detalhe'] ?? 'Erro desconhecido ao processar a adoção.';
                            $mensagem = "🛑 Erro Crítico de Adoção: $detalhe";
                            $classe = 'mensagem-critica';
                            break;
                        // A mensagem de sucesso (sucessoAdocao) será exibida no minhasAdocoes.php,

                        case 'sucessoAdocao': 
                            $mensagem = '✅ Sucesso! Cartinha adotada. Vá para a seção Minhas Adoções!';
                            $classe = 'mensagem-sucesso';
                            break;
                    }
                    
                    if ($mensagem) {
                        // Remove o parâmetro 'msg' da URL para não exibir de novo ao atualizar a página
                        echo '<div class="' . $classe . ' mensagem-flutuante">' . htmlspecialchars($mensagem) . '</div>';
                        echo '<script>
                                if(window.history.replaceState) {
                                    const url = new URL(window.location.href);
                                    url.searchParams.delete("msg");
                                    url.searchParams.delete("detalhe");
                                    window.history.replaceState({path:url.href}, "", url.href);
                                }
                            </script>';
                    }
                }
            ?>
            
            <?php if ($num_cartinhas > 0): ?>
                <h2><?php echo $num_cartinhas; ?> Cartinha(s) Disponível(is) para Adoção</h2>
                
                <div class="cartinhas-grid">
                    <?php while($cartinha = $cartinhas->fetch_assoc()): ?>
                        <div class="cartinha-item">

                            <?php 
                                $caminho_foto = $cartinha['Imagem'] ?? null; 
                            ?>
                            <?php if ($caminho_foto): ?>
                                <div class="cartinha-foto">
                                    <img src="../<?php echo htmlspecialchars($caminho_foto); ?>" alt="Foto da Cartinha" style="max-width: 40%; height: 20%; border-radius: 8px;">
                                </div>
                            <?php endif; ?>
                            <h3><?php echo htmlspecialchars($cartinha['NomeCrianca']); ?> (<?php echo htmlspecialchars($cartinha['Idade']); ?> anos)</h3>
                            <p><strong>Sonho:</strong> <?php echo htmlspecialchars($cartinha['Sonho']); ?></p>
                            
                            <?php if (!empty($cartinha['valorEstimado'])): ?>
                                <p><strong>Valor Estimado:</strong> R$ <?php echo number_format($cartinha['valorEstimado'], 2, ',', '.'); ?></p>
                            <?php endif; ?>

                            <?php if (!empty($cartinha['nomePontoColeta'])): ?>
                                <p>
                                    <strong>Ponto de Coleta:</strong> 
                                    <br>
                                    Nome: <?php echo htmlspecialchars($cartinha['nomePontoColeta']); ?>
                                    
                                    <?php 
                                    if (!empty($cartinha['enderecoPontoColeta'])): 
                                    ?>
                                        <br>
                                        Endereço: <?php echo htmlspecialchars($cartinha['enderecoPontoColeta']); ?>
                                    <?php endif; ?>
                                </p>
                            <?php else: ?>
                                <p class="mensagem-alerta">
                                    <strong>Ponto de Coleta:</strong> Não definido.
                                    <br>
                                    *Entre em contato com a administração para saber onde entregar o presente.
                                </p>
                            <?php endif; ?>

                            <p class="status-cartinha"><strong>Status:</strong> <?php echo htmlspecialchars($cartinha['Estatus']); ?></p>

                            <?php if ($isDoador): ?>
                                <a href="../Controller/Navegacao.php?action=adotarCartinha&id=<?php echo $cartinha['Id']; ?>" class="btn-adotar">Adotar Cartinha</a>
                            <?php else: ?>
                                <a href="login.php" class="btn-adotar btn-alerta">Faça login para adotar</a>
                            <?php endif; ?>

                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p class="mensagem-alerta">🎉 Todas as cartinhas foram adotadas! Volte em breve.</p>
            <?php endif; ?>

        </div>
    </main>
<?php require_once 'includes/footer.php'; ?>