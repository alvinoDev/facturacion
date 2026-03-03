<?php
    class Usuarios extends Controllers {

        public function __construct() {
            parent::__construct();
            // Con esto proteges TODO el controlador
            getSessionAndPermisos();
            // Evita que al dar "atrás" se vea la información
            noCache();
        }

        public function usuarios() {
			$data['page_tag'] = "Usuarios";
			$data['page_title'] = "Usuarios del Sistema";
			$data['page_name'] = "Usuarios";
            $data['page_description'] = "Sistema de Gestión de Usuarios";
            $data['page_functions_js'] = "fn_usuarios.js";

            $this->views->getView($this,"usuarios",$data);
        }

        public function getUsuario(int $id) {
            $idUsuario = intval($id);
            if ($idUsuario > 0) {
                $arrData = $this->model->getUsuario($idUsuario);
                if (empty($arrData)) {
                    echo json_encode(['status' => false, 'msg' => 'Datos no encontrados.'], JSON_UNESCAPED_UNICODE);
                } else {
                    echo json_encode(['status' => true, 'data' => $arrData], JSON_UNESCAPED_UNICODE);
                }
            }
            die();
        }

        public function getUsuarios() {
            $arrData = $this->model->getAllUsuarios();
            for ($i = 0; $i < count($arrData); $i++) {
                $btnEdit = '<button class="btn btn-primary btn-sm" onClick="fntEditUsuario('.$arrData[$i]['id_usuario'].')" title="Editar"><i class="fas fa-pencil-alt"></i></button>';
                
                $btnDelete = ($arrData[$i]['usuario_estado'] == 1) 
                ? '<button class="btn btn-danger btn-sm" onClick="fntToggleUsuario('.$arrData[$i]['id_usuario'].', 1)" title="Desactivar"><i class="far fa-trash-alt"></i></button>'
                : '<button class="btn btn-success btn-sm" onClick="fntToggleUsuario('.$arrData[$i]['id_usuario'].', 0)" title="Restaurar"><i class="fas fa-trash-restore"></i></button>';
                
                $arrData[$i]['options'] = '<div class="text-center">'.$btnEdit.' '.$btnDelete.'</div>';
                // Formatear estado con Badges de AdminLTE
                $arrData[$i]['usuario_estado'] = $arrData[$i]['usuario_estado'] == 1 
                    ? '<span class="badge badge-success">Activo</span>' 
                    : '<span class="badge badge-danger">Inactivo</span>';
            }
            echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
            die();
        }

        public function setUsuario() {
            if ($_POST) {
                if (empty($_POST['txtNombre']) || empty($_POST['txtNick']) || empty($_POST['listCaja'])) {
                    echo json_encode(['status' => false, 'msg' => 'Datos incompletos.'], JSON_UNESCAPED_UNICODE);
                } else {
                    $idUsuario = intval($_POST['id_usuario']);
                    $strNombre = strClean($_POST['txtNombre']);
                    $strNick   = strtolower(strClean($_POST['txtNick']));
                    $idCaja    = intval($_POST['listCaja']);

                    if ($idUsuario == 0) {
                        // NUEVO: Aquí la clave SI es obligatoria
                        $option = 1;
                        $strClave = empty($_POST['txtClave']) ? hash("SHA256", "password123") : hash("SHA256", $_POST['txtClave']);
                        $request_user = $this->model->insertUsuario($strNick, $strNombre, $strClave, $idCaja);
                    } else {
                        // EDITAR: Si txtClave está vacío, no se actualiza la clave
                        $option = 2;
                        $strClave = empty($_POST['txtClave']) ? "" : hash("SHA256", $_POST['txtClave']);
                        $request_user = $this->model->updateUsuario($idUsuario, $strNick, $strNombre, $strClave, $idCaja);
                    }

                    if ($request_user > 0) {
                        $msg = ($option == 1) ? 'Usuario guardado.' : 'Usuario actualizado.';
                        echo json_encode(['status' => true, 'msg' => $msg], JSON_UNESCAPED_UNICODE);
                    } else if ($request_user == 'exist') {
                        echo json_encode(['status' => false, 'msg' => 'El Nick ya está en uso.'], JSON_UNESCAPED_UNICODE);
                    } else {
                        echo json_encode(['status' => false, 'msg' => 'Error en el proceso.'], JSON_UNESCAPED_UNICODE);
                    }
                }
            }
            die();
        }

        public function updateStatus(int $id) {
            $idUsuario = intval($id);
            if ($idUsuario > 0) {
                $userData = $this->model->getUsuario($idUsuario);
                
                // Invertimos el estado: si es 1 pasa a 0, si es 0 pasa a 1
                $nuevoEstado = ($userData['usuario_estado'] == 1) ? 0 : 1;
                $mensaje = ($nuevoEstado == 1) ? 'restaurado' : 'desactivado';

                $request = $this->model->updateStatusUsuario($idUsuario, $nuevoEstado);

                if ($request === "root") {
                    echo json_encode(['status' => false, 'msg' => 'No es posible modificar al usuario principal.'], JSON_UNESCAPED_UNICODE);
                } else if ($request) {
                    echo json_encode(['status' => true, 'msg' => "Usuario $mensaje correctamente."], JSON_UNESCAPED_UNICODE);
                } else {
                    echo json_encode(['status' => false, 'msg' => 'Error al cambiar el estado del usuario.'], JSON_UNESCAPED_UNICODE);
                }
            }
            die();
        }

        //FUNCIONES ADICIONALES

        public function getSelectCajas() {
            require_once("Models/CajasModel.php");
            $objCajas = new CajasModel();
            $arrData = $objCajas->getAllCajas();

            $htmlOptions = "<option value=''>Seleccione una caja</option>";
            if (count($arrData) > 0) {
                foreach ($arrData as $caja) {
                    $htmlOptions .= '<option value="'.$caja['id_caja'].'">'.$caja['caja'].'</option>';
                }
            }
            echo $htmlOptions;
            die();
        }
    }
?>