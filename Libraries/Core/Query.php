<?php
    class Query extends Connection {
        private $connection;
        private $strquery;
        private $arrValues;

        public function __construct()
        {
            $this->connection = new Connection();
            $this->connection = $this->connection->connect_db();
        }

        // Devuelve todos los registros
        public function selectAll(string $query) {
            try {
                $this->strquery = $query;
                $execute = $this->connection->query($this->strquery);
                $request = $execute->fetchAll(PDO::FETCH_ASSOC); //ARRAY
                $execute->closeCursor();
                return $request;
            } catch (Exception $e) {
                $response = "ERROR: ". $e->getMessage();
                return $response;
            }
        }

        // Busca un registro
        public function select(string $query, array $arrValues) {
            try {
                $this->strquery = $query;
                $this->arrValues = $arrValues;
                $query = $this->connection->prepare($this->strquery);
                $query->execute($this->arrValues);
                $request = $query->fetch(PDO::FETCH_ASSOC); //ARRAY
                $query->closeCursor();
                return $request;
            } catch (Exception $e) {
                $response = "ERROR: ". $e->getMessage();
                return $response;
            }
        }

        //Insertar un registro
		public function insert(string $query, array $arrValues) {
            try {
                $this->strquery = $query;
                $this->arrValues = $arrValues;
                $insert = $this->connection->prepare($this->strquery);
                $resInsert = $insert->execute($this->arrValues);
                $idInsert = $this->connection->lastInsertId();
                $insert->closeCursor();
                return $idInsert;
            } catch (Exception $e) {
                //throw $th;
                $response = "Error: ". $e->getMessage();
                return $response;
            }
        }

        //Actualiza registros
        public function update(string $query, array $arrValues) {
            try {
                $this->strquery = $query;
                $this->arrValues = $arrValues;
                $update = $this->connection->prepare($this->strquery);
                $resUdpate = $update->execute($this->arrValues);
                $update->closeCursor();
                return $resUdpate;
            } catch (Exception $e) {
                $response = "Error: ". $e->getMessage();
                return $response;
            }
        }
    }
?>