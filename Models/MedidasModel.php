<?php
class MedidasModel extends Query {
    public function selectMedidas(int $estado = null) {
        $where = "";
        if($estado !== null){
            $where = " WHERE medida_estado = $estado ";
        }
        $sql = "SELECT * FROM medidas $where ORDER BY id_medida DESC";
        return $this->selectAll($sql);
    }

    public function getMedida(int $id) {
        $sql = "SELECT * FROM medidas WHERE id_medida = :id";
        return $this->select($sql, [":id" => $id]);
    }

    public function insertMedida(string $medida, string $abreviatura, int $codigo) {
        $query = "INSERT INTO medidas (descripcion_medida, descripcion_corta, codigoMedida, medida_estado) VALUES (?,?,?,?)";
        return $this->insert($query, [$medida, $abreviatura, $codigo, 1]);
    }

    public function updateMedida(int $id, string $medida, string $abreviatura, int $codigo) {
        $query = "UPDATE medidas SET descripcion_medida=?, descripcion_corta=?, codigoMedida=? WHERE id_medida=?";
        return $this->update($query, [$medida, $abreviatura, $codigo, $id]);
    }

    public function updateStatus(int $id, int $status) {

        // $sql = "SELECT * FROM productos WHERE id_medida = $id AND producto_estado != 0";
        // if (!empty($this->selectAll($sql))) return "has_products";

        $sql = "UPDATE medidas SET medida_estado = ? WHERE id_medida = ?";
        $arrData = [$status, $id];
        return $this->update($sql, $arrData);
    }
}
?>