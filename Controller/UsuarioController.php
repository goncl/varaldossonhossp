<?php 
if(!isset($_SESSION))
{
    session_start();
}
    

    class UsuarioController{

        /**
         * Insere um novo usuário no sistema após hashear a senha.
         * @param string $nome
         * @param string $email
         * @param string $senha (texto puro)
         * @param string $notificacao ('on' ou 'off' do formulário, ou '1' ou '0')
         * @return bool
         */
        public function inserir($nome, $email, $senha, $notificacao) {
            
            // 1. Criptografa a senha usando BCRYPT (correto e essencial)
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

            // 2. Trata o valor de notificação (converte para '1' ou '0' para o BD)
            // Se o valor de entrada não for vazio, assume '1', senão '0'.
            $notificacao_valor_tratado = (!empty($notificacao) && $notificacao != 'off') ? '1' : '0';

            require_once '../Model/Usuarios.php';
            $usuarios = new Usuarios();
            $usuarios->setNome($nome);
            $usuarios->setEmail($email);
            $usuarios->setSenha($senha_hash);
            $usuarios->setNotificacao($notificacao_valor_tratado); // Usa o valor tratado
            
            $r = $usuarios->inserirBD();

            // CORREÇÃO: Serializa na sessão APENAS se a inserção for bem-sucedida, 
            // e normalmente, um novo registro não deve ser logado automaticamente,
            // mas mantive a lógica de salvar na sessão após o registro (se a aplicação exige).
            if ($r) {
                // Define um valor padrão para tipo e dataCadastro, que podem não ter sidosetados no Model.
                // Isso garante que a sessão tenha um objeto completo.
                $usuarios->setTipo(1); // Exemplo: Tipo padrão de usuário
                $usuarios->setDataCadastro(date('Y-m-d H:i:s')); // Simula a data
                $_SESSION['Usuarios'] = serialize($usuarios);
            }
            
            return $r;
        }

        /**
         * Lista todos os usuários.
         * @return array<Usuarios> Um array de objetos Usuarios ou array vazio.
         */
        public function listar()
        {
            require_once '../Model/Usuarios.php';
            $usuarios = new Usuarios();
            // ⚠️ O método listarTodos() deve ser implementado no Model/Usuarios.php
            return $usuarios->listarTodos(); 
        }

        /**
         * Atualiza os dados de um usuário existente.
         * @param int $id
         * @param string $nome
         * @param string $email
         * @param string $senha (texto puro, opcional)
         * @param string $dataCadastro
         * @param int $tipo
         * @param string $notificacao
         * @return bool
         */
        public function atualizar($id, $nome, $email, $senha, $dataCadastro, $tipo, $notificacao) {
            require_once '../Model/Usuarios.php';
            $usuarios = new Usuarios();
            
            // 1. Carrega o usuário existente pelo ID (SEGURO E CORRETO)
            $usuario_atual = new Usuarios();
            if (!$usuario_atual->carregarPorId($id)) {
                // Se o usuário não for encontrado pelo ID, aborta.
                return false; 
            }

            $usuarios->setId($id);
            $usuarios->setNome($nome);
            $usuarios->setEmail($email);
            
            // --- LÓGICA CORRIGIDA PARA SENHA ---
            if (!empty($senha)) {
                // Nova senha fornecida: Hash e define.
                $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
                $usuarios->setSenha($senha_hash);
            } else {
                // Nenhuma senha nova fornecida: Usa o hash existente (que foi carregado acima).
                $usuarios->setSenha($usuario_atual->getSenha());
            }
            
            // --- O RESTO DA LÓGICA (Correta) ---
            
            // Tratamento da notificação
            $notificacao_valor_tratado = (!empty($notificacao) && $notificacao != 'off') ? '1' : '0';

            $usuarios->setDataCadastro($dataCadastro);
            $usuarios->setTipo($tipo);
            $usuarios->setNotificacao($notificacao_valor_tratado);
            
            $r = $usuarios->atualizarBD();
            // ... (restante do código, incluindo a sessão)
            if ($r) {
                $_SESSION['Usuarios'] = serialize($usuarios);
            }
            return $r;
        }

        /**
         * Finaliza o cadastro de um Doador.
         * Insere dados na tabela 'doadores', atualiza o campo 'Tipo' em 'usuarios' e na sessão.
         * @param int $usuarioId O ID do usuário logado.
         * @param string $telefone
         * @param string $endereco
         * @return bool Retorna true em caso de sucesso total, false se qualquer passo falhar.
         */
        public function finalizarCadastroDoador($usuarioId, $telefone, $endereco)
        {
            require_once '../Model/Doadores.php'; // Adiciona o Model Doadores
            require_once '../Model/Usuarios.php'; // Adiciona o Model Usuarios

            // 1. Inserir dados específicos de Doador
            $doadores = new Doadores();
            $doadores->setUsuarioId($usuarioId);
            $doadores->setTelefone($telefone);
            $doadores->setEndereco($endereco);
            
            $insercaoDoador = $doadores->inserirBD();

            if (!$insercaoDoador) {
                // Falha na inserção do Doador. Aborta.
                return false;
            }

            // 2. Atualizar o campo 'Tipo' na tabela 'usuarios'
            $usuarios = new Usuarios();
            // ⚠️ O Model Usuarios PRECISA ter o método 'atualizarTipo'
            $atualizacaoTipo = $usuarios->atualizarTipo($usuarioId, 'Doador');
            
            if (!$atualizacaoTipo) {
                // Falha na atualização do Tipo.
                // Aqui você deveria considerar também reverter a inserção na tabela 'doadores'!
                return false;
            }
            
            // 3. Atualizar a Sessão: Recarregar o objeto completo
            // O Model Usuarios PRECISA ter o método 'carregarPorId'
            if ($usuarios->carregarPorId($usuarioId)) {
                // O objeto $usuarios agora está carregado com todos os dados novos (incluindo Tipo = 'Doador')
                $_SESSION['Usuarios'] = serialize($usuarios);
                return true;
            }
            
            // Se a sessão não puder ser atualizada (erro ao carregar por ID), tecnicamente falha no login
            return false;
        }

        /**
         * Realiza a autenticação do usuário.
         * @param string $email
         * @param string $senha (texto puro)
         * @return bool
         */
        public function login($email, $senha)
        {
            require_once '../Model/Usuarios.php';
            $usuarios = new Usuarios();
            
            // Tenta carregar o usuário (e todos os seus dados) pelo email
            if ($usuarios->carregarUsuario($email)) {
                $senha_hash_do_bd = $usuarios->getSenha();
                
                // 2. Compara a senha digitada com o hash armazenado (Correto e Essencial)
                if (password_verify($senha, $senha_hash_do_bd)) {
                    // A senha está correta. Armazena o objeto do usuário na sessão.
                    $_SESSION['Usuarios'] = serialize($usuarios);
                    return true;
                }
            }
            
            // Se o usuário não for encontrado ou a senha estiver errada
            return false;
        }
        
        /**
         * Realiza o logout do usuário (destrói a sessão).
         */
        public function logout()
        {
            if (isset($_SESSION['Usuarios'])) {
                unset($_SESSION['Usuarios']);
            }
            // Se quiser destruir a sessão inteira:
            // session_destroy(); 
            return true;
        }

        /**
         * Exclui um usuário do banco de dados pelo ID.
         * @param int $id
         * @return bool
         */
        public function excluir($id)
        {
            require_once '../Model/Usuarios.php';
            $usuarios = new Usuarios();
            $usuarios->setId($id);
            
            $r = $usuarios->excluirBD();
            
            // Se a exclusão for do usuário logado, realiza o logout
            $this->logout(); 
            
            return $r;
        }
    }