<?php
// Certifique-se de que a sessão é iniciada
if(!isset($_SESSION)) {
    session_start();
}

// 1. Inclui o Controller de Cartinhas (necessário para buscar e atualizar)
// Assumindo que a rota correta é ../Controller/CartinhasController.php
require_once '../Controller/CartinhasController.php'; 
require_once '../Model/Cartinhas.php'; // Inclua o Model para usar a classe Usuarios, se necessário

$controller = new CartinhasController();
$cartinha = null;
$mensagem = '';
$cartinhaId = $_GET['id'] ?? ($_POST['id'] ?? null); // Pega o ID da URL ou do POST

// =======================================================
// LÓGICA DE ATUALIZAÇÃO (ROTA DE ENVIO DO FORMULÁRIO)
// =======================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btnAtualizar'])) {
    
    // 🛑 TRATAMENTO DA IMAGEM: A parte mais importante da edição.
    // 1. Define o nome da imagem existente
    $nomeImagemAntiga = $_POST['imagemAntiga'] ?? null;
    $nomeImagemNova = $nomeImagemAntiga; 

    // 2. Verifica se um novo arquivo foi enviado
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        
        $dirUpload = '../img/'; // Ajuste o diretório conforme a sua estrutura
        
        // CUIDADO! Adicione a lógica de sanitização de nome e extensão de arquivo real aqui
        $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $novoNomeArquivo = uniqid() . "." . $extensao;
        $caminhoCompleto = $dirUpload . $novoNomeArquivo;
        
        // Tenta mover o arquivo
        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $caminhoCompleto)) {
            $nomeImagemNova = 'img/' . $novoNomeArquivo; // Atualiza o nome da imagem a ser salva no BD
            $nomeArquivoAntigoNoDisco = str_replace('img/', '', $nomeImagemAntiga);
            // Opcional: Remover imagem antiga se for diferente
            if ($nomeArquivoAntigoNoDisco && file_exists($dirUpload . $nomeArquivoAntigoNoDisco) && $nomeArquivoAntigoNoDisco != $nomeImagemNova) {
                // unlink($dirUpload . $nomeImagemAntiga); 
            }
        } else {
            $mensagem = "❌ Erro ao mover o novo arquivo de imagem.";
        }
    }
    
    // 3. Chama o Controller para Atualizar
    $atualizado = $controller->atualizar(
        $cartinhaId,
        $_POST['nomeCrianca'] ?? '',
        $_POST['idade'] ?? 0,
        $_POST['sonho'] ?? '',
        $_POST['estatus'] ?? 'Disponivel',
        $nomeImagemNova, // Passa o novo nome da imagem
        $_POST['pontoColetaId'] ?? null,
        $_POST['valorEstimado'] ?? null
    );

    if ($atualizado) {
        $_SESSION['mensagem_sucesso'] = "✅ Cartinha #{$cartinhaId} atualizada com sucesso!";
        header("Location: gerenciarCartinha.php"); // Redireciona após o sucesso
        exit();
    } else {
        $mensagem = "❌ Falha ao atualizar a cartinha. Verifique os dados e tente novamente.";
    }
}

// =======================================================
// LÓGICA DE CARREGAMENTO (PRIMEIRA VEZ QUE A PÁGINA ABRE)
// =======================================================
if ($cartinhaId) {
    // 4. Busca os dados da cartinha no BD
    $dadosCartinha = $controller->buscarPorId($cartinhaId);
    
    if ($dadosCartinha) {
        $cartinha = $dadosCartinha;
    } else {
        // Redireciona se o ID for inválido ou não existir
        $_SESSION['mensagem_erro'] = "⚠️ Cartinha com ID #{$cartinhaId} não encontrada.";
        header("Location: gerenciarCartinha.php");
        exit();
    }
} else {
    // Redireciona se o ID não foi passado na URL
    $_SESSION['mensagem_erro'] = "⚠️ ID da cartinha não especificado.";
    header("Location: gerenciarCartinha.php");
    exit();
}

// ⚠️ Se o POST falhou (ex: erro no upload), o formulário precisa recarregar com os dados
// que vieram do POST, mas, por simplicidade, estamos recarregando os dados do BD. 
// O ideal seria usar $cartinha = $_POST.
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cartinha #<?php echo $cartinha['Id']; ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<?php require_once 'includes/header.php'; ?>
    <main>
        <h1>✏️ Editando Cartinha #<?php echo $cartinha['Id']; ?></h1>

        <?php if ($mensagem): ?>
            <p style="padding: 10px; border: 1px solid #ccc; background: #f9f9f9; color: red;"><?php echo $mensagem; ?></p>
        <?php endif; ?>

        <p><a href="gerenciarCartinha.php">← Voltar para o Gerenciamento</a></p>

        <form action="editarCartinha.php" method="POST" enctype="multipart/form-data">
            
            <input type="hidden" name="id" value="<?php echo $cartinha['Id']; ?>">
            <input type="hidden" name="imagemAntiga" value="<?php echo htmlspecialchars($cartinha['Imagem'] ?? ''); ?>">

            <label for="nomeCrianca">Nome da Criança:</label><br>
            <input type="text" id="nomeCrianca" name="nomeCrianca" value="<?php echo htmlspecialchars($cartinha['NomeCrianca']); ?>" required><br><br>

            <label for="idade">Idade:</label><br>
            <input type="number" id="idade" name="idade" value="<?php echo $cartinha['Idade']; ?>" required><br><br>
            
            <label for="sonho">Sonho (Descrição):</label><br>
            <textarea id="sonho" name="sonho" rows="5" required><?php echo htmlspecialchars($cartinha['Sonho']); ?></textarea><br><br>
            
            <label for="estatus">Status:</label><br>
            <select id="estatus" name="estatus" required>
                <?php 
                $statusOptions = ['Disponivel', 'Adotada', 'Entregue'];
                foreach ($statusOptions as $status):
                    $selected = ($cartinha['Estatus'] == $status) ? 'selected' : '';
                    echo "<option value=\"{$status}\" {$selected}>{$status}</option>";
                endforeach;
                ?>
            </select><br><br>
            
            <label for="valorEstimado">Valor Estimado (R$):</label><br>
            <input type="number" step="0.01" id="valorEstimado" name="valorEstimado" value="<?php echo htmlspecialchars($cartinha['ValorEstimado'] ?? ''); ?>"><br><br>
            
            <label for="pontoColetaId">Ponto de Coleta ID (opcional):</label><br>
            <input type="number" id="pontoColetaId" name="pontoColetaId" value="<?php echo htmlspecialchars($cartinha['PontoColetaId']); ?>"><br><br>
            
            <label for="imagem">Nova Imagem (opcional):</label><br>
            <input type="file" id="imagem" name="imagem" accept="image/*"><br>
            
            <?php if (!empty($cartinha['Imagem'])): ?>
                <p>Imagem Atual:</p>
                <img src="../<?php echo htmlspecialchars($cartinha['Imagem']); ?>" alt="Imagem da Cartinha" style="max-width: 150px; height: auto;"><br><br>
            <?php endif; ?>

            <button type="submit" name="btnAtualizar">Salvar Alterações</button>
            <a href="gerenciarCartinha.php" class="btn btn-primary">Cancelar</a>
        </form>
    </main>           
<?php require_once 'includes/footer.php'; ?>