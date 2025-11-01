<?php 
    class ConexaoBD
    {
        private $serverName = 'localhost'; 
        private $userName = 'root'; 
        private $password = 'usbw'; 
        private $dbName = 'varaldossonhos';
        private $port = 3307;

        public function conectar()
        {
            $conn = new mysqli($this->serverName, $this->userName, $this->password, $this->dbName, $this->port);

            if ($conn->connect_error) {
                die("Falha na conexão: " . $conn->connect_error);
            }

            return $conn;
        }

    }