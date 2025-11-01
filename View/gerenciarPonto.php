<?php
// Inicia a sessão para lidar com mensagens e acesso
if(!isset($_SESSION)) {
    session_start();
}
require_once '../Model/Usuarios.php';
// 1. Verifica se o usuário tem permissão (Assumindo que apenas Admin pode gerenciar)
// Adapte o 'Admin' para o tipo de usuário que você usa para gerenciamento
if (!isset($_SESSION['Usuarios']) || unserialize($_SESSION['Usuarios'])->getTipo() !== 'Admin') {
    // Redireciona ou exibe erro se não for admin
    header('Location: ../View/login.php?msg=acessoNegado');
    exit();
}

// 2. Inclui o Controller e o Model necessários
require_once '../Controller/PontosColetaController.php';
$pcController = new PontosColetaController();

// 3. Tenta listar todos os pontos
$pontos = $pcController->listar(); 

// Incluir o header (se usar um arquivo comum)
require_once 'includes/header.php'; 
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Pontos de Coleta</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<?php require_once 'includes/header.php'; ?>
    <main>
        <div class="container-gerenciar">
            
            <h1>⚙️ Gerenciar Pontos de Coleta</h1>

            <?php 
            if (isset($_SESSION['sucesso_cadastro_ponto'])) {
                echo "<p style='color: green; background-color: #e6ffe6; padding: 10px; border-radius: 5px;'>✅ " . htmlspecialchars($_SESSION['sucesso_cadastro_ponto']) . "</p>";
                unset($_SESSION['sucesso_cadastro_ponto']);
            }
            if (isset($_SESSION['erro_gerenciar_ponto'])) {
                echo "<p style='color: red; background-color: #ffe0e0; padding: 10px; border-radius: 5px;'>❌ **Erro:** " . htmlspecialchars($_SESSION['erro_gerenciar_ponto']) . "</p>";
                unset($_SESSION['erro_gerenciar_ponto']);
            }
            ?>

            <a href="cadastrarPonto.php" class="btn">
                Cadastrar Novo Ponto
            </a>

            <?php if (!empty($pontos)): ?>
                
                <table class="tabela-pontos">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Endereço</th>
                            <th>Telefone</th>
                            <th>Horário</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                        <?php 
                        /** @var PontosColeta $ponto */ // Ajuda o IDE
                        foreach ($pontos as $ponto): 
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($ponto->getId()); ?></td>
                                <td><?php echo htmlspecialchars($ponto->getNome()); ?></td>
                                <td><?php echo htmlspecialchars($ponto->getEndereco()); ?></td>
                                <td><?php echo htmlspecialchars($ponto->getTelefone()); ?></td>
                                <td><?php echo htmlspecialchars($ponto->getHorario()); ?></td>
                                <td>
                                    <a href="editarPonto.php?id=<?php echo htmlspecialchars($ponto->getId()); ?>" class="btn" style="background-color:darkorange">Editar</a>
                                    
                                    <a href="../Controller/Navegacao.php?action=excluirPonto&Id=<?php echo htmlspecialchars($ponto->getId()); ?>" 
                                    class="btn" style="background-color: red;"
                                    onclick="return confirm('Tem certeza que deseja excluir o ponto: <?php echo htmlspecialchars($ponto->getNome()); ?>? Esta ação é irreversível.');">
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php else: ?>
                <p>Ainda não há Pontos de Coleta cadastrados. Que tal adicionar o primeiro?</p>
            <?php endif; ?>

        </div>
    </main>        
<?php require_once 'includes/footer.php'; ?>
