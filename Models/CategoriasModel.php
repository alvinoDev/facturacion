<?php
class CategoriasModel extends Query {

    public function selectCategorias(int $estado = null) {
        $where = "";
        if($estado !== null){
            $where = " WHERE categoria_estado = $estado ";
        }
        $sql = "SELECT * FROM categorias $where ORDER BY id_categoria DESC";
        return $this->selectAll($sql);
    }

    public function getCategoria(int $id) {
        $sql = "SELECT * FROM categorias WHERE id_categoria = :id";
        return $this->select($sql, [":id" => $id]);
    }

    public function insertCategoria(string $nombre, int $codigo) {
        $query = "INSERT INTO categorias (nombre_categoria, codigoProducto, categoria_estado) VALUES (?,?,?)";
        return $this->insert($query, [$nombre, $codigo, 1]);
    }

    public function updateCategoria(int $id, string $nombre, int $codigo) {
        $query = "UPDATE categorias SET nombre_categoria=?, codigoProducto=? WHERE id_categoria=?";
        return $this->update($query, [$nombre, $codigo, $id]);
    }

    public function updateStatus(int $id, int $status) {

        // $sql = "SELECT * FROM productos WHERE id_categoria = $id AND producto_estado != 0";
        // if (!empty($this->selectAll($sql))) return "has_products";

        $sql = "UPDATE categorias SET categoria_estado = ? WHERE id_categoria = ?";
        $arrData = [$status, $id];
        return $this->update($sql, $arrData);
    }
}
?>