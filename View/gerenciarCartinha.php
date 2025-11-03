<?php
if(!isset($_SESSION)) {
    session_start();
}
// Certifique-se de que o caminho 'ConexaoDB.php' está correto. 
// A classe ConexaoBD deve estar dentro deste arquivo.
include '../Model/ConexaoBD.php';

// 1. Crie uma instância da sua classe de conexão
$db = new ConexaoBD();

// 2. Chame o método conectar() para obter o objeto $conn
// Se a conexão falhar, o método 'conectar()' já chama 'die()', mas é bom verificar.
$conn = $db->conectar(); 

// 3. Consulta SQL para buscar TODAS as cartinhas
// (Ajuste o SELECT * FROM cartinhas para as colunas reais da sua tabela)
$sql = "SELECT Id, NomeCrianca, Idade, Sonho, Estatus, Imagem, PontoColetaId, DataCriacao, ValorEstimado, DoadorId FROM cartinhas ORDER BY Id DESC";

// Execute a query usando o objeto $conn
$resultado = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Cartinhas</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<?php require_once 'includes/header.php'; ?>
<?php 
    if (isset($_SESSION['mensagem_sucesso'])) {
    echo '<div style="padding: 10px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; margin-bottom: 15px;">';
    echo $_SESSION['mensagem_sucesso'];
    echo '</div>';
    unset($_SESSION['mensagem_sucesso']); // Limpa a mensagem
}

// Verifica e exibe mensagem de erro
if (isset($_SESSION['mensagem_erro'])) {
    echo '<div style="padding: 10px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; margin-bottom: 15px;">';
    echo $_SESSION['mensagem_erro'];
    echo '</div>';
    unset($_SESSION['mensagem_erro']); // Limpa a mensagem
}
?>
    <main>
        <h1>⚙️ Gerenciamento de Cartinhas</h1>

        <a href="cadastrarCartinha.php" class="btn btn-primary">
            + Cadastrar Nova Cartinha
        </a>
        
        <br><br>

        <?php 
        // Verifica se houve um resultado válido antes de verificar 'num_rows'
        if ($resultado && $resultado->num_rows > 0): 
        ?>
        
        <table class="tabela-pontos"">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome Criança</th>
                    <th>Idade</th>
                    <th>Sonho</th>
                    <th>Estatus</th>
                    <th>Imagem</th>
                    <th>Ponto Coleta</th>
                    <th>Data Criação</th>
                    <th>Valor Estimado</th>
                    <th>Doador ID</th>
                    <th>Ações</th>
                    
                </tr>
            </thead>
            <tbody>
                <?php 
                // 4. Loop para exibir os dados
                while($cartinha = $resultado->fetch_assoc()): 
                ?>
                <tr>
                    <td><?php echo $cartinha['Id']; ?></td>
                    <td><?php echo $cartinha['NomeCrianca']; ?></td>
                    <td><?php echo $cartinha['Idade']; ?></td>
                    <td><?php echo $cartinha['Sonho']; ?></td>
                    <td><?php echo $cartinha['Estatus']; ?></td>
                    <td>
                        <?php 
                        // Assumindo que o caminho no BD é 'uploads/cri4.jpg' e você está em View/
                            $caminho_foto = $cartinha['Imagem'] ?? null; 
                        ?>
                        <?php if ($caminho_foto): ?>
                            <div class="cartinha-foto">
                                <img src="../<?php echo htmlspecialchars($caminho_foto); ?>" alt="Foto da Cartinha" style="max-width: 20%; height: 40%; border-radius: 8px;">
                            </div>
                        <?php endif; ?>
                    </td>
                    <td><?php echo $cartinha['PontoColetaId']; ?></td>
                    <td><?php echo $cartinha['DataCriacao']; ?></td>
                    <td><?php echo $cartinha['ValorEstimado']; ?></td>
                    <td><?php echo $cartinha['DoadorId']; ?></td>
                    <td>
                        <a href="editarCartinha.php?id=<?php echo $cartinha['Id']; ?>" class="btn" style="background-color:darkorange">Editar</a> 
                        
                        <a href="excluirCartinha.php?id=<?php echo $cartinha['Id']; ?>" 
                        onclick="return confirm('Tem certeza que deseja excluir a cartinha #<?php echo $cartinha['Id']; ?>?');" 
                        class="btn" style="background-color: red;">Excluir</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <?php else: ?>
            <p>Nenhuma cartinha encontrada. Que pena! 😟</p>
        <?php endif; ?>

        <?php
        // 5. Fecha a conexão
        if ($conn) {
            $conn->close();
        }
        ?>
    </main>
<?php require_once 'includes/footer.php'; ?>