<?php
    // Inicia a sessão se ainda não estiver iniciada
    if (!isset($_SESSION)) {
        session_start();
    }
    require_once 'Controller/CartinhasController.php';

    $cartinhasController = new CartinhasController();

    // Chama o novo método para as 3 últimas finalizadas
    $resultadoUltimasFinalizadas = $cartinhasController->listarUltimasCartinhasFinalizadasGeral(3);

    $num_ultimas = 0;
    if ($resultadoUltimasFinalizadas && $resultadoUltimasFinalizadas->num_rows > 0) {
        $num_ultimas = $resultadoUltimasFinalizadas->num_rows;
    }
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Varal dos Sonhos</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<?php require_once 'View/includes/header.php'; ?>

    <main>
      <section class="apresentacao">
        <div class="nuvem-container">
          <img src="img/logo-nuvem1.png" alt="nuvem" class="nuvem" width="400">
          <br>
          <img src="img/menssagem.png" alt="menssagem" class="nuvem" width="330">
          <br>
          <a href="View/cartinhas.php" class="btn">Quero Adotar um Sonho</a>
        </div>
      </section>
      <section class="apresentacao">
            </section>
        
        <section class="ultimas-finalizadas">
        <h2>✨ Últimos Sonhos Realizados no Varal</h2>
        <p>Veja os presentes que já foram entregues graças à generosidade dos nossos doadores.</p>
        
        <?php if ($num_ultimas > 0 && $resultadoUltimasFinalizadas): ?>
            <div class="cartinhas-grid"> 
                <?php while($cartinhaI = $resultadoUltimasFinalizadas->fetch_assoc()): ?>
                    <div class="cartinha-item finalizada-index">
                        <p class="sonho-realizado">✅ SONHO REALIZADO</p>
                        <img src="<?php echo BASE_URL . htmlspecialchars($cartinhaI['Imagem']); ?>" alt="Foto da Criança" class="foto-finalizada">
                        <h4><?php echo htmlspecialchars($cartinhaI['NomeCrianca']); ?></h4>
                        <p><strong>Sonho:</strong> <?php echo htmlspecialchars($cartinhaI['Sonho']); ?></p>
                        
                        <p>Entregue em: <?php echo htmlspecialchars($cartinhaI['DataEntrega']); ?></p>
                        </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p>Nenhuma entrega finalizada ainda. Seja o primeiro a realizar um sonho!</p>
        <?php endif; ?>
    </section>
    </main>

<?php require_once 'View/includes/footer.php'; ?>

