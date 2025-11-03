<?php
    // Inicia a sessão (se não estiver iniciada)
    if (!isset($_SESSION)) {
        session_start();
    }
    
    $isDoador = false;
    $usuarioLogado = null;
    
    if (isset($_SESSION['Usuarios'])) {
        // Incluir o Model é CRUCIAL para que o unserialize funcione
        require_once '../Model/Usuarios.php'; 
        
        // Tenta transformar a string serializada de volta em objeto (Corrige o Fatal Error)
        $usuarioLogado = unserialize($_SESSION['Usuarios']);
        
        // Verifica se é realmente um objeto Usuarios E se o tipo é Doador
        if ($usuarioLogado instanceof Usuarios && $usuarioLogado->getTipo() === 'Doador') {
            $isDoador = true;
        }
    }
    
    // Redireciona se não for um Doador válido
    if (!$isDoador) {
        header("Location: login.php?msg=acessoNegado");
        exit();
    }

    // --- 2. PREPARAÇÃO DOS DADOS (Agora seguro para usar $usuarioLogado) ---
    require_once '../Controller/CartinhasController.php';
    require_once '../Controller/DoadoresController.php';
    // O require_once '../Model/Usuarios.php'; já foi feito acima!

    // Agora é seguro chamar getId()
    $usuarioId = $usuarioLogado->getId();
    
    $doadoresController = new DoadoresController();
// Chamamos o método que você criou para converter o ID 3 para o ID 1
$doadorId = $doadoresController->buscarIdDoadorPorUsuarioId($usuarioId); 

// 🎯 Verificação crítica: Se ele não for um Doador válido na tabela doadores, $doadorId será 'false' ou 0.
if (!$doadorId) {
    // Se o usuário logado (ID 3) não tiver registro na tabela 'doadores',
    // a listagem deve ser 0 (vazia). Podemos forçar a 0.
    $doadorId = 0; 
}

$cartinhasController = new CartinhasController();

// Chama o método que criamos no Controller (agora com o ID CORRETO!)
$resultado = $cartinhasController->listarCartinhasAdotadas($doadorId);

$cartinhasAdotadas = [];
$num_adocoes = 0;
    if ($resultado && $resultado->num_rows > 0) {
        $num_adocoes = $resultado->num_rows;
    }

$resultadoFinalizados = $cartinhasController->listarCartinhasFinalizadas($doadorId);

$num_finalizados = 0;
if ($resultadoFinalizados && $resultadoFinalizados->num_rows > 0) {
    $num_finalizados = $resultadoFinalizados->num_rows;
}    
?>
<?php
// ... após session_start() e includes ...

// 🛑 BLOCO DE MENSAGENS DE AÇÃO 🛑
if (isset($_GET['msg'])) {
    $mensagem = '';
    $tipo = ''; // 'sucesso' ou 'erro'

    switch ($_GET['msg']) {
        case 'entregaSucesso':
            $mensagem = '🎉 Parabéns! O presente foi marcado como Entregue. Seu gesto de solidariedade já fez uma criança feliz!';
            $tipo = 'sucesso';
            break;
        
        case 'cancelamentoSucesso':
            $mensagem = '↩️ Adoção Cancelada. A cartinha voltou para o varal e está disponível para ser adotada por outro doador.';
            $tipo = 'alerta'; // Ou 'sucesso', mas 'alerta' dá o tom certo de reversão
            break;

        case 'erroFinalizar':
        case 'erroCancelar':
            $mensagem = '⚠️ Ops! Ocorreu uma falha ao processar sua solicitação. Tente novamente.';
            $tipo = 'erro';
            break;

        // Você pode adicionar outras mensagens aqui, como 'acaoInvalida'
    }
}
// 🛑 FIM BLOCO DE MENSAGENS DE AÇÃO 🛑

