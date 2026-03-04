<?php
    class ProductosModel extends Query {
        public function __construct() {
            parent::__construct();
        }

        public function getAllProductos() {
            $sql = "SELECT p.*, m.descripcion_medida, c.nombre_categoria FROM productos p
                    INNER JOIN medidas m ON m.id_medida = p.id_medida
                    INNER JOIN categorias c ON c.id_categoria = p.id_categoria ORDER BY id_producto DESC"; // WHERE producto_estado != 0 
            return $this->selectAll($sql);
        }

        public function getProducto(int $id) {
            $sql = "SELECT p.*, m.descripcion_medida, c.nombre_categoria FROM productos p
                    INNER JOIN medidas m ON m.id_medida = p.id_medida
                    INNER JOIN categorias c ON c.id_categoria = p.id_categoria
                    WHERE id_producto = :id";
            return $this->select($sql, [":id" => $id]);
        }

        public function insertProducto(string $nombre, string $codigo, float $cantidad, float $costo_compra, float $precio_venta, int $categoria, int $medida) {
            
            $sql = "SELECT * FROM productos WHERE codigo = '{$codigo}'";
            if (!empty($this->selectAll($sql))) return "exist";

            $query = "INSERT INTO productos (codigo, nombre_producto, costo_compra, precio_venta, cantidad, id_medida, id_categoria, producto_estado) VALUES (?,?,?,?,?,?,?,?)";
            
            $arrData = [$codigo, $nombre, $costo_compra, $precio_venta, $cantidad, $medida, $categoria, 1];
            return $this->insert($query, $arrData);
        }

        public function updateProducto(int $id, string $nombre, string $codigo, float $cantidad, float $costo_compra, float $precio_venta, int $categoria, int $medida) {
            $query = "UPDATE productos SET codigo=?, nombre_producto=?, costo_compra=?, precio_venta=?, cantidad=?, id_medida=?, id_categoria=?, producto_estado=? WHERE id_producto = ?";
            $arrData = [$codigo, $nombre, $costo_compra, $precio_venta, $cantidad, $medida, $categoria, 1, $id];
            return $this->update($query, $arrData);
        }

        public function updateStatusProducto(int $id, int $status) {
            $sql = "UPDATE productos SET producto_estado = ? WHERE id_producto = ?";
            $arrData = [$status, $id];
            return $this->update($sql, $arrData);
        }
    }
?>
