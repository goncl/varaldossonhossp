<?php 
if(!isset($_SESSION))
{
    session_start();
}
    
    // Incluir o Model Doadores.php
    require_once '../Model/Doadores.php'; 

    class DoadoresController{

        /**
         * Insere um novo registro de doador no sistema.
         * Assume que o ID do Usuário já foi criado e está sendo passado.
         * @param string $telefone
         * @param string $endereco
         * @param int $usuarioId ID do usuário associado a este doador.
         * @return bool
         */
        public function inserir($telefone, $endereco, $usuarioId) {
            
            $doador = new Doadores();

            // Seta os atributos no objeto Model
            $doador->setTelefone($telefone);
            $doador->setEndereco($endereco);
            $doador->setUsuarioId($usuarioId);

            $r = $doador->inserirBD();
            
            // Opcional: Salvar o objeto doador na sessão, se for o doador logado
            if ($r) {
                // Você pode querer carregar o objeto completo, se necessário
                // $_SESSION['Doador'] = serialize($doador); 
            }
            
            return $r;
        }

        /**
         * Lista todos os doadores.
         * @return mysqli_result|bool Resultado da consulta.
         */
        public function listar() {
            $doador = new Doadores();
            
            // Chama o método listarBD do Model
            return $doador->listarBD(); 
        }
        
        /**
         * Atualiza os dados de um doador.
         * É uma boa prática carregar o objeto primeiro para garantir que o 'usuarioId'
         * e outros campos não sejam perdidos se não forem passados na atualização.
         * * @param int $id
         * @param string $telefone
         * @param string $endereco
         * @param int $usuarioId
         * @return bool
         */
        public function atualizar($id, $telefone, $endereco, $usuarioId) {
            $doador = new Doadores();
            
            // Seta todos os atributos que serão atualizados
            $doador->setID($id);
            $doador->setTelefone($telefone);
            $doador->setEndereco($endereco);
            $doador->setUsuarioId($usuarioId); // Essencial para o UPDATE no Model

            $r = $doador->atualizarBD();
            
            return $r;
        }

        /**
         * Exclui um doador do banco de dados.
         * @param int $id ID do doador a ser excluído.
         * @return bool
         */
        public function excluir($id)
        {
            $doador = new Doadores();
            
            // O Model espera que o ID seja setado no objeto para o excluirBD()
            $doador->setID($id);
            
            $r = $doador->excluirBD(); 
            
            // Opcional: Se a exclusão for bem-sucedida e for o doador logado,
            // você também pode querer remover o objeto da sessão.
            
            return $r;
        }

        /**
        * Busca o ID do doador (doadores.Id) usando o ID do usuário (usuarios.Id).
        * Essencial para satisfazer a foreign key ao adotar uma cartinha.
        * @param int $usuarioId ID do usuário logado vindo da sessão.
        * @return int|bool Retorna o DoadorId (int) ou false se não encontrado.
        */
        public function buscarIdDoadorPorUsuarioId($usuarioId) {
            require_once '../Model/Doadores.php'; // O seu Model de Doadores
            $doadorModel = new Doadores();
            
            // Simplesmente passa a chamada do Controller para o Model
            return $doadorModel->buscarIdDoadorPorUsuarioIdBD($usuarioId);
        }
}