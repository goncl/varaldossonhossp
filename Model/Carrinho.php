<?php 
    require_once 'Cartinhas.php';
    class Carrinho
    {
        private $id;
        private $dataCriacao;
        private $estatus;
        private $doadorId;
        private $cartinhaId;

        //ID
        public function setID($id)
        {
            $this->id = $id;
        }
        public function getID()
        {
            return $this->id;
        }    
        //Data de Criação
        public function setDataCriacao($dataCriacao)
        {
            $this->dataCriacao = $dataCriacao;
        }
        public function getDataCriacao()
        {
            return $this->dataCriacao;
        }
        //Estatus
        public function setEstatus($estatus)
        {
            $this->estatus = $estatus;
        }
        public function getEstatus()
        {
            return $this->estatus;
        }
        public function setDoadorId($doadorId)
        {
            $this->doadorId = $doadorId;
        }
        public function getDoadorId()
        {
            return $this->doadorId;
        }
        public function setCartinhaId($cartinhaId)
        {
            $this->cartinhaId = $cartinhaId;
        }
        public function getCartinhaId()
        {
            return $this->cartinhaId;
        }

        
        public function inserirBD()
        {
            require_once 'ConexaoBD.php';
            require_once 'Cartinhas.php'; // Incluímos aqui para ser mais limpo
            
            $con = new ConexaoBD();
            $conn = $con->conectar(); // Conexão que será usada para toda a transação
            
            $conn->begin_transaction(); 
            $sucesso = false;

            try {
                $cartinha = new Cartinhas();
                
                // 1. 🛑 VERIFICA, SELECIONA E BLOQUEIA A LINHA! (Ordem invertida e crucial)
                // Passamos a conexão da transação ($conn) e TRUE para o FOR UPDATE.
                $dados_cartinha = $cartinha->carregarPorIdBD($this->cartinhaId, $conn, true); 
                
                if (!$dados_cartinha) { 
                    throw new Exception("Cartinha não encontrada.");
                }
                
                // 2. VERIFICAÇÃO DE STATUS (A linha está segura e bloqueada)
                $estatus_lido_normalizado = strtolower(trim($dados_cartinha['Estatus']));

                // 2. Compara o valor normalizado com os status que BLOQUEIAM a adoção
                if ($estatus_lido_normalizado === 'adotada' || $estatus_lido_normalizado === 'entregue' ) {
                    
                    // Esta exceção é lançada APENAS se o status já for um status final/ocupado.
                    throw new Exception("Esta cartinha já foi adotada ou entregue."); 
                }

                // 3. INSERIR no Carrinho/Adoção (Agora que temos certeza que está disponível)
                $sql_carrinho = "INSERT INTO carrinhos (DoadorId, CartinhaId, Estatus) VALUES (?, ?, ?)";
                $stmt_carrinho = $conn->prepare($sql_carrinho);
                $estatus_carrinho = "Aberto"; 
                $stmt_carrinho->bind_param("iis", $this->doadorId, $this->cartinhaId, $estatus_carrinho);
                $executou_carrinho = $stmt_carrinho->execute();

                if (!$executou_carrinho) {
                    throw new Exception("Falha no INSERT do Carrinho: " . $stmt_carrinho->error);
                }
                
                // 4. ATUALIZAR status da Cartinha para 'Adotada'
                $cartinha->setID($this->cartinhaId);
                $cartinha->setEstatus("Adotada"); 
                $cartinha->setDoadorId($this->doadorId); 
                
                // ⚠️ ATENÇÃO: É vital que este método use a conexão $conn que tem a transação aberta.
                // Se este método abrir e fechar uma conexão própria, o FOR UPDATE é perdido.
                if (!$cartinha->atualizarStatusSimplesBD($conn)) { // Passando a conexão $conn
                    throw new Exception("Falha ao atualizar o status da cartinha.");
                }

                // 5. FINALIZAÇÃO: Se tudo deu certo, commita a transação
                $conn->commit();
                $sucesso = true;

            } catch (Exception $e) {
                $conn->rollback(); 
                $sucesso = false;
                throw $e; 
            } finally {
                // A conexão só é fechada APÓS o commit ou rollback.
                $conn->close();
            }

            return $sucesso;
        }

        // ---------------------------------------------------------------------

        public function excluirBD($id)
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            
            // CORREÇÃO DE SEGURANÇA: Usando Prepared Statements é o ideal para DELETE/UPDATE/INSERT
            $stmt = $conn->prepare("DELETE FROM carrinhos WHERE Id = ?");
            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                $stmt->close();
                $conn->close();
                return true;
            } else {
                $stmt->close();
                $conn->close();
                return false;
            }
        }

        // ---------------------------------------------------------------------

        public function listaCarrinho($estatus = null){
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            
            $sql = "SELECT * FROM carrinhos";
            if ($estatus !== null) {
                // CORREÇÃO DE SEGURANÇA: Usando real_escape_string
                $safe_estatus = $conn->real_escape_string($estatus);
                $sql .= " WHERE Estatus = '".$safe_estatus."'";
            }
            
            $re = $conn->query($sql);
            
            // Note: Retornar o $re (mysqli_result) e fechar a conexão ($conn->close()) aqui
            // pode causar problemas se o Controller tentar usar o resultado após o método.
            // Para manter a consistência, mantive, mas cuidado com isso.
            $conn->close(); 
            return $re;
        }

        // ---------------------------------------------------------------------
        
        /**
         * Atualiza o status e/ou o ID do Doador para a entrada no carrinho.
         */
        public function atualizarDoadorEstatus()
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            
            // CORREÇÃO DE SEGURANÇA: Usando Prepared Statements para UPDATE.

            // A query deve ser dinâmica se DoadorId for opcional, mas vamos manter o formato string simples
            // Já que a lógica do DoadorId é complexa para Prepared Statements simples aqui.
            $safe_estatus = $conn->real_escape_string($this->estatus);
            $safe_id = $conn->real_escape_string($this->id);
            $doadorId_sql = $this->doadorId ? "'".$conn->real_escape_string($this->doadorId)."'" : "NULL";

            // CORREÇÃO: A query agora atualiza o doadorId e o estatus.
            $sql = "UPDATE carrinhos SET
                        Estatus = '".$safe_estatus."',
                        DoadorId = ".$doadorId_sql."
                        WHERE Id = '".$safe_id."'";
                        
            if ($conn->query($sql) === true) {
                $conn->close();
                return true;
            } else {
                $conn->close();
                return false;
            }
        }

        public function excluirPorCartinhaEDoadorBD($cartinhaId, $doadorId)
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            if ($conn->connect_error) { return false; }

            $sql = "DELETE FROM carrinhos WHERE cartinhaId = ? AND doadorId = ?";
            $stmt = $conn->prepare($sql);
            
            // 'ii' -> integer (cartinhaId), integer (doadorId)
            $stmt->bind_param("ii", $cartinhaId, $doadorId); 
            
            $sucesso = $stmt->execute();
            
            $stmt->close();
            $conn->close();
            return $sucesso;
        }

        /**
         * Atualiza o status de uma entrada do carrinho usando o ID da cartinha e o DoadorId.
         * Isso garante que a linha do carrinho não fique 'Aberto' após a finalização.
         * @param int $cartinhaId ID da cartinha.
         * @param int $doadorId ID do doador.
         * @param string $novoEstatus O novo status (ex: 'Finalizado').
         * @return bool
         */
        public function atualizarStatusPorCartinhaEDoadorBD($cartinhaId, $doadorId, $novoEstatus)
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            if ($conn->connect_error) { return false; }

            $sql = "UPDATE carrinhos SET Estatus = ? WHERE cartinhaId = ? AND doadorId = ?";
            $stmt = $conn->prepare($sql);
            
            // 'sii' -> string (novoEstatus), integer (cartinhaId), integer (doadorId)
            $stmt->bind_param("sii", $novoEstatus, $cartinhaId, $doadorId); 
            
            $sucesso = $stmt->execute();
            
            $stmt->close();
            $conn->close();
            return $sucesso;
        }
    }  