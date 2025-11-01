<?php
    // Inicia a sessão se ainda não estiver iniciada
    if (!isset($_SESSION)) {
        session_start();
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
    </main>

<?php require_once 'View/includes/footer.php'; ?>

