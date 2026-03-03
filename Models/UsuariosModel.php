<?php
    class UsuariosModel extends Query {
        public function __construct() {
            parent::__construct();
        }

        public function getAllUsuarios() {
            $sql = "SELECT u.id_usuario, u.nick, u.nombre, u.usuario_estado, c.caja FROM usuarios u
                    INNER JOIN cajas c ON c.id_caja = u.id_caja ORDER BY id_usuario DESC"; // WHERE usuario_estado != 0 
            return $this->selectAll($sql);
        }

        public function getUsuario(int $id) {
            $sql = "SELECT id_usuario, nick, nombre, id_caja, usuario_estado 
                    FROM usuarios 
                    WHERE id_usuario = :id";
            return $this->select($sql, [":id" => $id]);
        }

        public function insertUsuario(string $nick, string $nombre, string $clave, int $caja) {
            $sql = "SELECT * FROM usuarios WHERE nick = '{$nick}'";
            if (!empty($this->selectAll($sql))) return "exist";

            $query = "INSERT INTO usuarios (nick, nombre, clave, id_caja, usuario_estado) VALUES (?,?,?,?,?)";
            $arrData = [$nick, $nombre, $clave, $caja, 1];
            return $this->insert($query, $arrData);
        }

        public function updateUsuario(int $id, string $nick, string $nombre, string $clave, int $caja) {
            // Validar si el nick ya existe en OTRO ID
            $sql = "SELECT * FROM usuarios WHERE nick = '{$nick}' AND id_usuario != $id";
            if (!empty($this->selectAll($sql))) return "exist";

            if ($clave != "") {
                $query = "UPDATE usuarios SET nick=?, nombre=?, clave=?, id_caja=? WHERE id_usuario = ?";
                $arrData = [$nick, $nombre, $clave, $caja, $id];
            } else {
                $query = "UPDATE usuarios SET nick=?, nombre=?, id_caja=? WHERE id_usuario = ?";
                $arrData = [$nick, $nombre, $caja, $id];
            }
            return $this->update($query, $arrData);
        }

        public function updateStatusUsuario(int $id, int $status) {
            if ($id == 1) { return "root"; } // Protección para el admin principal
            
            $sql = "UPDATE usuarios SET usuario_estado = ? WHERE id_usuario = ?";
            $arrData = [$status, $id];
            return $this->update($sql, $arrData);
        }
    }
?>
