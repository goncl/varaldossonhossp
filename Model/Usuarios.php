<?php 
    class Usuarios
    {
        private $id;
        private $nome;
        private $email;
        private $dataCadastro;
        private $senha;
        private $tipo;
        private $notificacao;

        // =======================================================
        //              1. GETTERS & SETTERS 
        // =======================================================
        // ID
        public function setID($id) { $this->id = $id; }
        public function getID() { return $this->id; } 
        // Nome
        public function setNome($nome) { $this->nome = $nome; }
        public function getNome() { return $this->nome; }
        // Email
        public function setEmail($email) { $this->email = $email; }
        public function getEmail() { return $this->email; }
        // Data de Cadastro (Ajuste no comentário, era "Data de nascimento")
        public function setDataCadastro($dataCadastro) { $this->dataCadastro = $dataCadastro; }
        public function getDataCadastro() { return $this->dataCadastro; }
        // Senha
        public function setSenha($senha) { $this->senha = $senha; }
        public function getSenha() { return $this->senha; }
        // Tipo
        public function setTipo($tipo) { $this->tipo = $tipo; }
        public function getTipo() { return $this->tipo; }
        // Notificação
        public function setNotificacao($notificacao) { $this->notificacao = $notificacao; }
        public function getNotificacao() { return $this->notificacao; }

        // =======================================================
        //              2. MÉTODOS CRUD 
        // =======================================================

        /**
         * Insere um novo usuário no banco de dados.
         * @return bool Retorna true em caso de sucesso, false caso contrário.
         */
        public function inserirBD()
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            
            // ⚠️ CORREÇÃO DE SEGURANÇA: Usando real_escape_string
            $safe_nome = $conn->real_escape_string($this->nome);
            $safe_email = $conn->real_escape_string($this->email);
            $safe_senha = $conn->real_escape_string($this->senha); 
            $safe_notificacao = $conn->real_escape_string($this->notificacao);

            $sql = "INSERT INTO usuarios (Nome, Email, Senha, Notificacao) VALUES (
                '".$safe_nome."', 
                '".$safe_email."',
                '".$safe_senha."', 
                '".$safe_notificacao."')";

            if ($conn->query($sql) === TRUE) {
                $novo_id = mysqli_insert_id($conn);
                $this->id = $novo_id; 
                $conn->close();
                return $novo_id; 
            } else {
                $conn->close();
                return 0;
            }
        }

        /**
         * Carrega os dados de um usuário pelo email.
         * @param string $email O email do usuário a ser carregado.
         * @return bool Retorna true se o usuário for encontrado e carregado, false caso contrário.
         */
        /**
        * Carrega os dados de um usuário pelo email (MELHORADO com Prepared Statement).
        */
        public function carregarUsuario($email)
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            
            if ($conn->connect_error) return false;
            
            $sql = "SELECT * FROM usuarios WHERE Email = ?";
            $stmt = $conn->prepare($sql);

            if ($stmt === false) { $conn->close(); return false; }

            try {
                // 's' para string
                $stmt->bind_param('s', $email); 
                $stmt->execute();
                $resultado = $stmt->get_result();

                if ($row = $resultado->fetch_assoc()) {
                    // Preenche o objeto com os dados
                    $this->setId($row['Id']);
                    $this->setNome($row['Nome']);
                    $this->setEmail($row['Email']);
                    $this->setSenha($row['Senha']);
                    $this->setDataCadastro($row['DataCadastro']);
                    $this->setTipo($row['Tipo']);
                    $this->setNotificacao($row['Notificacao']); 

                    $stmt->close();
                    $conn->close();
                    return true; // Encontrado e carregado
                }
                
                $stmt->close();
                $conn->close();
                return false; // Não encontrado

            } catch (Exception $e) {
                $conn->close();
                return false;
            }
        }

        /**
        * Lista todos os usuários do banco de dados (mysqli).
        * @return array<Usuarios> Array de objetos Usuarios ou array vazio.
        */
        public function listarTodos()
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            
            if ($conn->connect_error) return [];
            
            $sql = "SELECT * FROM usuarios ORDER BY Nome ASC";
            $resultado = $conn->query($sql);
            $listaUsuarios = [];

            if ($resultado && $resultado->num_rows > 0) {
                while ($row = $resultado->fetch_assoc()) {
                    $usuario = new Usuarios(); // Cria um novo objeto para cada linha
                    // Preenche o objeto com os dados
                    $usuario->setId($row['Id']);
                    $usuario->setNome($row['Nome']);
                    $usuario->setEmail($row['Email']);
                    $usuario->setSenha($row['Senha']);
                    $usuario->setDataCadastro($row['DataCadastro']);
                    $usuario->setTipo($row['Tipo']);
                    $usuario->setNotificacao($row['Notificacao']);
                    
                    $listaUsuarios[] = $usuario;
                }
            }
            
            $conn->close();
            return $listaUsuarios;
        }
        
        /**
         * Atualiza todos os campos do usuário no banco de dados.
         * @return bool Retorna true em caso de sucesso, false caso contrário.
         */
        public function atualizarBD()
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            
            // ⚠️ CORREÇÃO DE SEGURANÇA: Usando real_escape_string em todos os parâmetros
            $safe_nome = $conn->real_escape_string($this->nome);
            $safe_email = $conn->real_escape_string($this->email);
            $safe_senha = $conn->real_escape_string($this->senha);
            $safe_dataCadastro = $conn->real_escape_string($this->dataCadastro);
            $safe_tipo = $conn->real_escape_string($this->tipo);
            $safe_notificacao = $conn->real_escape_string($this->notificacao);
            $safe_id = $conn->real_escape_string($this->id);

            $sql = "UPDATE usuarios SET 
                Nome = '".$safe_nome."', 
                Email = '".$safe_email."', 
                Senha = '".$safe_senha."', 
                DataCadastro = '".$safe_dataCadastro."', 
                Tipo = '".$safe_tipo."', 
                Notificacao = '".$safe_notificacao."' 
                WHERE Id = '".$safe_id."'" ;

            if ($conn->query($sql) === TRUE) 
            {
                $conn->close();
                return TRUE;
            } else {
                $conn->close();
                return FALSE;
            }
        }
        
        public function excluirBD()
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            
            // ⚠️ Segurança: Escapar o ID
            $safe_id = $conn->real_escape_string($this->id);
            $sql = "DELETE FROM usuarios WHERE Id = '".$safe_id ."';"; 
            
            if ($conn->query($sql) === true) {
                $conn->close();
                return true;
            } else {
                $conn->close();
                return false;
            }
        }

        /**
        * Atualiza o campo 'Tipo' do usuário no banco de dados (mysqli).
        */
        public function atualizarTipo($id, $novoTipo)
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar(); // Retorna o objeto de conexão mysqli

            if ($conn->connect_error) return false;

            $sql = "UPDATE usuarios SET Tipo = ? WHERE Id = ?";
            $stmt = $conn->prepare($sql);
            
            if ($stmt === false) { $conn->close(); return false; }

            try {
                // 's' para string (Tipo), 'i' para integer (Id)
                $stmt->bind_param('si', $novoTipo, $id); 
                $r = $stmt->execute();
                
                $stmt->close();
                $conn->close();
                return $r;
                
            } catch (Exception $e) {
                $conn->close();
                return false;
            }
        }

        /**
         * Carrega todos os dados do usuário do banco de dados pelo ID (mysqli).
         */
        public function carregarPorId($id)
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            
            if ($conn->connect_error) return false;
            
            $sql = "SELECT * FROM usuarios WHERE Id = ?";
            $stmt = $conn->prepare($sql);

            if ($stmt === false) { $conn->close(); return false; }

            try {
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $resultado = $stmt->get_result();

                if ($row = $resultado->fetch_assoc()) {
                    // Preenche o objeto com os dados
                    $this->setId($row['Id']);
                    $this->setNome($row['Nome']);
                    $this->setEmail($row['Email']);
                    $this->setSenha($row['Senha']);
                    $this->setDataCadastro($row['DataCadastro']);
                    $this->setTipo($row['Tipo']); // <-- Essencial! Pega o novo valor 'Doador'
                    $this->setNotificacao($row['Notificacao']); 

                    $stmt->close();
                    $conn->close();
                    return true;
                }
                
                $stmt->close();
                $conn->close();
                return false;

            } catch (Exception $e) {
                $conn->close();
                return false;
            }
        }
    }