// ... o resto do seu código HTML/PHP começa aqui ...
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Cartinhas Adotadas</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<?php require_once 'includes/header.php'; ?>
    <main>
        <div class="carrinho-container">
            <h1>🎁 Minhas Adoções no Varal</h1>
            <p>Aqui estão os sonhos que você se comprometeu a realizar.</p>
            <?php 
                if (!empty($mensagem_exibir)) {
                    // Verifica se a variável de mensagem foi preenchida e exibe o alerta
                    echo '<div class="alert alert-' . $tipo_alerta . '" role="alert">' . $mensagem_exibir . '</div>';
                }
            ?>
            <?php 
                // Exibe mensagens de sucesso/erro (vindos da Navegacao.php)
                if (isset($_GET['msg']) && $_GET['msg'] == 'cartinhaAdotada'): 
            ?>
            <div class="mensagem-sucesso">
                🎉 Parabéns! A cartinha foi adotada com sucesso! Veja abaixo os detalhes para a entrega.
            </div>

            <script>
                if(window.history.replaceState) {
                    const url = new URL(window.location.href);
                    url.searchParams.delete("msg");
                    window.history.replaceState({path:url.href}, "", url.href);
                }
            </script>

            <?php endif; ?>
            
            <?php if ($num_adocoes > 0): ?>
                <h2>Você adotou <?php echo $num_adocoes; ?> sonho(s)!</h2>
                
                <div class="adocoes-list">
                    
                    <?php while($cartinha = $resultado->fetch_assoc()): ?>
                        
                        <div class="adocoes-item">
                            <?php 
                                // Assumindo que o caminho no BD é 'uploads/cri4.jpg' e você está em View/
                                $caminho_foto = $cartinha['Imagem'] ?? null; 
                            ?>
                            <?php if ($caminho_foto): ?>
                                <div class="cartinha-foto">
                                    <img src="../<?php echo htmlspecialchars($caminho_foto); ?>" alt="Foto da Cartinha" style="max-width: 40%; height: 20%; border-radius: 8px;">
                                </div>
                            <?php endif; ?>
                            <h3>Criança: <?php echo htmlspecialchars($cartinha['NomeCrianca']); ?> (<?php echo htmlspecialchars($cartinha['Idade']); ?> anos)</h3>
                            <p><strong>Sonho:</strong> <?php echo htmlspecialchars($cartinha['Sonho']); ?></p>
                            <p><strong>Valor Estimado:</strong> R$ <?php 
                                if (isset($cartinha['ValorEstimado'])) {
                                    echo number_format($cartinha['ValorEstimado'], 2, ',', '.'); 
                                } else {
                                    echo '0,00';
                                }
                            ?></p>
                            
                            <div class="ponto-coleta-info">
                                <h4>Local de Entrega:</h4>
                                <?php if ($cartinha['nomePontoColeta']): ?>
                                    <p><strong>Ponto de Coleta:</strong> <?php echo htmlspecialchars($cartinha['nomePontoColeta']); ?></p>
                                    <p><strong>Endereço:</strong> <?php echo htmlspecialchars($cartinha['enderecoPontoColeta']); ?></p>
                                    <p class="data-limite">Por favor, entregue o presente até a data limite da campanha.</p>
                                <?php else: ?>
                                    <p class="mensagem-alerta">⚠️ Ponto de Coleta não definido. Acompanhe as atualizações ou entre em contato com a administração.</p>
                                <?php endif; ?>
                            </div>
                            <div class="adocoes-botoes">
                                <a href="../Controller/navegacao.php?acao=finalizar&cartinhaId=<?php echo htmlspecialchars($cartinha['Id']); ?>" class="btn btn-sucesso">
                                    ✅ Presente Entregue
                                </a>
                                
                                <a href="../Controller/navegacao.php?acao=cancelar&cartinhaId=<?php echo htmlspecialchars($cartinha['Id']); ?>" class="btn btn-alerta" onclick="return confirm('Tem certeza que deseja cancelar esta doação? A cartinha voltará para o varal.');">
                                    ❌ Cancelar Adoção
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                    
                </div>
                
            <?php else: ?>
                <p class="mensagem-alerta">Você ainda não adotou nenhuma cartinha. Vá ao <a href="cartinhas.php">Varal Virtual</a> e escolha um sonho para realizar!</p>
            <?php endif; ?>

        </div>
        </div> <div class="historico-container">
            <hr>
            <h1>🌟 Histórico de Sonhos Realizados</h1>
            <p>Seus gestos de solidariedade que já fizeram crianças felizes!</p>
            
                        <?php if ($num_finalizados > 0 && $resultadoFinalizados): ?>
                        <h2>Você já finalizou <?php echo $num_finalizados; ?> sonho(s)!</h2>
                        
                        <div class="finalizados-list adocoes-list">
                            <?php while($cartinhaF = $resultadoFinalizados->fetch_assoc()): ?>
                        
                        <div class="adocoes-item finalizado-item">
                            
                            <?php 
                                $caminho_foto_f = $cartinhaF['Imagem'] ?? null; 
                            ?>
                            <?php if ($caminho_foto_f): ?>
                                <div class="cartinha-foto">
                                    <img src="../<?php echo htmlspecialchars($caminho_foto_f); ?>" alt="Foto da Cartinha Finalizada" style="max-width: 40%; height: 20%; border-radius: 8px; opacity: 0.7;">
                                </div>
                            <?php endif; ?>
                            
                            <h3>Criança: <?php echo htmlspecialchars($cartinhaF['NomeCrianca']); ?></h3>
                            <p><strong>Sonho:</strong> <?php echo htmlspecialchars($cartinhaF['Sonho']); ?></p>
                            <p><strong>Finalizado em:</strong> <?php echo date('d/m/Y', strtotime($cartinhaF['DataEntrega'])); ?></p>
                            
                            <span class="tag-finalizado">✅ SONHO REALIZADO</span>
                        </div>
                    <?php endwhile; ?>
                    
                </div>
                
            <?php else: ?>
                <p class="mensagem-alerta">Você ainda não finalizou a entrega de nenhum presente. Que tal começar com as suas adoções ativas?</p>
            <?php endif; ?>

        </div>
    </main>
<?php require_once 'includes/footer.php'; ?>
