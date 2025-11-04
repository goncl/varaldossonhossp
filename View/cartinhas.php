<?php
if (!isset($_SESSION)) {
    session_start();
}

// --- 1. PREPARAÇÃO DA SESSÃO E VERIFICAÇÃO DE STATUS ---
$isLogado = false; // Flag para qualquer usuário logado
$isDoadorCompleto = false; // Flag para usuário logado E com perfil 'Doador'

if (isset($_SESSION['Usuarios'])) {
    require_once '../Model/Usuarios.php';
    // Tenta desserializar o objeto de usuário da sessão
    $usuarioLogado = unserialize($_SESSION['Usuarios']);
    
    if ($usuarioLogado) {
        $isLogado = true; // Usuário está logado! 🎉
        
        // Verifica se ele JÁ tem o perfil de Doador completo
        if ($usuarioLogado->getTipo() === 'Doador') {
            $isDoadorCompleto = true;
        }
    }
}
// --------------------------------------------------------

// 2. Incluir e Instanciar o Controller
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
            <div class="linha-varal"></div>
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
                
                <div class="linha-varal"></div> 
                    <div class="carrossel-container">
                    <button id="prevBtn" class="seta">❮</button> 
                    <div id="cartinhasContainer" class="cartinhas-lista">
                        <?php while($cartinha = $cartinhas->fetch_assoc()): ?>
                            <div class="card-cartinha"> 
                                
                                <img src="../img/prendedor.png" alt="Prendedor de roupa" class="prendedor">

                                <?php 
                                    $caminho_foto = $cartinha['Imagem'] ?? null; 
                                    // Ajuste o caminho da imagem da cartinha
                                    $src_foto = $caminho_foto ? "../" . htmlspecialchars($caminho_foto) : "../caminho/para/cartinha-padrao.jpg";
                                ?>
                                <img src="<?php echo $src_foto; ?>" alt="Foto da Cartinha" class="carta">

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
                                        </p>
                                <?php else: ?>
                                    <p class="mensagem-alerta">
                                        <strong>Ponto de Coleta:</strong> Não definido.
                                    </p>
                                <?php endif; ?>
                                
                                <p class="status-cartinha"><strong>Status:</strong> <?php echo htmlspecialchars($cartinha['Estatus']); ?></p>

                                <?php if (!$isLogado): ?>
                                    <a href="login.php" class="btn-adotar btn-alerta">Faça login para adotar</a>
                                <?php elseif (!$isDoadorCompleto): ?>
                                    <a href="cadastroDoador.php?cartinhaId=<?php echo $cartinha['Id']; ?>" class="btn-adotar btn-aviso">Completar Cadastro Doador</a>
                                <?php else: ?>
                                    <a href="../Controller/Navegacao.php?action=adotarCartinha&id=<?php echo $cartinha['Id']; ?>" class="btn">Adotar Cartinha</a>
                                <?php endif; ?>

                            </div> <?php endwhile; ?>
                    </div> <button id="nextBtn" class="seta">❯</button> </div>
                <?php else: ?>
                <p class="mensagem-alerta">🎉 Todas as cartinhas foram adotadas! Volte em breve.</p>
            <?php endif; ?>

        </div>
    </main>
    <script type="module" src="../js/carousel-initializer.js" defer></script>
<?php require_once 'includes/footer.php'; ?>