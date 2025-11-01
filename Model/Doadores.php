<?php 
    class Doadores
    {
        private $id;
        private $telefone;
        private $endereco;
        private $usuarioId;
        
        // =======================================================
        //              1. GETTERS & SETTERS
        // =======================================================

        // ID
        public function setID($id)
        {
            $this->id = $id;
        }
        public function getID()
        {
            return $this->id;
        } 
        
        // Telefone
        public function setTelefone($telefone)
        {
            $this->telefone = $telefone;
        }
        public function getTelefone()
        {
            return $this->telefone;
        }
        
        // Endereço
        public function setEndereco($endereco)
        {
            $this->endereco = $endereco;
        }
        public function getEndereco()
        {
            return $this->endereco;
        }
        
        // Usuário ID (NOVO)
        public function setUsuarioId($usuarioId)
        {
            $this->usuarioId = $usuarioId;
        }
        public function getUsuarioId()
        {
            return $this->usuarioId;
        }

        // =======================================================
        //              2. MÉTODOS CRUD (BD)
        // =======================================================

        /**
         * Insere um novo Doador no banco de dados.
         * Requer 'ConexaoBD.php' e o usuárioId deve estar definido.
         * @return bool Retorna true em caso de sucesso, false caso contrário.
         */
            /**
        * Insere os dados do Doador na tabela 'doadores' usando mysqli Prepared Statements.
        * @return bool
        */
        public function inserirBD()
        {
            require_once 'ConexaoBD.php'; // Certifique-se de que o caminho está correto
            $con = new ConexaoBD();
            $conn = $con->conectar(); // Retorna o objeto de conexão mysqli

            if ($conn->connect_error) return false;
            
            // 1. A query SQL para inserir os dados
            $sql = "INSERT INTO doadores (UsuarioId, Telefone, Endereco) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            
            if ($stmt === false) { $conn->close(); return false; }

            try {
                // 2. Vincula os parâmetros: 'i' (integer) para id_usuario, 's' (string) para telefone e endereco
                // Lembre-se que o Controller chamou setUsuarioId
                $usuarioId = $this->getUsuarioId();
                $telefone = $this->getTelefone();
                $endereco = $this->getEndereco();
                
                $stmt->bind_param('iss', $usuarioId, $telefone, $endereco);
                
                $r = $stmt->execute();
                
                $stmt->close();
                $conn->close();
                return $r;
                
            } catch (Exception $e) {
                // Se der erro (ex: chave estrangeira falhou)
                $conn->close();
                return false;
            }
        }


        /**
         * Lista todos os Doadores do banco de dados.
         * @return mysqli_result|bool Retorna o resultado da query em caso de sucesso.
         */
        public function listarBD()
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            
            $sql = "SELECT * FROM doadores ORDER BY id";
            
            $resultado = $conn->query($sql);
            $conn->close();
            return $resultado;
        }

        /**
         * Atualiza as informações de um Doador no banco de dados.
         * Assume que o ID foi definido na instância da classe.
         * @return bool Retorna true em caso de sucesso, false caso contrário.
         */
        public function atualizarBD()
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            if ($conn->connect_error) { return false; } // Não use die() em um Model

            // 1. A query SQL com placeholders (?)
            $sql = "UPDATE doadores SET
                        Telefone = ?,
                        Endereco = ?,
                        UsuarioId = ?
                    WHERE Id = ?";
            
            $stmt = $conn->prepare($sql);
            if ($stmt === false) { $conn->close(); return false; }

            try {
                // 2. Vincula os parâmetros: 's' (string), 's' (string), 'i' (integer), 'i' (integer)
                $telefone = $this->getTelefone();
                $endereco = $this->getEndereco();
                $usuarioId = $this->getUsuarioId();
                $id = $this->getID();
                
                $stmt->bind_param('ssii', $telefone, $endereco, $usuarioId, $id);
                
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
         * Exclui um Doador específico do banco de dados pelo ID.
         * Assume que o ID foi definido na instância da classe.
         * @return bool Retorna true em caso de sucesso, false caso contrário.
         */
        public function excluirBD()
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            if ($conn->connect_error) { return false; } // Não use die() em um Model
            
            // 1. A query SQL com placeholder (?)
            $sql = "DELETE FROM doadores WHERE Id = ?"; 
            $stmt = $conn->prepare($sql);
            
            if ($stmt === false) { $conn->close(); return false; }

            try {
                // 2. Vincula o parâmetro: 'i' (integer) para o ID
                $id = $this->getID();
                
                $stmt->bind_param('i', $id);
                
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
         * Busca o ID do Doador (tabela 'doadores.Id') usando o ID do Usuário (tabela 'usuarios.Id').
         * Este método é crucial para satisfazer a Chave Estrangeira em 'cartinhas'.
         * @param int $usuarioId O ID do usuário logado (vindo da sessão).
         * @return int|bool Retorna o DoadorId (int) em caso de sucesso, ou false caso contrário.
         */
        public function buscarIdDoadorPorUsuarioIdBD($usuarioId)
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            
            if ($conn->connect_error) { return false; }
            
            // 1. A query SQL para buscar o Id da tabela 'doadores'
            $sql = "SELECT Id FROM doadores WHERE UsuarioId = ?"; 
            
            $stmt = $conn->prepare($sql);
            
            if ($stmt === false) { $conn->close(); return false; }

            try {
                // 2. Vincula o ID do Usuário
                $stmt->bind_param("i", $usuarioId);
                $stmt->execute();
                $resultado = $stmt->get_result();
                
                $doadorId = false;

                if ($resultado->num_rows > 0) {
                    $doador = $resultado->fetch_assoc();
                    $doadorId = (int)$doador['Id']; // Retorna o ID da tabela 'doadores'
                }
                
                $stmt->close();
                $conn->close();
                return $doadorId; 
                
            } catch (Exception $e) {
                $conn->close();
                return false;
            }
        }
    }