<?php 

    if(!isset($_SESSION))
    {
        session_start();
    }
    
    // Incluir o Model PontosColeta.php
    require_once '../Model/PontosColeta.php'; 

    class PontosColetaController{

        /**
         * Insere um novo Ponto de Coleta no sistema.
         * @param string $nome
         * @param string $endereco
         * @param string $telefone
         * @param string $horario
         * @return bool
         */
        public function inserir($nome, $endereco, $telefone, $horario) {
            
            $ponto = new PontosColeta();

            // Seta os atributos no objeto Model
            $ponto->setNome($nome);
            $ponto->setEndereco($endereco);
            $ponto->setTelefone($telefone);
            $ponto->setHorario($horario);

            $r = $ponto->inserirBD();
            
            return $r;
        }

        /**
         * Lista todos os Pontos de Coleta.
         * @return mysqli_result|bool Resultado da consulta.
         */
        public function listar() {
            $ponto = new PontosColeta();
            
            // Chama o método listarBD do Model
            return $ponto->listarBD(); 
        }
        
        /**
         * Atualiza os dados de um Ponto de Coleta.
         * @param int $id
         * @param string $nome
         * @param string $endereco
         * @param string $telefone
         * @param string $horario
         * @return bool
         */
        public function atualizar($id, $nome, $endereco, $telefone, $horario) {
            $ponto = new PontosColeta();
            
            // Seta todos os atributos que serão atualizados
            $ponto->setID($id);
            $ponto->setNome($nome);
            $ponto->setEndereco($endereco);
            $ponto->setTelefone($telefone);
            $ponto->setHorario($horario);

            $r = $ponto->atualizarBD();
            
            return $r;
        }

        /**
         * Exclui um Ponto de Coleta do banco de dados.
         * @param int $id ID do ponto de coleta a ser excluído.
         * @return bool
         */
        public function excluir($id)
        {
            $ponto = new PontosColeta();
            
            // O Model espera que o ID seja setado no objeto para o excluirBD()
            $ponto->setID($id);
            
            $r = $ponto->excluirBD(); 
            
            return $r;
        }

        /**
         * Busca e retorna um objeto PontosColeta preenchido pelo ID.
         * @param int $id ID do ponto de coleta a ser carregado.
         * @return PontosColeta|false Objeto do Ponto de Coleta ou false se não encontrado.
         */
        public function buscarPorId($id) {
            $ponto = new PontosColeta();
            
            // Assume que o Model tem o método carregarPorId que popula o objeto
            if ($ponto->carregarPorId($id)) {
                return $ponto;
            }
            
            return false;
        }
    }