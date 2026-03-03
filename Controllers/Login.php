<?php
    class Login extends Controllers
    {
        public function __construct()
        {
            parent::__construct();
        }

        public function login()
        {
            $data['page_tag'] = "Login - FACTU.BO";
            $data['page_title'] = "Login";
            $data['page_name'] = "login";
            $data['page_description'] = "Pagina de Login - FACTU.BO";
            $data['page_functions_js'] = "fn_login.js";
            $this->views->getView($this,"login",$data);
        }

        public function authenticate() {
            if ($_POST) {
                $errors = [];
                
                if (empty($_POST['txt_nick'])) $errors['txt_nick'] = "El usuario es requerido";
                if (empty($_POST['txt_clave'])) $errors['txt_clave'] = "La contraseña es requerida";

                if (!empty($errors)) {
                    echo json_encode(['status' => false, 'errors' => $errors]);
                    die();
                }

                $strNick = strtolower(strClean($_POST['txt_nick']));
                $strClave = hash("SHA256", $_POST['txt_clave']);

                $requestUser = $this->model->getUserByCredentials($strNick, $strClave);

                if (empty($requestUser)) {
                    echo json_encode(['status' => false, 'msg' => 'Usuario o contraseña incorrectos.']);
                } else {
                    if($requestUser['usuario_estado'] == 1) {

                        session_start();
                        $_SESSION['id_usuario'] = $requestUser['id_usuario'];
                        $_SESSION['login'] = true;
                        $_SESSION['timeout'] = true;
                        $_SESSION['inicio'] = time();

                        // Obtner datos del usuario
                        $arrData = $this->model->getUserById($_SESSION['id_usuario']);
                        $_SESSION['userData'] = $arrData;

                        echo json_encode(['status' => true, 'page' => '/dashboard']);
                    } else {
                        echo json_encode(['status' => false, 'msg' => 'El usuario se encuentra inactivo.']);
                    }
                }
                die();
            }
        }

        public function logout() {
            session_start();
            session_unset(); // Libera todas las variables de sesión actuales
            session_destroy(); // Destruye la sesión físicamente
            
            // Redirigir al login
            header('Location: ' . base_url() . '/login');
            exit;
        }
    }
?>