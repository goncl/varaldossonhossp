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
require_once '../Controller/UsuarioController.php';
$uController = new UsuarioController();

// 3. Tenta listar todos os pontos
$usuarios = $uController->listar(); 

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
            
            <h1>⚙️ Gerenciar Usuário</h1>

            <?php 
            if (isset($_SESSION['sucesso_cadastro_usuario'])) {
                echo "<p style='color: green; background-color: #e6ffe6; padding: 10px; border-radius: 5px;'>✅ " . htmlspecialchars($_SESSION['sucesso_cadastro_usuario']) . "</p>";
                unset($_SESSION['sucesso_cadastro_usuario']);
            }
            if (isset($_SESSION['erro_gerenciar_usuario'])) {
                echo "<p style='color: red; background-color: #ffe0e0; padding: 10px; border-radius: 5px;'>❌ **Erro:** " . htmlspecialchars($_SESSION['erro_gerenciar_usuario']) . "</p>";
                unset($_SESSION['erro_gerenciar_usuario']);
            }
            ?>

            <a href="cadastrarUsuario.php" class="btn">
                Cadastrar Novo Usuário
            </a>

            <?php if (!empty($usuarios)): ?>
                
                <table class="tabela-Usuarios">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Data Cadastro</th>
                            <th>Tipo</th>
                            <th>Notificações</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                        <?php 
                        /** @var Usuarios $usuario */ // Ajuda o IDE
                        foreach ($usuarios as $usuario): 
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($usuario->getId()); ?></td>
                                <td><?php echo htmlspecialchars($usuario->getNome()); ?></td>
                                <td><?php echo htmlspecialchars($usuario->getEmail()); ?></td>
                                <td><?php echo htmlspecialchars($usuario->getDataCadastro()); ?></td>
                                <td><?php echo htmlspecialchars($usuario->getTipo()); ?></td>
                                <td><?php echo htmlspecialchars($usuario->getNotificacao()); ?></td>
                                <td>
                                    <a href="editarUsuario.php?id=<?php echo htmlspecialchars($usuario->getId()); ?>" class="btn" style="background-color:darkorange">Editar</a>
                                    
                                    <a href="../Controller/Navegacao.php?action=excluirUsuario&Id=<?php echo htmlspecialchars($usuario->getId()); ?>" 
                                    class="btn" style="background-color: red;"
                                    onclick="return confirm('Tem certeza que deseja excluir o usuário: <?php echo htmlspecialchars($usuario->getNome()); ?>? Esta ação é irreversível.');">
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php else: ?>
                <p>Ainda não há Usuários cadastrados. Que tal adicionar o primeiro?</p>
            <?php endif; ?>

        </div>
    </main>        
<?php require_once 'includes/footer.php'; ?>
