<?php 

    if(!isset($_SESSION))
    {
        session_start();
    }
    
    // Incluir o Model Carrinho.php
    require_once '../Model/Carrinho.php'; 
    require_once '../Model/Cartinhas.php';

    class CarrinhoController{

        /**
         * Adiciona uma Cartinha ao Carrinho (inicia o processo de adoção/checkout).
         * O status inicial deve ser 'Reservado' ou 'Aberto'.
         * @param int $doadorId ID do doador que está reservando.
         * @param int $cartinhaId ID da cartinha reservada.
         * @return bool
         */
        public function inserir($doadorId, $cartinhaId) {
            
            $carrinho = new Carrinho();

            // ⚠️ Define o status inicial, por exemplo: 'Reservado'
            $carrinho->setEstatus("Aberto");
            $carrinho->setDoadorId($doadorId);
            $carrinho->setCartinhaId($cartinhaId);

            $r = $carrinho->inserirBD();
            
            return $r;
        }

        /**
         * Lista as entradas do carrinho, podendo filtrar por status (ex: 'Reservado', 'Finalizado').
         * No seu Model, o método se chama 'listaCarrinho'.
         * @param string|null $estatus O status da entrada do carrinho para filtrar.
         * @return mysqli_result|bool Resultado da consulta.
         */
        public function listar($estatus = null) {
            $carrinho = new Carrinho();
            
            // Chama o método listaCarrinho do Model
            return $carrinho->listaCarrinho($estatus); 
        }
        
        /**
         * Finaliza o processo, atualizando o status do carrinho (e implicitamente da cartinha).
         * Por exemplo, de 'Reservado' para 'Adotado' ou 'Finalizado'.
         * @param int $id ID da entrada do carrinho a ser atualizada.
         * @param string $novoEstatus O novo status a ser aplicado (ex: 'Finalizado').
         * @param int $doadorId ID do doador (passado novamente para garantir a integridade da query UPDATE).
         * @return bool
         */
        public function atualizarStatus($id, $novoEstatus, $doadorId) {
            $carrinho = new Carrinho();
            
            // ⚠️ NOTA: Seria mais seguro carregar a entrada do carrinho primeiro
            // para obter o cartinhaId e outros campos, mas vamos usar apenas 
            // os campos que a sua função 'atualizarDoadorEstatus' exige.

            $carrinho->setID($id);
            $carrinho->setEstatus($novoEstatus);
            $carrinho->setDoadorId($doadorId); 
            
            // ⚠️ CORREÇÃO: Usando o nome do método do seu Model
            $r = $carrinho->atualizarDoadorEstatus(); 

            return $r;
        }

        /**
         * Remove uma entrada do carrinho (cancelando a reserva da cartinha).
         * @param int $id ID da entrada do carrinho a ser removida.
         * @return bool
         */
        public function excluir($id)
        {
            $carrinho = new Carrinho();
            
            // ⚠️ CORREÇÃO: O método excluirBD do Model aceita o ID como parâmetro.
            $r = $carrinho->excluirBD($id); 
            
            return $r;
        }

        /**
         * Cancela a adoção: Libera a Cartinha (Status='Disponível' e DoadorId=NULL).
         * @param int $cartinhaId ID da cartinha a ser liberada.
         * @return bool
         */
        public function cancelarAdocao($cartinhaId) {
            
            // 🛑 PASSO 1: OBTÉM O ID DO DOADOR DA SESSÃO 🛑
            // Pressupondo que o objeto Usuarios está serializado na sessão
            if (!isset($_SESSION['Usuarios'])) {
                // Se não está logado, não pode cancelar!
                return false; 
            }
            require_once '../Model/Usuarios.php';
            $usuarioLogado = unserialize($_SESSION['Usuarios']);
            
            // Você precisa do ID da tabela 'doadores', não da 'usuarios'
            // Assumindo que você tem o método para buscar o DoadorId no seu Controller/Model de Doadores.
            require_once 'DoadoresController.php'; 
            $doadorController = new DoadoresController();
            $doadorId = $doadorController->buscarIdDoadorPorUsuarioId($usuarioLogado->getId());

            if (!$doadorId) {
                // Usuário logado, mas sem ID de doador correspondente.
                return false; 
            }
            
            // 2. Chama o método do Cartinhas Model para liberar a cartinha
            $cartinha = new Cartinhas();
            $sucessoCartinha = $cartinha->cancelarNoBD($cartinhaId); 
            
            // 3. OBRIGATÓRIO: Remove a entrada do carrinho com os DOIS IDs para segurança!
            if ($sucessoCartinha) {
                $carrinho = new Carrinho();
                
                // 🛑 CORREÇÃO: Chamando o método correto do Model Carrinho.php
                // Se o método do Model é 'excluirPorCartinhaEDoadorBD', ele precisa dos dois IDs.
                $sucessoCarrinho = $carrinho->excluirPorCartinhaEDoadorBD($cartinhaId, $doadorId);
                
                // Se a cartinha foi liberada, mas não saiu do carrinho, isso é um problema.
                return $sucessoCarrinho; 
            }

            return $sucessoCartinha;
        }

        /**
         * Finaliza a doação: Muda o status da Cartinha para 'Entregue' (Concluída)
         * e o status do Carrinho para 'Finalizado'.
         * @param int $cartinhaId ID da cartinha.
         * @return bool
         */
        public function finalizarAdocao($cartinhaId) {
            
            // 🛑 PASSO 1: OBTÉM O ID DO DOADOR DA SESSÃO (Igual ao Cancelar) 🛑
            if (!isset($_SESSION['Usuarios'])) {
                return false; 
            }
            require_once '../Model/Usuarios.php';
            $usuarioLogado = unserialize($_SESSION['Usuarios']);
            
            // Requer o Controller de Doadores para pegar o ID real
            require_once 'DoadoresController.php'; 
            $doadorController = new DoadoresController();
            $doadorId = $doadorController->buscarIdDoadorPorUsuarioId($usuarioLogado->getId());

            if (!$doadorId) {
                return false; 
            }
            
            // 2. CHAMA O MODEL CARTINHAS: Marca a cartinha como entregue
            $cartinha = new Cartinhas();
            $sucessoCartinha = $cartinha->finalizarNoBD($cartinhaId); 
            
            // 3. CHAMA O MODEL CARRINHO: Marca a entrada do carrinho como Finalizada (Histórico)
            if ($sucessoCartinha) {
                $carrinho = new Carrinho();
                
                // 🛑 NOVO: Chamando o método para atualizar o status do carrinho
                $sucessoCarrinho = $carrinho->atualizarStatusPorCartinhaEDoadorBD(
                    $cartinhaId, 
                    $doadorId, 
                    'Finalizado' // O status que você deseja manter como histórico
                );
                
                // Retorna sucesso apenas se AMBAS as operações funcionarem
                return $sucessoCartinha && $sucessoCarrinho; 
            }

            return $sucessoCartinha; // Retorna false se o update da Cartinha falhou
        }
    }