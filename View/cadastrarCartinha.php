<?php
    // Inicia a sessão
    if (!isset($_SESSION)) {
        session_start();
    }

    // 1. Incluir o Controller
    require_once '../Controller/CartinhasController.php';

    $cartinhasController = new CartinhasController();
    $cartinha = null;
    $modo_edicao = false;
    $titulo_pagina = "Cadastrar Nova Cartinha";

    // 2. Lógica para carregar dados no modo EDIÇÃO
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $id_cartinha = $_GET['id'];
        
        // ⚠️ Nota: Você precisará implementar o método buscarPorId no seu Controller/Model!
        $cartinha_data = $cartinhasController->buscarPorId($id_cartinha); 
        
        if ($cartinha_data) {
            $cartinha = $cartinha_data;
            $modo_edicao = true;
            $titulo_pagina = "Editar Cartinha de " . $cartinha['nomeCrianca'];
        } else {
            // Cartinha não encontrada
            // header('Location: cartinhas.php?erro=nao_encontrada');
        }
    }
    
    // 3. Lógica para lidar com a submissão do formulário (POST)
    $mensagem = "";
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $nome = $_POST['nomeCrianca'];
        $idade = $_POST['idade'];
        $sonho = $_POST['sonho'];
        $estatus = $_POST['estatus'];
        $pontoColetaId = $_POST['pontoColetaId'] ?: null; // Pode ser NULL
        $valorEstimado = $_POST['valorEstimado'] ?: null;
        
        // Simulação de upload de imagem (apenas o nome do arquivo)
        $imagem = $_POST['imagem_atual'] ?? ''; 
        if (!empty($_FILES['imagem']['name'])) {
            // Lógica real de upload (Omitida por simplicidade, apenas seta o nome do arquivo)
            $imagem = 'img/' . basename($_FILES['imagem']['name']); 
        }
        $sucesso = false;

        if ($id && $modo_edicao) {
        // Tenta atualizar
        // ⚠️ ATUALIZE A CHAMADA DO MÉTODO:
        $sucesso = $cartinhasController->atualizar($id, $nome, $idade, $sonho, $estatus, $imagem, $pontoColetaId, $valorEstimado);
        $mensagem = $sucesso ? "Cartinha atualizada com sucesso!" : "Erro ao atualizar cartinha.";
        } else {
            // Tenta inserir
            // ⚠️ ATUALIZE A CHAMADA DO MÉTODO:
            // Note que no cadastro, o status inicial deve ser "Disponivel"
            $sucesso = $cartinhasController->inserir($nome, $idade, $sonho, 'Disponivel', $imagem, $pontoColetaId, $valorEstimado);
            $mensagem = $sucesso ? "Nova cartinha cadastrada com sucesso!" : "Erro ao cadastrar cartinha.";
        }

        if ($sucesso) {
            // Redirecionar após sucesso para evitar reenvio do formulário
            // header('Location: cartinhas.php?sucesso=' . ($modo_edicao ? 'atualizado' : 'cadastrado'));
            // exit();
        }
    }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo_pagina; ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Estilos específicos para o formulário */
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background: #fff;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        .form-container label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        .form-container input[type="text"],
        .form-container input[type="number"],
        .form-container select,
        .form-container textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .form-container textarea {
            resize: vertical;
            height: 100px;
        }
        .form-container button {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            margin-top: 20px;
        }
        .form-container button:hover {
            background-color: #0056b3;
        }
        .mensagem-alerta {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            color: #333;
        }
        .mensagem-sucesso { background-color: #d4edda; border-color: #c3e6cb; color: #155724; }
        .mensagem-erro { background-color: #f8d7da; border-color: #f5c6cb; color: #721c24; }
    </style>
</head>
<?php require_once 'includes/header.php'; ?>

    <main>
        <section class="form-container">
            <h2><?php echo $titulo_pagina; ?></h2>
            
            <?php 
                if (!empty($mensagem)) {
                    $class = $sucesso ? 'mensagem-sucesso' : 'mensagem-erro';
                    echo "<div class='mensagem-alerta $class'>{$mensagem}</div>";
                }
            ?>

            <form method="POST" enctype="multipart/form-data">
                <?php if ($modo_edicao): ?>
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($cartinha['id']); ?>">
                    <input type="hidden" name="imagem_atual" value="<?php echo htmlspecialchars($cartinha['imagem']); ?>">
                <?php endif; ?>

                <label for="nomeCrianca">Nome da Criança:</label>
                <input type="text" id="nomeCrianca" name="nomeCrianca" 
                    value="<?php echo $modo_edicao ? htmlspecialchars($cartinha['nomeCrianca']) : ''; ?>" required>

                <label for="idade">Idade:</label>
                <input type="number" id="idade" name="idade" min="1" max="18"
                    value="<?php echo $modo_edicao ? htmlspecialchars($cartinha['idade']) : ''; ?>" required>

                <label for="sonho">Sonho (Descrição da Cartinha):</label>
                <textarea id="sonho" name="sonho" required><?php echo $modo_edicao ? htmlspecialchars($cartinha['sonho']) : ''; ?></textarea>

                <label for="estatus">Status da Cartinha:</label>
                <select id="estatus" name="estatus" required>
                    <option value="Disponivel" <?php echo ($modo_edicao && $cartinha['estatus'] == 'Disponivel') ? 'selected' : ''; ?>>Disponível</option>
                    <option value="Adotada" <?php echo ($modo_edicao && $cartinha['estatus'] == 'Adotada') ? 'selected' : ''; ?>>Adotada</option>
                    <option value="Entregue" <?php echo ($modo_edicao && $cartinha['estatus'] == 'Entregue') ? 'selected' : ''; ?>>Entregue</option>
                </select>

                <label for="pontoColetaId">Ponto de Coleta (ID):</label>
                <input type="number" id="pontoColetaId" name="pontoColetaId" 
                    value="<?php echo $modo_edicao ? htmlspecialchars($cartinha['pontoColetaId']) : ''; ?>">
                <small>Insira o ID do ponto de coleta, ou deixe em branco se não houver.</small>

                <label for="valorEstimado">Valor Estimado (R$):</label>
                <input type="number" id="valorEstimado" name="valorEstimado" step="0.01"
                    value="<?php echo $modo_edicao ? htmlspecialchars($cartinha['valorEstimado']) : ''; ?>">
                <small>Valor aproximado para o sonho (ex: 85.50).</small>
                
                <label for="imagem">Foto da Criança/Desenho:</label>
                <input type="file" id="imagem" name="imagem" <?php echo !$modo_edicao ? 'required' : ''; ?>>
                
                <?php if ($modo_edicao && !empty($cartinha['imagem'])): ?>
                    <p>Imagem atual: <img src="../img/<?php echo htmlspecialchars($cartinha['imagem']); ?>" width="100"></p>
                    <small>Selecione um novo arquivo para substituir.</small>
                <?php endif; ?>

                <button type="submit">
                    <?php echo $modo_edicao ? 'Salvar Alterações' : 'Cadastrar Cartinha'; ?>
                </button>
            </form>
        </section>
    </main>

<?php require_once 'includes/footer.php'; ?>