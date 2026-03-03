<?php
    class LoginModel extends Query
    {
        private $intIdUsuario;
        private $strNick;
        private $strEmail;
        private $strClave;
        private $strToken;

        public function __construct()
        {
            parent::__construct();
        }

        public function getUserByCredentials(string $nick, string $clave) {
            $this->strNick = $nick;
            $this->strClave = $clave;
            $sql = "SELECT * FROM usuarios WHERE nick = :nick AND clave = :clave AND usuario_estado != 0";
            $arrData = array(
                ":nick" => $this->strNick,
                ":clave" => $this->strClave
            );
            $request = $this->select($sql, $arrData);
            return $request;
        }

        public function getUserById(int $idusuario) {
            //Aqui podemos hacer un INNER JOIN con roles y permisos
            $this->intIdUsuario = $idusuario;
            $sql = "SELECT * FROM usuarios WHERE id_usuario = :id";
            $arrData = array(":id" => $this->intIdUsuario);
            $request = $this->select($sql, $arrData);
            return $request;
        }

        public function getUserByCredentialsModificacione(string $nick, string $clave) {
            $this->strNick = $nick;
            $this->strClave = $clave;
            $sql = "SELECT u.*, c.nombre FROM usuarios u
                INNER JOIN cajas c ON c.id_caja = u.id_caja 
                WHERE sesi_usuario = '$this->strNick'
                AND sesi_contrasena = '$this->strClave'
                AND sesi_estado != 0";
            $request = $this->selectAll($sql);
            return $request;
        }
    }
?>