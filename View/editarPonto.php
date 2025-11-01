<?php
// ==========================================================
// 1. INÍCIO DA LÓGICA PHP (NO TOPO, ANTES DO HTML)
// ==========================================================

if(!isset($_SESSION)) {
    session_start();
}
// É crucial que as classes sejam incluídas antes de usar objetos da sessão
require_once '../Model/Usuarios.php'; 
require_once '../Controller/PontosColetaController.php';

// Verificação de acesso Admin (garante que só administradores editem)
if (!isset($_SESSION['Usuarios']) || unserialize($_SESSION['Usuarios'])->getTipo() !== 'Admin') {
    header('Location: /varaldossonhossp/index.php?msg=acessoNegado'); 
    exit();
}

$pcController = new PontosColetaController();

// 2. Obtém o ID da URL e verifica
$id_ponto = $_GET['id'] ?? null;
$ponto = null; 

if ($id_ponto && is_numeric($id_ponto)) {
    $ponto = $pcController->buscarPorId((int)$id_ponto);
}

// 3. Redireciona se o ponto não for encontrado
if (!$ponto) {
    $_SESSION['erro_gerenciar_ponto'] = "Ponto de Coleta não encontrado ou ID inválido.";
    header('Location: gerenciarPonto.php'); 
    exit();
}

// ==========================================================
// 4. INÍCIO DO HTML DINÂMICO
// ==========================================================
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Ponto de Coleta: <?php echo htmlspecialchars($ponto->getNome()); ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<?php require_once 'includes/header.php'; ?>

<main>

    <section class="container mt-5">
        <h2>Editar Ponto de Coleta: <?php echo htmlspecialchars($ponto->getNome()); ?></h2>
        
        <form action="../Controller/Navegacao.php" method="POST" class="form-container">
            
            <input type="hidden" name="txtIdPonto" value="<?php echo htmlspecialchars($ponto->getId()); ?>">

            <div class="form-group">
                <label for="txtNome">Nome:</label>
                <input type="text" class="form-control" id="txtNome" name="txtNome" 
                    value="<?php echo htmlspecialchars($ponto->getNome()); ?>" required>
            </div>

            <div class="form-group">
                <label for="txtEndereco">Endereço:</label>
                <input type="text" class="form-control" id="txtEndereco" name="txtEndereco" 
                    value="<?php echo htmlspecialchars($ponto->getEndereco()); ?>" required>
            </div>

            <div class="form-group">
                <label for="txtTelefone">Telefone:</label>
                <input type="text" class="form-control" id="txtTelefone" name="txtTelefone" 
                    value="<?php echo htmlspecialchars($ponto->getTelefone()); ?>">
            </div>
            
            <div class="form-group">
                <label for="txtHorario">Horário de Funcionamento:</label>
                <input type="text" class="form-control" id="txtHorario" name="txtHorario" 
                    value="<?php echo htmlspecialchars($ponto->getHorario()); ?>" required>
            </div>

            <button type="submit" name="btnAtualizarPonto" class="btn btn-primary mt-3">Salvar Alterações</button>
            <a href="gerenciarPonto.php" class="btn btn-secondary mt-3">Cancelar</a>
        </form>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>