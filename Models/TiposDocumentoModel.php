<?php
    class TiposDocumentoModel extends Query {
        public function __construct() {
            parent::__construct();
        }

        public function getAllTiposDocumento() {
            $sql = "SELECT * FROM tipo_documento ORDER BY id_tipodocumento DESC";
            return $this->selectAll($sql);
        }

        public function getTipoDocumento(int $id) {
            $sql = "SELECT * FROM tipo_documento WHERE id_tipodocumento = :id";
            return $this->select($sql, [":id" => $id]);
        }
    }