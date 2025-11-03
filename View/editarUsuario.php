<?php
// Inicia a sessão (sempre no topo)
if(!isset($_SESSION)) {
    session_start();
}
require_once '../Model/Usuarios.php';
// 1. Verificação de Acesso (Admin)
// Garante que só usuários 'Admin' acessem
if (!isset($_SESSION['Usuarios']) || unserialize($_SESSION['Usuarios'])->getTipo() !== 'Admin') {
    header('Location: login.php?msg=acessoNegado');
    exit();
}

// 2. Verifica e obtém o ID
$id_usuario_editar = $_GET['id'] ?? null;

if (empty($id_usuario_editar) || !is_numeric($id_usuario_editar)) {
    // Redireciona com erro se o ID for inválido ou estiver faltando
    $_SESSION['erro_gerenciar_usuario'] = "❌ ID de usuário para edição é inválido ou está faltando.";
    header('Location: gerenciarUsuarios.php');
    exit();
}

// 3. Inclui os Modelos e Controllers e Carrega o Usuário
require_once '../Model/Usuarios.php';
require_once '../Controller/UsuarioController.php';

$usuario_para_edicao = new Usuarios();
$uController = new UsuarioController();

// Chama o método carregarPorId() da Model
if (!$usuario_para_edicao->carregarPorId((int)$id_usuario_editar)) {
    // Falha ao encontrar o usuário com o ID fornecido
    $_SESSION['erro_gerenciar_usuario'] = "❌ Usuário não encontrado no banco de dados.";
    header('Location: gerenciarUsuarios.php');
    exit();
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuários</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<?php require_once 'includes/header.php'; ?>
<main>

    <section class="container mt-5">
        <h2>Editar Usuário: <?php echo htmlspecialchars($usuario_para_edicao->getNome()); ?></h2>
        
        <form action="../Controller/Navegacao.php" method="POST" class="form-container">
            
            <input type="hidden" name="txtId" value="<?php echo htmlspecialchars($usuario_para_edicao->getId()); ?>">

            <div class="form-group">
                <label for="txtNome">Nome:</label>
                <input type="text" class="form-control" id="txtNome" name="txtNome" 
                    value="<?php echo htmlspecialchars($usuario_para_edicao->getNome()); ?>" required>
            </div>

            <div class="form-group">
                <label for="txtEmail">Email:</label>
                <input type="text" class="form-control" id="txtEmail" name="txtEmail" 
                    value="<?php echo htmlspecialchars($usuario_para_edicao->getEmail()); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="txtSenha">Nova Senha (deixe vazio para manter a atual):</label>
                <input type="password" class="form-control" id="txtSenha" name="txtSenha">
            </div>

            <input type="hidden" name="txtDataCadastro" value="<?php echo htmlspecialchars($usuario_para_edicao->getDataCadastro()); ?>">
            <div class="form-group">
                <label for="txtDataCadastro_display">Data Cadastro:</label>
                <input type="text" class="form-control" id="txtDataCadastro_display" value="<?php echo htmlspecialchars($usuario_para_edicao->getDataCadastro()); ?>" disabled>
            </div>

            <div class="form-group">
                <label for="txtTipo">Tipo de Usuário:</label>
                <select class="form-control" id="txtTipo" name="txtTipo" required>
                    <?php 
                    // Array com os tipos de usuário permitidos. 
                    // Adapte este array aos tipos reais do seu sistema (ex: Doador, Admin, Instituicao, etc.)
                    $tipos_permitidos = ['Admin', 'Doador', 'Usuario', 'Voluntario']; 
                    $tipo_atual = $usuario_para_edicao->getTipo();
                    
                    foreach ($tipos_permitidos as $tipo): 
                        $selected = ($tipo == $tipo_atual) ? 'selected' : '';
                    ?>
                        <option value="<?php echo htmlspecialchars($tipo); ?>" <?php echo $selected; ?>>
                            <?php echo htmlspecialchars($tipo); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="checkNotificacao">Receber Notificação:</label>
                <input type="checkbox" id="checkNotificacao" name="checkNotificacao" 
                    value="on" <?php echo ($usuario_para_edicao->getNotificacao() == '1' ? 'checked' : ''); ?>>
            </div>

            <button type="submit" name="btnAtualizarUsuario">Salvar Alterações</button>
            <a href="gerenciarUsuarios.php" class="btn btn-secondary mt-3">Cancelar</a>
        </form>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>