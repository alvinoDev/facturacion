<?php
    class CajasModel extends Query {
    public function __construct() {
        parent::__construct();
    }

    public function getAllCajas() {
        $sql = "SELECT * FROM cajas ORDER BY id_caja DESC";// WHERE caja_estado != 0 
        return $this->selectAll($sql);
    }

    public function getCaja(int $id) {
        $sql = "SELECT * FROM cajas WHERE id_caja = :id";
        return $this->select($sql, [":id" => $id]);
    }

    public function insertCaja(string $nombre) {
        $query = "INSERT INTO cajas (caja, caja_estado) VALUES (?,?)";
        return $this->insert($query, [$nombre, 1]);
    }

    public function updateCaja(int $id, string $nombre) {
        $query = "UPDATE cajas SET caja = ? WHERE id_caja = ?";
        return $this->update($query, [$nombre, $id]);
    }

    public function updateStatus(int $id, int $status) {
        // Validación: ¿Hay usuarios usando esta caja?
        // $sql = "SELECT * FROM usuarios WHERE id_caja = $id AND usuario_estado != 0";
        // if (!empty($this->selectAll($sql))) return "has_users";

        $sql = "UPDATE cajas SET caja_estado = ? WHERE id_caja = ?";
        $arrData = [$status, $id];
        return $this->update($sql, $arrData);
    }
}
?>
