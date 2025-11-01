<?php 
    class PontosColeta
    {
        private $id;
        private $nome;
        private $endereco;
        private $telefone;
        private $horario;
        
        // ID
        public function setID($id)
        {
            $this->id = $id;
        }
        public function getID()
        {
            return $this->id;
        }
        // Nome
        public function setNome($nome)
        {
            $this->nome = $nome;
        }
        public function getNome()
        {
            return $this->nome;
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
        
        // Telefone
        public function setTelefone($telefone)
        {
            $this->telefone = $telefone;
        }
        public function getTelefone()
        {
            return $this->telefone;
        }
        
        // Horário
        public function setHorario($horario)
        {
            $this->horario = $horario;
        }
        public function getHorario()
        {
            return $this->horario;
        }

        // =======================================================
        //              2. MÉTODOS CRUD (BD)
        // =======================================================

        /**
         * Insere um novo Ponto de Coleta no banco de dados.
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
            
            // ⚠️ Segurança: Escapar strings para prevenir Injeção de SQL
            $safe_nome = $conn->real_escape_string($this->nome);
            $safe_endereco = $conn->real_escape_string($this->endereco);
            $safe_telefone = $conn->real_escape_string($this->telefone);
            $safe_horario = $conn->real_escape_string($this->horario);
            
            $sql = "INSERT INTO pontosColeta (Nome, Endereco, Telefone, Horario) VALUES (
                '".$safe_nome."',
                '".$safe_endereco."',
                '".$safe_telefone."',
                '".$safe_horario."')";
                
            if ($conn->query($sql) === true) {
                $this->id = mysqli_insert_id($conn);
                $conn->close();
                return true;
            } else {
                $conn->close();
                return false;
            }
        }

        /**
         * Lista todos os Pontos de Coleta do banco de dados.
         * @return mysqli_result|bool Retorna o resultado da query em caso de sucesso, ou false/die em caso de erro.
         */
        public function listarBD()
        {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar();
            
            $lista = array(); // Array para armazenar os objetos
            
            if ($conn->connect_error) {
                // Em vez de die(), é melhor retornar um array vazio ou tratar o erro
                return $lista; 
            }
            
            $sql = "SELECT Id, Nome, Endereco, Telefone, Horario FROM pontosColeta ORDER BY Nome ASC";
            
            if ($resultado = $conn->query($sql)) {
                while ($row = $resultado->fetch_assoc()) { // <-- Itera sobre o resultado
                    $ponto = new PontosColeta();
                    // 🛑 ATENÇÃO: Preenche o objeto com os dados de CADA LINHA!
                    $ponto->setID($row['Id']); 
                    $ponto->setNome($row['Nome']);
                    $ponto->setEndereco($row['Endereco']);
                    $ponto->setTelefone($row['Telefone']);
                    $ponto->setHorario($row['Horario']);
                    
                    $lista[] = $ponto; // Adiciona o objeto preenchido ao array
                }
                $resultado->free();
            }
            $conn->close();
            return $lista; // Retorna array de objetos PontosColeta, pronto para a View
        }

        /**
         * Atualiza as informações do Ponto de Coleta no banco de dados.
         * Assume que o ID foi definido na instância da classe.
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
            
            // ⚠️ Segurança: Escapar strings para prevenir Injeção de SQL
            $safe_nome = $conn->real_escape_string($this->nome);
            $safe_endereco = $conn->real_escape_string($this->endereco);
            $safe_telefone = $conn->real_escape_string($this->telefone);
            $safe_horario = $conn->real_escape_string($this->horario);
            $safe_id = $conn->real_escape_string($this->id);
            
            $sql = "UPDATE pontosColeta SET
                        Nome = '".$safe_nome."',
                        Endereco = '".$safe_endereco."',
                        Telefone = '".$safe_telefone."',
                        Horario = '".$safe_horario."'
                        WHERE Id = '".$safe_id."'";
                    
            if ($conn->query($sql) === true) {
                $conn->close();
                return true;
            } else {
                $conn->close();
                return false;
            }
        }
        
        /**
         * Exclui um Ponto de Coleta específico do banco de dados pelo ID.
         * @return bool Retorna true em caso de sucesso, false caso contrário.
         */
        public function excluirBD()
        {
            // Assume que o ID está setado no objeto ($this->id)
            if (empty($this->id)) {
                return false;
            }
            
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar(); // Objeto MySQLi
            
            // Verifica a conexão
            if ($conn->connect_error) {
                // Em vez de die(), é melhor retornar false no Model
                return false; 
            }
            
            // 🎯 QUERY COM PLACEHOLDER (?)
            $sql = "DELETE FROM pontosColeta WHERE Id = ?"; 
            
            // 1. Prepara a declaração
            if ($stmt = $conn->prepare($sql)) {
                
                // 2. Vincula a variável (s = string, i = integer, d = double, b = blob)
                // O ID é um número, então usamos 'i' (integer)
                $stmt->bind_param("i", $this->id);
                
                // 3. Executa
                $executou = $stmt->execute();
                
                // 4. Fecha a declaração
                $stmt->close();
                
                // 5. Retorna o resultado da execução
                $conn->close();
                return $executou; 

            } else {
                // Se a preparação falhar
                $conn->close();
                return false;
            }
        }

        // Em: ../Model/PontosColeta.php

        public function carregarPorId($id) {
            require_once 'ConexaoBD.php';
            $con = new ConexaoBD();
            $conn = $con->conectar(); // Objeto MySQLi
            
            // 🛑 CORREÇÃO 1: Use o placeholder de interrogação (?) no MySQLi
            $sql = "SELECT Id, Nome, Endereco, Telefone, Horario FROM pontosColeta WHERE Id = ?";
            
            // 🛑 CORREÇÃO 2: Usa o prepare do MySQLi
            if ($stmt = $conn->prepare($sql)) {
                
                // 🛑 CORREÇÃO 3: Usa bind_param para vincular o ID
                // 'i' para integer (o tipo de dado do Id)
                $stmt->bind_param("i", $id); 
                
                $stmt->execute();
                
                // Obtém o resultado
                $resultado = $stmt->get_result();
                
                if ($resultado->num_rows === 1) {
                    $row = $resultado->fetch_assoc();
                    
                    // Preenche o objeto
                    $this->id = $row['Id'];
                    $this->nome = $row['Nome'];
                    $this->endereco = $row['Endereco'];
                    $this->telefone = $row['Telefone'];
                    $this->horario = $row['Horario'];
                    
                    $stmt->close();
                    $conn->close();
                    return true; 
                } else {
                    $stmt->close();
                    $conn->close();
                    return false;
                }

            } else {
                // Trata erro na preparação da query
                $conn->close();
                return false; 
            }
        }
    }