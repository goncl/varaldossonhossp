<?php 
    if(!isset($_SESSION))
    {
        session_start();
    }

    require_once '../Model/Usuarios.php';
    
    switch (true) {
        
        // =====================================================================
        // --- 5. Ação: Logout (URL: ?action=logout) ---
        // =====================================================================
        case isset($_GET["action"]) && $_GET["action"] == "logout":
            
            // Inclui o Controller (precisamos dele para chamar o método logout)
            require_once "../Controller/UsuarioController.php";
            $uController = new UsuarioController();
            
            // Chama o método que limpa a sessão (definido no seu UsuarioController)
            $uController->logout(); 
            
            // Redireciona para a página principal (ou para a página de login)
            header("Location: ../index.php"); 
            exit();
            break;
        
        // --- 1. Ação: Cadastrar Novo Usuário (Botão: btnCadastrar) ---
        case isset($_POST["btnCadastrar"]):
            require_once "../Controller/UsuarioController.php";
            $uController = new UsuarioController();
            // Garante que o checkbox tenha valor 1 ou 0
            $notificacao_valor = isset($_POST["checkNotificacao"]) ? '1' : '0';

            if ($uController->inserir(
                $_POST["txtNome"],
                $_POST["txtEmail"],
                $_POST["txtSenha"],
                $notificacao_valor
            ))
            {
                // Cadastro bem-sucedido
                include_once "../View/cadastroRealizado.php";
            } else {
                // ⚠️ FALHA NO CADASTRO: Agora define o erro e redireciona
                $_SESSION['erro_cadastro'] = "Não foi possível realizar o cadastro. O e-mail pode já estar em uso.";
                header("Location: ../View/cadastro.php");
                exit();
            }
            break;

        // --- 2. Ação: Login (Botão: btnLogar) ---
        case isset($_POST["btnLogar"]): 
            require_once "../Controller/UsuarioController.php";
            $uController = new UsuarioController();
            
            $email = $_POST["txtEmail"] ?? '';
            $senha = $_POST["txtSenha"] ?? '';
            
            if ($uController->login($email, $senha)) {
        
                // 1. DESSERIALIZA O OBJETO DE USUÁRIOS DA SESSÃO
                // Precisamos do objeto para checar o Tipo
                require_once '../Model/Usuarios.php';
                $usuario_logado = unserialize($_SESSION['Usuarios']);
                
                // 🛑 2. VERIFICAÇÃO DO TIPO DE USUÁRIO
                if ($usuario_logado->getTipo() == 'Usuario') {
                    
                    // Se for 'Usuario' (genérico), redireciona para completar o cadastro
                    header("Location: ../View/cadastroDoador.php?mode=doador_upgrade"); 
                    exit();
                }
                
                // 3. LÓGICA DE REDIRECIONAMENTO PÓS-LOGIN (APENAS PARA NÃO-'Usuario')
                if (isset($_SESSION['redirect_to'])) {
                    $destino = $_SESSION['redirect_to'];
                    unset($_SESSION['redirect_to']); 
                    
                    // Redireciona para o destino salvo (Cartinha, por exemplo)
                    header("Location: ../View/" . $destino); 
                    exit();
                } 
                
                // 4. PADRÃO: Redireciona para a index
                header("Location: ../index.php"); 
                exit();
                
            } else {
                // --- LÓGICA DE FALHA DO LOGIN (Mantenha este bloco) ---
                $_SESSION['erro_login'] = "Email ou senha incorretos.";
                $base_url = "http://" . $_SERVER['HTTP_HOST'] . "/varaldossonhossp/"; 
                header("Location: " . $base_url . "View/login.php"); 
                exit();
            }
            break;

            // =====================================================================
        // --- 3. Ação: Finalizar Cadastro Doador (Botão: btnFinalizarDoador) ---
        // =====================================================================
        case isset($_POST["btnFinalizarDoador"]):
            require_once "../Controller/UsuarioController.php";
            $uController = new UsuarioController();

            // 1. Verificação de Sessão: O usuário PRECISA estar logado para finalizar
            if (!isset($_SESSION['Usuarios'])) {
                // Erro: Usuário não está logado ou a sessão expirou
                $_SESSION['erro_doador'] = "Sessão inválida. Faça login para continuar.";
                header("Location: ../View/login.php");
                exit();
            }

            // 2. Deserializa o objeto Usuários para obter o ID
            require_once "../Model/Usuarios.php";
            $usuarioLogado = unserialize($_SESSION['Usuarios']);
            $usuarioId = $usuarioLogado->getId(); // Chama o método getId() do seu Model
            
            // 3. Coletar dados do POST
            $telefone = $_POST["telefone"] ?? '';
            $endereco = $_POST["endereco"] ?? '';
            
            // 4. Chamar o método do Controller que fará a inserção e atualização
            if ($uController->finalizarCadastroDoador(
                $usuarioId,
                $telefone,
                $endereco
            )) {
                // Sucesso: Tenta redirecionar para o destino salvo (a adoção)
                if (isset($_SESSION['redirect_to'])) {
                    $destino = $_SESSION['redirect_to'];
                    unset($_SESSION['redirect_to']);
                    // Note que agora o destino é a própria ação no Navegacao.php
                    header("Location: ../Controller/" . $destino); 
                    exit();
                } 
                    // Padrão (se não havia destino salvo): Redireciona para a View de cartinhas
                header("Location: ../View/cartinhas.php"); 
                exit();
                } else {
                // Falha: Pode ser erro de BD (conexão ou foreign key).
                $_SESSION['erro_doador'] = "Não foi possível finalizar o cadastro de Doador. Verifique seus dados.";
                header("Location: ../View/cadastroDoador.php"); // Volta para o formulário
                exit();
            }
            break;

        // --- 3. Ação: Botão da Tela de Sucesso (Botão: btnCadRealizado) ---
        case isset($_POST["btnCadRealizado"]):
            // Redireciona para a página principal (index.php)
            header("Location: ../index.php"); 
            exit(); 
            break;

        // --- 4. Ação Padrão / Retorno (Default) ---
        default:
            // Caso: Nenhuma ação conhecida foi solicitada OU a requisição POST está vazia.
            // Para evitar o caso 'null', verificamos se o POST está vazio.
            if (empty($_POST)) {
                 // Redireciona para a View de Cadastro, ou onde você quer que o usuário comece.
                 // Incluir aqui pode ser perigoso se o Navegacao.php for acessado diretamente sem POST.
                header("Location: ../View/cadastro.php"); 
                exit();
            } else {
                 // Algum outro POST desconhecido ocorreu. Volta para o login
                include_once "../View/login.php";
            }
            break;

        case isset($_GET["action"]) && $_GET["action"] == "adotarCartinha": // Garante que a sintaxe seja a mesma dos outros cases de GET
            
            // 1. DESSERIALIZAÇÃO E VERIFICAÇÃO DE SESSÃO... 
            $usuarioLogado = null;
            if (isset($_SESSION['Usuarios'])) {
                require_once '../Model/Usuarios.php'; 
                $usuarioLogado = unserialize($_SESSION['Usuarios']);
            }

            // 🛑 VERIFICAÇÃO PRINCIPAL 🛑
            if ($usuarioLogado instanceof Usuarios && $usuarioLogado->getTipo() === 'Doador') {
                
                // 1. INCLUIR TODOS OS CONTROLLERS NECESSÁRIOS
                require_once 'DoadoresController.php'; 
                require_once 'CarrinhoController.php'; 

                $cartinhaId = $_GET['id'] ?? null;
                $usuarioIdDaSessao = $usuarioLogado->getId(); // ID da tabela 'usuarios'
                
                // 2. INSTANCIAR E BUSCAR O ID DO DOADOR (ID da tabela 'doadores')
                $doadorController = new DoadoresController();
                $doadorIdReal = $doadorController->buscarIdDoadorPorUsuarioId($usuarioIdDaSessao); 
                
                // 🛑 LÓGICA DE FALHA 🛑
                if (!$doadorIdReal) {
                    // Se o usuário está logado como Doador, mas não tem registro na tabela 'doadores'
                    $erro_detalhe = urlencode("Doador ID não encontrado. Cadastro de doador incompleto.");
                    header("Location: ../View/cartinhas.php?msg=erroAdocao&detalhe=" . $erro_detalhe);
                    exit;
                }

                // 3. EXECUTA A ADOÇÃO (Com a lógica do CarrinhoController)
                if ($cartinhaId && $doadorIdReal) {
                    
                    try {
                        $carrinhoController = new CarrinhoController(); // Instância do Carrinho Controller
                        $r = $carrinhoController->inserir($doadorIdReal, $cartinhaId);

                        if ($r) {
                            // Sucesso na adoção! Redireciona para a página de minhas adoções
                            header("Location: ../View/carrinho.php?msg=cartinhaAdotada");
                            exit();
                        } else {
                            // Falha na adoção (ex: cartinha já estava adotada - caso o Model/BD não gere exceção)
                            header("Location: ../View/cartinhas.php?msg=falhaAdocao");
                            exit();
                        }
                    } catch (Exception $e) {
                        // Verifica a mensagem de exceção para dar um erro mais amigável
                        if (strpos($e->getMessage(), 'já foi adotada') !== false) {
                            header("Location: ../View/cartinhas.php?msg=jaAdotada"); 
                            exit();
                        } 
                        
                        // Se for qualquer outro erro de transação
                        //$erro_detalhe = urlencode("Erro de Transação: " . $e->getMessage());
                        header("Location: ../View/cartinhas.php?msg=falhaAdocao");
                        exit();
                    }
                } else {
                    // Cartinha ID está inválido ou faltando na URL
                    $erro_detalhe = urlencode("ID da cartinha inválido ou faltando.");
                    header("Location: ../View/cartinhas.php?msg=erroAdocao&detalhe=" . $erro_detalhe);
                    exit();
                } 
                
            } else {
                $destino_original = "Navegacao.php?action=adotarCartinha&id=" . ($_GET['id'] ?? '');
                if ($usuarioLogado instanceof Usuarios) {
                    $_SESSION['redirect_to'] = $destino_original; // Guarda a URL de adoção
                    header('Location: ../View/cadastroDoador.php?msg=completeCadastro');
                    exit();
                }
                // Redireciona para o login se não for doador ou não estiver logado
                // Salva o destino para voltar depois do login 
                $_SESSION['redirect_to'] = $destino_original; // Guarda a URL de adoção
                header('Location: ../View/login.php?msg=acessoNegado');
                exit();
            }
            break;

        case isset($_POST["btnCadastrarPonto"]):
        
            // 1. Incluir o Controller necessário
            require_once "../Controller/PontosColetaController.php";
            $pcController = new PontosColetaController();

            // 2. Coletar e Sanear dados do POST
            $nome = $_POST["txtNome"] ?? '';
            $endereco = $_POST["txtEndereco"] ?? '';
            $telefone = $_POST["txtTelefone"] ?? '';
            $horario = $_POST["txtHorario"] ?? '';
            
            // 3. Validação Básica
            if (empty($nome) || empty($endereco) || empty($horario)) {
                $_SESSION['erro_cadastro_ponto'] = "Por favor, preencha todos os campos obrigatórios (Nome, Endereço e Horário).";
                header("Location: ../View/cadastrarPonto.php");
                exit();
            }

            // 4. Executar a inserção no Controller
            if ($pcController->inserir(
                $nome,
                $endereco,
                $telefone,
                $horario
            ))
            {
                // 5. Sucesso: Redireciona para a lista de gerenciamento com mensagem de sucesso
                $_SESSION['sucesso_cadastro_ponto'] = "Ponto de Coleta **" . htmlspecialchars($nome) . "** cadastrado com sucesso!";
                header("Location: ../View/gerenciarPonto.php");
                exit();
            } else {
                // 6. Falha: Redireciona de volta para o formulário com mensagem de erro
                $_SESSION['erro_cadastro_ponto'] = "Falha ao cadastrar o Ponto. O nome pode já estar em uso ou houve um erro de conexão com o banco de dados.";
                header("Location: ../View/cadastrarPonto.php");
                exit();
            }
            break;
        
        case isset($_GET["action"]) && $_GET["action"] == "excluirPonto":
            
            // 1. Inclui o Controller necessário
            require_once "PontosColetaController.php";
            $pcController = new PontosColetaController();

            if (isset($_GET['Id']) && is_numeric($_GET['Id'])) {
                $id = (int) $_GET['Id'];
                
                // 2. Chama o método do Controller para excluir
                $resultado = $pcController->excluir($id);

                if ($resultado) {
                    $_SESSION['sucesso_cadastro_ponto'] = "Ponto de Coleta excluído com sucesso!";
                } else {
                    $_SESSION['erro_gerenciar_ponto'] = "Não foi possível excluir o Ponto de Coleta. O ID pode ser inválido ou o ponto pode estar em uso.";
                }
            } else {
                $_SESSION['erro_gerenciar_ponto'] = "ID inválido ou faltando para exclusão.";
            }

            // 3. Redireciona de volta para a tela de gerenciamento
            header('Location: ../View/gerenciarPonto.php');
            exit();
            break;

         // =====================================================================
        // --- 8. Ação: ATUALIZAR Ponto de Coleta (Via POST de editarPonto.php) ---
        // =====================================================================
        case isset($_POST["btnAtualizarPonto"]):
            
            // 1. Inclui os Models e Controllers necessários
            require_once "../Model/PontosColeta.php";
            require_once "PontosColetaController.php";
            
            // 2. Cria o objeto Model e preenche com os dados do POST
            $ponto = new PontosColeta();
            
            // 🛑 IMPORTANTE: O campo 'txtIdPonto' é o campo escondido que garante o UPDATE no registro correto!
            $ponto->setID($_POST['txtIdPonto'] ?? null);
            $ponto->setNome($_POST['txtNome'] ?? '');
            $ponto->setEndereco($_POST['txtEndereco'] ?? '');
            $ponto->setTelefone($_POST['txtTelefone'] ?? '');
            $ponto->setHorario($_POST['txtHorario'] ?? '');
            
            $pcController = new PontosColetaController();
            
            // 3. Chama o método de atualização do Controller/Model
            $resultado = $ponto->atualizarBD();
            
            // 4. Trata o resultado e redireciona
            if ($resultado) {
                $_SESSION['sucesso_gerenciar_ponto'] = "Ponto de Coleta atualizado com sucesso!";
            } else {
                $_SESSION['erro_gerenciar_ponto'] = "Erro ao atualizar o Ponto de Coleta. Tente novamente.";
            }

            // Redireciona de volta para a tela de gerenciamento
            header('Location: ../View/gerenciarPonto.php');
            exit();
            break;
            
        // =====================================================================
        // --- NOVO: Ação: Finalizar ou Cancelar Doação (URL: ?acao=finalizar/cancelar&cartinhaId=X) ---
        // =====================================================================
        case isset($_GET["acao"]) && isset($_GET["cartinhaId"]):
            
            $acao = $_GET["acao"];
            $cartinhaId = $_GET["cartinhaId"];
            require_once 'CarrinhoController.php'; 
            $carrinhoController = new CarrinhoController();

            // 2. Processar a ação
            if ($acao === 'finalizar') {
                $sucesso = $carrinhoController->finalizarAdocao($cartinhaId);
                $msg = $sucesso ? 'entregaSucesso' : 'erroFinalizar';

            } elseif ($acao === 'cancelar') {
                $sucesso = $carrinhoController->cancelarAdocao($cartinhaId);
                $msg = $sucesso ? 'cancelamentoSucesso' : 'erroCancelar';

            } else {
                $msg = 'acaoInvalida';
            }

            // 3. Redirecionar de volta para a View Minhas Adoções
            header("Location: ../View/carrinho.php?msg=" . $msg);
            exit();
            break;
            
        // =====================================================================
        // --- NOVO: Ação: Excluir Usuário (URL: ?action=excluirUsuario&Id=X) ---
        // =====================================================================
        case isset($_GET["action"]) && $_GET["action"] == "excluirUsuario":
            
            // 1. Verificação de Permissão (CRÍTICO!)
            // Garante que só o Admin possa executar a exclusão
            if (!isset($_SESSION['Usuarios']) || unserialize($_SESSION['Usuarios'])->getTipo() !== 'Admin') {
                $_SESSION['erro_gerenciar_usuario'] = "❌ Você não tem permissão para excluir usuários.";
                header('Location: ../View/gerenciarUsuarios.php'); // Redireciona de volta para a lista
                exit();
            }
            
            require_once "UsuarioController.php";
            $uController = new UsuarioController();

            if (isset($_GET['Id']) && is_numeric($_GET['Id'])) {
                $id = (int) $_GET['Id'];
                
                // 2. Chama o método do Controller para excluir
                if ($uController->excluir($id)) {
                    $_SESSION['sucesso_cadastro_usuario'] = "✅ Usuário excluído com sucesso!";
                } else {
                    $_SESSION['erro_gerenciar_usuario'] = "❌ Não foi possível excluir o usuário. Ele pode estar ligado a outras tabelas (ex: Doações).";
                }
            } else {
                $_SESSION['erro_gerenciar_usuario'] = "❌ ID de usuário inválido ou faltando para exclusão.";
            }

            // 3. Redireciona de volta para a tela de gerenciamento de usuários
            header('Location: ../View/gerenciarUsuarios.php');
            exit();
            break;
            
        // =====================================================================
        // --- NOVO: Ação: ATUALIZAR Usuário (Botão: btnAtualizarUsuario) ---
        // =====================================================================
        case isset($_POST["btnAtualizarUsuario"]):
            require_once "../Model/Usuarios.php";
            // 1. Verificação de Permissão (Idealmente)
            // Se esta atualização for apenas para Admin, mantenha o check.
            // Se for para qualquer usuário editar o próprio perfil, adapte a lógica.
            if (!isset($_SESSION['Usuarios']) || unserialize($_SESSION['Usuarios'])->getTipo() !== 'Admin') {
                // Redireciona para o login ou para a página de gerenciamento com erro
                header('Location: ../View/login.php?msg=acessoNegado');
                exit();
            }
            
            require_once "../Controller/UsuarioController.php";
            $uController = new UsuarioController();

            // 2. Coletar e Sanear dados do POST
            $id = (int)($_POST["txtId"] ?? 0); // O ID é fundamental!
            $nome = $_POST["txtNome"] ?? '';
            $email = $_POST["txtEmail"] ?? '';
            $senha = $_POST["txtSenha"] ?? ''; // Deixamos o Controller lidar com o hash, se não for vazio
            $dataCadastro = $_POST["txtDataCadastro"] ?? ''; // Campo oculto na View
            $tipo = $_POST["txtTipo"] ?? 'Usuario'; // Garante que tem um valor padrão
            $notificacao = isset($_POST["checkNotificacao"]) ? '1' : '0'; // 'on' ou 'off'

            // 3. Executar a atualização (o Controller já cuida da lógica da senha)
            if ($id > 0 && $uController->atualizar(
                $id,
                $nome,
                $email,
                $senha,
                $dataCadastro,
                $tipo,
                $notificacao
            )) {
                // Sucesso
                $_SESSION['sucesso_cadastro_usuario'] = "✅ Usuário **" . htmlspecialchars($nome) . "** atualizado com sucesso!";
            } else {
                // Falha (ID inválido, erro de conexão, etc.)
                $_SESSION['erro_gerenciar_usuario'] = "❌ Erro ao tentar atualizar o usuário. Verifique se o ID existe ou se o email já está em uso.";
            }

            // 4. Redireciona de volta para a tela de gerenciamento
            header("Location: ../View/gerenciarUsuario.php");
            exit();
            break;
            
        // ... (Trecho que você adicionou) ...

    }
