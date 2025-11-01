<?php

if(!isset($_SESSION)) {
    session_start();
}
// Assumindo que o Controller inclui o Model, mas incluir ambos é seguro.
require_once '../Controller/PontosColetaController.php';
require_once '../Model/PontosColeta.php'; 

// 1. Instancia o Controller
$pcController = new PontosColetaController();

// 2. Chama o método listar() para obter o array de objetos PontosColeta
$lista_pontos = $pcController->listar(); 
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pontos de Coleta - Varal dos Sonhos</title>
    <link rel="stylesheet" href="../css/style.css">
    
</head>
<?php require_once 'includes/header.php'; ?>

    <main>
        <section class="apresentacao">
            <div class="container-apresentacao">
                <img src="../img/logo-sem-fundo.png" alt="nuvem" class="nuvem" width="400">
            </div>                
        </section>

            <h2>Ponto de Coleta</h2>
            <section class="pontos-lista container-fluid">
        
                <?php if (empty($lista_pontos)): ?>
                    <div class="pontos-lista" style="text-align: center;">
                        <p>Ainda não há Pontos de Coleta cadastrados. 😢</p>
                    </div>
                <?php else: ?>
                
                    <?php 
                    // Loop para exibir cada ponto de coleta
                    /** @var PontosColeta $ponto */ // Ajuda para o IDE
                    foreach ($lista_pontos as $ponto): 
                    ?>
            <div class="pontos-lista cartinha">
                <h3><?php echo htmlspecialchars($ponto->getNome()); ?></h3>
                    
                    <p>
                        <strong>Endereço:</strong> <?php echo htmlspecialchars($ponto->getEndereco()); ?>
                    </p>
                    
                    <p>
                        <strong>Horário:</strong> <?php echo htmlspecialchars($ponto->getHorario()); ?>
                    </p>

                    <?php if ($ponto->getTelefone()): ?>
                        <p>
                            <strong>Contato:</strong> <?php echo htmlspecialchars($ponto->getTelefone()); ?>
                        </p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

        <?php endif; ?>

    </section>
    </main>

<?php require_once 'includes/footer.php'; ?>
