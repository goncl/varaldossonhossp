<?php 
if(!isset($_SESSION))
{
    session_start();
}
    
    // Incluir o Model Cartinhas.php
    require_once __DIR__ . '/../Model/Cartinhas.php';

    class CartinhasController{

        /**
         * Insere uma nova cartinha no sistema.
         * @param string $nomeCrianca
         * @param int $idade
         * @param string $sonho (a descrição da cartinha)
         * @param string $imagem (o nome/caminho do arquivo de imagem)
         * @param int|null $pontoColetaId ID do ponto de coleta (pode ser NULL)
         * @return bool
         */
        public function inserir($nome, $idade, $sonho, $estatus, $imagem, $pontoColetaId = null, $valorEstimado = null) {
            require_once '../Model/Cartinhas.php';
            $cartinhaModel = new Cartinhas();

            $cartinhaModel->setNomeCrianca($nome);
            $cartinhaModel->setIdade($idade);
            $cartinhaModel->setSonho($sonho);
            // O status inicial no cadastro é sempre 'Disponivel'
            $cartinhaModel->setEstatus('Disponivel'); 
            $cartinhaModel->setImagem($imagem);
            $cartinhaModel->setPontoColetaId($pontoColetaId);
            $cartinhaModel->setValorEstimado($valorEstimado);

            return $cartinhaModel->inserirBD();
        }

        /**
         * Lista todas as cartinhas ou apenas as disponíveis para doação.
         * No seu Model, o método de listagem se chama 'listaCartinhas'.
         * @param string|null $estatus O status da cartinha para filtrar ('Disponivel', 'Adotada', 'Finalizada'.).
         * @return mysqli_result|bool Resultado da consulta.
         */
        public function listar($estatus = null) {
            $cartinha = new Cartinhas();
            return $cartinha->listaCartinhas($estatus);
        }
        
        /**
         * Atualiza o status de uma cartinha para 'Adotada'.
         * @param int $id ID da cartinha.
         * @return bool
         */
        public function adotarCartinha($cartinhaId, $doadorId)
        {
            require_once '../Model/Cartinhas.php';
            $cartinhaModel = new Cartinhas();
            
            // Chama o método do Model, passando os DOIS IDs
            return $cartinhaModel->adotarCartinhaBD($cartinhaId, $doadorId); 
        }

        /**
         * Atualiza os dados completos de uma cartinha.
         * @param int $id
         * @param string $nomeCrianca
         * @param int $idade
         * @param string $sonho
         * @param string $estatus
         * @param string $imagem
         * @param int|null $pontoColetaId
         * @return bool
         */
        public function atualizar($id, $nome, $idade, $sonho, $estatus, $imagem, $pontoColetaId = null, $valorEstimado = null) {
            require_once '../Model/Cartinhas.php';
            $cartinhaModel = new Cartinhas();

            $cartinhaModel->setID($id);
            $cartinhaModel->setNomeCrianca($nome);
            $cartinhaModel->setIdade($idade);
            $cartinhaModel->setSonho($sonho);
            $cartinhaModel->setEstatus($estatus);
            $cartinhaModel->setImagem($imagem);
            $cartinhaModel->setPontoColetaId($pontoColetaId);
            $cartinhaModel->setValorEstimado($valorEstimado);

            return $cartinhaModel->atualizarCartinha();
        }

        /**
         * Exclui uma cartinha do banco de dados.
         * @param int $id ID da cartinha a ser excluída.
         * @return bool
         */
        public function excluir($id)
        {
            $cartinha = new Cartinhas();
            $r = $cartinha->excluirBD($id);         
            return $r;
        }

        /**
         * Busca uma cartinha específica pelo ID e retorna um array.
         * Este é o método que a View (gerenciarCartinha.php) estava esperando.
         * @param int $id ID da cartinha.
         * @return array|bool Retorna um array associativo da cartinha ou false se não encontrar.
         */
        public function buscarPorId($id) {

            require_once '../Model/Cartinhas.php'; 
            $cartinhaModel = new Cartinhas();
            
            // 3. Simplesmente retorna o resultado do Model, que já é o array (ou false).
            return $cartinhaModel->carregarPorIdBD($id);
        }

        /**
         * Lista as cartinhas filtrando apenas por Estatus.
         * Usa o método listaCartinhas do Model.
         * @param string $estatus O status da cartinha ('Disponivel', 'Adotada', etc.).
         * @return mysqli_result|bool
         */
        public function listarPorStatus($estatus)
        {
            require_once '../Model/Cartinhas.php'; 
            $cartinha = new Cartinhas();
            
            // Chama o método simples do Model
            return $cartinha->listaCartinhas($estatus);
        }

        /**
        * Chama o Model para listar as cartinhas adotadas pelo Doador logado.
        * @param int $doadorId ID do Doador.
        * @return mysqli_result|bool
        */
        public function listarCartinhasAdotadas($doadorId)
        {
            require_once '../Model/Cartinhas.php';
            $cartinha = new Cartinhas();
            
            return $cartinha->listarPorDoadorIdBD($doadorId);
        }

        // No seu CartinhasController.php

        public function listarCartinhasFinalizadas($doadorId, $limite = null) {
            require_once '../Model/Cartinhas.php';
            $cartinha = new Cartinhas();
            
            // Chama o método do Model, passando o doadorId e o limite para a filtragem
            return $cartinha->listarFinalizadasPorDoadorIdBD($doadorId, $limite);
        }

        // E para o index, um método geral para as últimas 3 finalizadas no sistema (se quiser)
        public function listarUltimasCartinhasFinalizadasGeral($limite = 4) {
            require_once __DIR__ . '/../Model/Cartinhas.php';
            $cartinha = new Cartinhas();
            
            // Chama o método do Model
            return $cartinha->listarUltimasFinalizadasGeralBD($limite);
        }
    }