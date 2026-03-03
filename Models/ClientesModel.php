<?php
class ClientesModel extends Query {
    public function getAllClientes() {
        $sql = "SELECT c.id_cliente, c.documentoid, c.razon_social, c.cliente_email, c.cliente_estado, td.tipo_documento
        FROM clientes c
        INNER JOIN tipo_documento td ON td.id_tipodocumento = c.id_tipodocumento 
        ORDER BY c.id_cliente DESC"; //  WHERE cliente_estado != 0
        return $this->selectAll($sql);
    }

    public function getCliente(int $id) {
        $sql = "SELECT c.*, td.tipo_documento FROM clientes c INNER JOIN tipo_documento td ON td.id_tipodocumento = c.id_tipodocumento WHERE c.id_cliente = :id";
        return $this->select($sql, [":id" => $id]);
    }

    public function insertCliente(string $doc, string $comp, int $tipodoc, string $razon, string $email) {
        $sql = "SELECT * FROM clientes WHERE documentoid = '{$doc}' AND cliente_estado != 0";
        if(!empty($this->selectAll($sql))) return "exist";

        $query = "INSERT INTO clientes (documentoid, complementoid, id_tipodocumento, razon_social, cliente_email, cliente_estado) VALUES (?,?,?,?,?,?)";
        return $this->insert($query, [$doc, $comp, $tipodoc, $razon, $email, 1]);
    }

    public function updateCliente(int $id, string $doc, string $comp, int $tipodoc, string $razon, string $email) {
        $sql = "SELECT * FROM clientes WHERE documentoid = '{$doc}' AND id_cliente != $id AND cliente_estado != 0";
        if(!empty($this->selectAll($sql))) return "exist";

        $query = "UPDATE clientes SET documentoid=?, complementoid=?, id_tipodocumento=?, razon_social=?, cliente_email=? WHERE id_cliente = ?";
        return $this->update($query, [$doc, $comp, $tipodoc, $razon, $email, $id]);
    }

    public function updateStatus(int $id, int $status) {        
        $sql = "UPDATE clientes SET cliente_estado = ? WHERE id_cliente = ?";
        $arrData = [$status, $id];
        return $this->update($sql, $arrData);
    }
}
?>