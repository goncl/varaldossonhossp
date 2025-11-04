<?php
    class Cartinhas
    {
        private $id;
        private $nomeCrianca;
        private $idade;
        private $sonho;
        private $estatus;
        private $imagem;
        private $pontoColetaId;
        private $dataCriacao;
        private $valorEstimado;
        private $doadorId;
        private $dataEntrega;

        // =======================================================
        //              1. GETTERS & SETTERS 
        // =======================================================
        // ID
        public function setID($id) { $this->id = $id; }
        public function getID() { return $this->id; }
        // Nome da Criança
        public function setNomeCrianca($nomeCrianca) { $this->nomeCrianca = $nomeCrianca; }
        public function getNomeCrianca() { return $this->nomeCrianca; }
        // Idade
        public function setIdade($idade) { $this->idade = $idade; }
        public function getIdade() { return $this->idade; }
        // Sonho
        public function setSonho($sonho) { $this->sonho = $sonho; }
        public function getSonho() { return $this->sonho; }
        // Status
        public function setEstatus($estatus) { $this->estatus = $estatus; }
        public function getEstatus() { return $this->estatus; }
        // Imagem
        public function setImagem($imagem) { $this->imagem = $imagem; }
        public function getImagem() { return $this->imagem; }
        // Ponto de Coleta ID
        public function setPontoColetaId($pontoColetaId) { $this->pontoColetaId = $pontoColetaId; }
        public function getPontoColetaId() { return $this->pontoColetaId; }
        // Data de Criação
        public function setDataCriacao($dataCriacao) { $this->dataCriacao = $dataCriacao; }
        public function getDataCriacao() { return $this->dataCriacao; }
        // Valor Estimado
        public function setValorEstimado($valorEstimado) { $this->valorEstimado = $valorEstimado; }
        public function getValorEstimado() { return $this->valorEstimado; }
        // DoadorId
        public function setDoadorId($doadorId) { $this->doadorId = $doadorId; }
        public function getDoadorId() { return $this->doadorId; }
        // DataEntrega
        public function setDataEntrega($dataEntrega) { $this->dataEntrega = $dataEntrega; }
        public function getDataEntrega() { return $this->dataEntrega; }

        // =======================================================
        //              2. MÉTODOS CRUD
        // =======================================================

        /**
         * Insere uma nova cartinha no banco de dados.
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

            $sql = "INSERT INTO cartinhas (NomeCrianca, Idade, Sonho, Estatus, Imagem, PontoColetaId, ValorEstimado, DataEntrega) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $conn->prepare($sql);
            
            // Tratando PontoColetaId para NULL (se estiver vazio)
            $pontoColeta = $this->pontoColetaId ?: null;
            $valorEst = $this->valorEstimado ?: null;
            $dataEntr = $this->dataEntrega ?: null;

            // Tipos: s (string), i (integer), d (double)
            $stmt->bind_param("sissssds", 
                $this->nomeCrianca, 
                $this->idade, 
                $this->sonho, 
                $this->estatus, 
                $this->imagem, 
                $pontoColeta,
                $valorEst, // Corrigido para $valorEst (que pode ser null)
                $dataEntr
            );
            
            $sucesso = $stmt->execute();
            if ($sucesso) {
                $this->id = $conn->insert_id;
            }
            
            $stmt->close();
            $conn->close();
            return $sucesso;
        }

        /**
         * Exclui uma cartinha específica do banco de dados pelo ID.
         * @param int $id O ID da cartinha a ser excluída.
         * @return bool Retorna true em caso de sucesso, false caso contrário.
         */
        public function excluirBD($id)
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            
            $sql = "DELETE FROM cartinhas WHERE Id = ?"; 
            $stmt = $conn->prepare($sql);
            
            $stmt->bind_param("i", $id); 
            
            $sucesso = $stmt->execute();
            
            $stmt->close();
            $conn->close();
            return $sucesso;
        }
        
        /**
         * Lista as cartinhas do banco de dados com filtro opcional.
         * @param string|null $estatus O status da cartinha para filtrar (opcional).
         * @return mysqli_result|bool Retorna o resultado da query.
         */
        public function listaCartinhas($estatus = null){
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            
            $sql = "SELECT 
                        c.*, 
                        pc.Nome AS nomePontoColeta,
                        pc.Endereco AS enderecoPontoColeta 
                    FROM 
                        cartinhas c
                    LEFT JOIN 
                        pontoscoleta pc ON c.pontoColetaId = pc.Id"; 

            if ($estatus !== null) {
                $sql .= " WHERE c.Estatus = ?";
            }
            $sql .= " ORDER BY c.dataCriacao DESC";

            $stmt = $conn->prepare($sql);
            
            if ($estatus !== null) {
                $stmt->bind_param("s", $estatus);
            }
            
            $stmt->execute();
            $re = $stmt->get_result();
            
            $stmt->close();
            $conn->close();
            return $re;
        }

        /**
         * Atualiza os dados de uma cartinha.
         * @return bool Retorna true em caso de sucesso, false caso contrário.
         */
        public function atualizarCartinha()
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            
            $sql = "UPDATE cartinhas SET
                        NomeCrianca = ?,
                        Idade = ?,
                        Sonho = ?,
                        Estatus = ?,
                        Imagem = ?,
                        PontoColetaId = ?,
                        ValorEstimado = ?
                        WHERE Id = ?";
            
            $stmt = $conn->prepare($sql);
            
            $pontoColeta = $this->pontoColetaId ?: null;
            $valorEst = $this->valorEstimado ?: null;

            // Tipos: s (string), i (integer), s (string), s (string), s (string), i (integer), d (double), i (integer)
            $stmt->bind_param("sisssdsi", 
                $this->nomeCrianca, 
                $this->idade, 
                $this->sonho, 
                $this->estatus, 
                $this->imagem, 
                $pontoColeta,
                $valorEst, 
                $this->id
            ); 
            
            $sucesso = $stmt->execute();
            
            $stmt->close();
            $conn->close();
            return $sucesso;
        }

        /**
         * Busca uma única cartinha pelo ID no banco de dados.
         * @param int $id ID da cartinha.
         * @return array|false Retorna um array associativo com os dados ou false.
         */
        public function carregarPorIdBD($id, $conn = null, $for_update = false)
        {
            // Se a conexão não for passada (para uso fora de transação), cria uma nova.
            // Se for passada (do inserirBD), usa a existente.
            if ($conn === null) {
                require_once 'ConexaoBD.php';
                $con = new ConexaoBD();
                $conn = $con->conectar();
                $close_conn = true; // Indica que a conexão deve ser fechada no final
            } else {
                $close_conn = false; // A conexão veio de fora, não fecha aqui
            }

            if ($conn->connect_error) { return false; }
            
            // 1. Adiciona a cláusula FOR UPDATE se for solicitado o bloqueio
            $lock_clause = $for_update ? " FOR UPDATE" : "";
            
            $sql = "SELECT * FROM cartinhas WHERE Id = ?" . $lock_clause;
            
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                // Se a preparação falhar, garante que a conexão seja fechada se for local
                if ($close_conn) { $conn->close(); }
                throw new Exception("Falha na preparação da query: " . $conn->error);
            }
            
            $stmt->bind_param("i", $id); 
            $stmt->execute();
            $resultado = $stmt->get_result();

            $dados = false;
            if ($resultado && $resultado->num_rows > 0) {
                $dados = $resultado->fetch_assoc();
            }
            
            $stmt->close();
            
            // 2. A CORREÇÃO CRÍTICA: Fecha a conexão SOMENTE se ela foi aberta neste método.
            // Isso mantém a conexão ativa para o commit/rollback da transação externa.
            if ($close_conn) {
                $conn->close();
            }
            
            return $dados; 
        }

        /**
         * Busca todas as cartinhas adotadas por um Doador específico.
         * @param int $doadorId O ID do Doador.
         * @return mysqli_result|bool Retorna o resultado da query ou false em caso de erro.
         */
        public function listarPorDoadorIdBD($doadorId)
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            if ($conn->connect_error) { 
                return false;
            }
            $sql = "SELECT 
                        c.*, 
                        pc.Nome AS nomePontoColeta, 
                        pc.Endereco AS enderecoPontoColeta 
                    FROM 
                        cartinhas c
                    LEFT JOIN 
                        pontoscoleta pc ON c.pontoColetaId = pc.Id
                    WHERE 
                        c.DoadorId = ?
                    AND 
                        c.Estatus = 'Adotada'";
                            
            $stmt = $conn->prepare($sql);
            
            $stmt->bind_param("i", $doadorId);
            
            $stmt->execute();
            $resultado = $stmt->get_result();
            
            $stmt->close();
            $conn->close(); 
            
            return $resultado;
        }

        /**
         * Marca uma cartinha como 'Adotada' e vincula ao Doador logado.
         * @param int $doadorId ID do Doador que está adotando.
         * @return bool Retorna true em caso de sucesso, false caso contrário.
         */
        public function adotarCartinhaBD($cartinhaId, $doadorId)
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            if ($conn->connect_error) { return false; }
            
            $sql = "UPDATE cartinhas 
            SET Estatus = 'Adotada', DoadorId = ? 
            WHERE Id = ?";
            
            $stmt = $conn->prepare($sql);
            
            // 'ii' -> integer (doadorId), integer (cartinhaId)
            $stmt->bind_param("ii", $doadorId, $cartinhaId); 
            
            $sucesso = $stmt->execute();
            
            $stmt->close();
            $conn->close();
            return $sucesso;
        }

        /**
         * Atualiza apenas o status de uma cartinha.
         * Este método é usado dentro da transação do Carrinho.
         */
        public function atualizarStatusSimplesBD($conn = null) 
        {
            // A. 🛑 CRÍTICO: Se a conexão NÃO for passada (o que acontece em operações simples fora da transação),
            // criamos uma nova e a fechamos no final.
            if ($conn === null) {
                require_once 'ConexaoBD.php';
                $con = new ConexaoBD();
                $conn = $con->conectar();
                $close_conn = true; // Indica que a conexão deve ser fechada aqui
            } else {
                $close_conn = false; // A conexão veio do Carrinho.php, NÃO feche
            }

            if ($conn->connect_error) { 
                // Não use die() em um Model; lance uma exceção para o Controller capturar.
                throw new Exception("Falha na conexão do banco de dados: " . $conn->connect_error);
            }
            
            $sql = "UPDATE cartinhas SET Estatus = ?, DoadorId = ? WHERE Id = ?";
            $stmt = $conn->prepare($sql);
            
            if (!$stmt) {
                // Lança exceção se a query falhar
                throw new Exception("Falha na preparação do UPDATE: " . $conn->error);
            }
            
            // 'si' -> string, integer
            $stmt->bind_param("sii", $this->estatus, $this->doadorId, $this->id); 
            
            $sucesso = $stmt->execute();
            
            // Se a execução falhar, lança a exceção (que será capturada no Model chamador, forçando o rollback)
            if (!$sucesso) {
                throw new Exception("Falha na execução do UPDATE: " . $stmt->error);
            }
            
            $stmt->close();
            
            return $sucesso;
        }
        
        /**
         * Marca a cartinha como 'Entregue' (ou 'Concluída').
         * @param int $id ID da cartinha.
         * @return bool Retorna true em caso de sucesso.
         */
        public function finalizarNoBD($cartinhaId)
        {
            // 1. Conexão
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            if ($conn->connect_error) {
                error_log("Erro de Conexão: " . $conn->connect_error); 
                return false;
            }

            // 2. Variáveis a serem inseridas/atualizadas
            $dataEntrega = date('Y-m-d H:i:s'); 
            $novoEstatus = 'Entregue';
            
            // 3. SQL: Atualiza Estatus E DataEntrega (usando DataEntrega para o timestamp)
            $sql = "UPDATE cartinhas SET Estatus = ?, DataEntrega = ? WHERE Id = ?";
            
            if ($stmt = $conn->prepare($sql)) {
                
                // 4. BIND CORRETO: "ssi" 
                if (!$stmt->bind_param("ssi", $novoEstatus, $dataEntrega, $cartinhaId)) {
                    error_log("ERRO (BIND_PARAM): Tipos/Variáveis não correspondem. Cartinha ID: " . $cartinhaId);
                    $stmt->close();
                    $conn->close();
                    return false;
                }
                
                $sucesso = $stmt->execute();

                if (!$sucesso) {
                    error_log("ERRO (EXECUTE): " . $stmt->error . " | Cartinha ID: " . $cartinhaId);
                }
                
                $stmt->close();
                $conn->close();
                
                return $sucesso;
            }
            
            error_log("Erro na preparação da SQL: " . $conn->error);
            if (isset($conn)) $conn->close();
            return false;
        }

        /**
         * Cancela a adoção: libera a cartinha, voltando o status para 'Disponível'
         * e zerando o DoadorId.
         * @param int $id ID da cartinha.
         * @return bool Retorna true em caso de sucesso.
         */
        public function cancelarNoBD($id)
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            if ($conn->connect_error) {
                return false;
            }
            
            // Seta Estatus para 'Disponível' e DoadorId para NULL
            $sql = "UPDATE cartinhas SET Estatus = 'Disponível', DoadorId = NULL WHERE Id = ?";
            $stmt = $conn->prepare($sql);
            
            $stmt->bind_param("i", $id); 
            
            $sucesso = $stmt->execute();
            
            $stmt->close();
            $conn->close();
            return $sucesso;
        }

        /**
         * Busca cartinhas com status 'Finalizada' para um doador específico.
         * @param int $doadorId
         * @return mysqli_result|false
         */
        public function listarFinalizadasPorDoadorIdBD($doadorId, $limite = null)
        {
            // 1. Criação da Conexão Local
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            
            if ($conn->connect_error) {
                return false;
            }
            
            $sql = "
                SELECT 
                    c.*, 
                    pc.Nome AS nomePontoColeta, 
                    pc.Endereco AS enderecoPontoColeta
                FROM 
                    cartinhas c
                LEFT JOIN 
                    pontoscoleta pc ON c.PontoColetaId = pc.Id
                WHERE 
                    c.DoadorId = ? AND c.Estatus = 'Entregue' 
                ORDER BY 
                    c.DataEntrega DESC
            ";
            
            if ($limite) {
                 // Usa LIMIT no SQL se o limite for fornecido
                $sql .= " LIMIT " . (int)$limite;
            }
            
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("i", $doadorId);
                $stmt->execute();
                $resultado = $stmt->get_result();
                $stmt->close();
                $conn->close();
                return $resultado;
            }
            
            if (isset($conn)) $conn->close(); 
            return false;
        }

        /**
         * Busca as últimas N cartinhas finalizadas no geral.
         * @param int $limite
         * @return mysqli_result|false
         */
        public function listarUltimasFinalizadasGeralBD($limite)
        {
            // 1. Criação da Conexão Local
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();

            if ($conn->connect_error) {
                return false;
            }
            
            $sql = "
                SELECT 
                    * FROM 
                    cartinhas
                WHERE 
                    Estatus = 'Entregue' 
                ORDER BY 
                    DataEntrega DESC
                LIMIT ?;
            ";
            
            // 2. Uso da variável local $conn
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("i", $limite);
                $stmt->execute();
                $resultado = $stmt->get_result();
                $stmt->close();
                $conn->close();
                return $resultado;
            }
            
            if (isset($conn)) $conn->close();
            return false;
        }
    }
