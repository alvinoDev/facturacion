<?php
    class VentasModel extends Query {
        public function __construct() {
            parent::__construct();
        }

        public function getAllVentas() {
            $sql = "SELECT p.*, m.descripcion_medida, c.nombre_categoria FROM ventas p
                    INNER JOIN medidas m ON m.id_medida = p.id_medida
                    INNER JOIN categorias c ON c.id_categoria = p.id_categoria ORDER BY id_venta DESC"; // WHERE venta_estado != 0 
            return $this->selectAll($sql);
        }

        public function getVenta(int $id) {
            $sql = "SELECT p.*, m.descripcion_medida, c.nombre_categoria FROM ventas p
                    INNER JOIN medidas m ON m.id_medida = p.id_medida
                    INNER JOIN categorias c ON c.id_categoria = p.id_categoria
                    WHERE id_venta = :id";
            return $this->select($sql, [":id" => $id]);
        }

        public function insertVenta(string $nombre, string $codigo, float $cantidad, float $costo_compra, float $precio_venta, int $categoria, int $medida) {
            
            $sql = "SELECT * FROM ventas WHERE codigo = '{$codigo}'";
            if (!empty($this->selectAll($sql))) return "exist";

            $query = "INSERT INTO ventas (codigo, nombre_venta, costo_compra, precio_venta, cantidad, id_medida, id_categoria, venta_estado) VALUES (?,?,?,?,?,?,?,?)";
            
            $arrData = [$codigo, $nombre, $costo_compra, $precio_venta, $cantidad, $medida, $categoria, 1];
            return $this->insert($query, $arrData);
        }

        public function updateVenta(int $id, string $nombre, string $codigo, float $cantidad, float $costo_compra, float $precio_venta, int $categoria, int $medida) {
            $query = "UPDATE ventas SET codigo=?, nombre_venta=?, costo_compra=?, precio_venta=?, cantidad=?, id_medida=?, id_categoria=?, venta_estado=? WHERE id_venta = ?";
            $arrData = [$codigo, $nombre, $costo_compra, $precio_venta, $cantidad, $medida, $categoria, 1, $id];
            return $this->update($query, $arrData);
        }

        public function updateStatusVenta(int $id, int $status) {
            $sql = "UPDATE ventas SET venta_estado = ? WHERE id_venta = ?";
            $arrData = [$status, $id];
            return $this->update($sql, $arrData);
        }

        // CONSULTAS ADICIONALES

        // Buscar cliente por Documento ID
        public function selectClienteDoc(string $dni) {
            $sql = "SELECT id_cliente, documentoid, complementoid, razon_social, cliente_email 
                    FROM clientes 
                    WHERE documentoid = :dni AND cliente_estado != 0";
            $request = $this->select($sql, [":dni" => $dni]);
            return $request;
        }

        public function selectProductoDoc(string $codigo) {
            $sql = "SELECT id_producto, codigo, nombre_producto, precio_venta, cantidad 
                    FROM productos 
                    WHERE codigo = :cod AND producto_estado != 0";
            return $this->select($sql, [":cod" => $codigo]);
        }
    }
?>
