<?php 
if (!defined('BASE_URL')) {
    // A constante terá o valor: /varaldossonhossp/
    define('BASE_URL', '/varaldossonhossp/'); 
}
?>
<body>
    <header>
        <div class="container-header">
            <nav class="nav-menu">
                <ul class="menu-esquerda">
                    <li><a href="<?php echo BASE_URL; ?>index.php">Início</a></li> 
                    
                    <li><a href="<?php echo BASE_URL; ?>View/cartinhas.php">Varal Virtual</a></li> 
                    <li><a href="<?php echo BASE_URL; ?>View/carrinho.php">Carrinho</a></li>
                    <li><a href="<?php echo BASE_URL; ?>View/pontosColeta.php">Pontos de Coleta</a></li>
                </ul>              
                <ul class="menu-direita">
                    <li class="dropdown-item"> 
                        <a href="#" class="dropbtn" style="margin-right: 20px;">Administrar</a>
                        <div class="dropdown-content">
                            <a href="<?php echo BASE_URL; ?>View/gerenciarCartinha.php">Gerenciar Cartinhas</a>
                            <a href="<?php echo BASE_URL; ?>View/gerenciarPonto.php">Gerenciar Pontos de Coleta</a>
                            <a href="<?php echo BASE_URL; ?>View/gerenciarUsuario.php">Gerenciar Usuários</a>
                        </div>
                    </li>
                    <?php if (isset($_SESSION['Usuarios'])): ?>
                        <li>
                            <a href="<?php echo BASE_URL; ?>Controller/Navegacao.php?action=logout">Sair</a> 
                        </li>
                    <?php else: ?>
                        <li>
                            <a href="<?php echo BASE_URL; ?>View/login.php" style="margin-right: 10px;">Login</a>
                            <a href="<?php echo BASE_URL; ?>View/cadastro.php">Cadastrar</a> 
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>