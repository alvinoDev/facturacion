<?php
    class Ventas extends Controllers {

        public function __construct() {
            parent::__construct();
            // Con esto proteges TODO el controlador
            getSessionAndPermisos();
            // Evita que al dar "atrás" se vea la información
            noCache();
        }

        public function registrar_venta() {
			$data['page_tag'] = "Registrar Venta";
			$data['page_title'] = "Registrar Venta";
			$data['page_name'] = "Ventas";
            $data['page_description'] = "Sistema de Gestión de Registro de Ventas";
            $data['page_functions_js'] = "fn_ventas.js";

            $this->views->getView($this,"registrar-venta",$data);
        }

        public function getVenta(int $id) {
            $idVenta = intval($id);
            if ($idVenta > 0) {
                $arrData = $this->model->getVenta($idVenta);
                if (empty($arrData)) {
                    echo json_encode(['status' => false, 'msg' => 'Datos no encontrados.'], JSON_UNESCAPED_UNICODE);
                } else {
                    echo json_encode(['status' => true, 'data' => $arrData], JSON_UNESCAPED_UNICODE);
                }
            }
            die();
        }

        public function getVentas() {
            $arrData = $this->model->getAllVentas();
            for ($i = 0; $i < count($arrData); $i++) {
                $btnEdit = '<button class="btn btn-primary btn-sm" onClick="fntEditVenta('.$arrData[$i]['id_venta'].')" title="Editar"><i class="fas fa-pencil-alt"></i></button>';
                
                $btnDelete = ($arrData[$i]['venta_estado'] == 1) 
                ? '<button class="btn btn-danger btn-sm" onClick="fntToggleVenta('.$arrData[$i]['id_venta'].', 1)" title="Desactivar"><i class="far fa-trash-alt"></i></button>'
                : '<button class="btn btn-success btn-sm" onClick="fntToggleVenta('.$arrData[$i]['id_venta'].', 0)" title="Restaurar"><i class="fas fa-trash-restore"></i></button>';
                
                $arrData[$i]['options'] = '<div class="text-center">'.$btnEdit.' '.$btnDelete.'</div>';
                // Formatear estado con Badges de AdminLTE
                $arrData[$i]['venta_estado'] = $arrData[$i]['venta_estado'] == 1 
                    ? '<span class="badge badge-success">Activo</span>' 
                    : '<span class="badge badge-danger">Inactivo</span>';
            }
            echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
            die();
        }

        public function setVenta() {
            if ($_POST) {
                if (empty($_POST['txtNombre']) || empty($_POST['txtCodigo']) || empty($_POST['numCantidad']) || empty($_POST['numCosto']) || empty($_POST['numPrecio']) || empty($_POST['listCategoria']) || empty($_POST['listMedida'])) {
                    echo json_encode(['status' => false, 'msg' => 'Datos incompletos.'], JSON_UNESCAPED_UNICODE);
                } else {
                    $idVenta = intval($_POST['id_venta']);
                    $strNombre = strClean($_POST['txtNombre']);
                    $strCodigo   = strtolower(strClean($_POST['txtCodigo']));
                    $numCantidad = floatval($_POST['numCantidad']);
                    $numCosto = floatval($_POST['numCosto']);
                    // Si la BDs usa la coma (,) como separador decimal en lugar del punto (.) por configuración regional:
                    // $numCosto = str_replace(',', '.', $_POST['numCosto']);
                    // $numCosto = floatval($numCosto);
                    $numPrecio = floatval($_POST['numPrecio']);
                    $idCategoria = intval($_POST['listCategoria']);
                    $idMedida    = intval($_POST['listMedida']);

                    if ($idVenta == 0) {
                        $option = 1;
                        $request = $this->model->insertVenta($strNombre, $strCodigo, $numCantidad, $numCosto, $numPrecio, $idCategoria, $idMedida);
                    } else {
                        $option = 2;
                        $request = $this->model->updateVenta($idVenta, $strNombre, $strCodigo, $numCantidad, $numCosto, $numPrecio, $idCategoria, $idMedida);
                    }

                    if ($request > 0) {
                        $msg = ($option == 1) ? 'Venta guardado.' : 'Venta actualizado.';
                        echo json_encode(['status' => true, 'msg' => $msg], JSON_UNESCAPED_UNICODE);
                    } else if ($request == 'exist') {
                        echo json_encode(['status' => false, 'msg' => 'El Código ya está en uso.'], JSON_UNESCAPED_UNICODE);
                    } else {
                        echo json_encode(['status' => false, 'msg' => 'Error en el proceso.'], JSON_UNESCAPED_UNICODE);
                    }
                }
            }
            die();
        }

        public function updateStatus(int $id) {
            $idVenta = intval($id);
            if ($idVenta > 0) {
                $userData = $this->model->getVenta($idVenta);
                
                // Invertimos el estado: si es 1 pasa a 0, si es 0 pasa a 1
                $nuevoEstado = ($userData['venta_estado'] == 1) ? 0 : 1;
                $mensaje = ($nuevoEstado == 1) ? 'restaurado' : 'desactivado';

                $request = $this->model->updateStatusVenta($idVenta, $nuevoEstado);

                if ($request === "root") {
                    echo json_encode(['status' => false, 'msg' => 'No es posible modificar al venta principal.'], JSON_UNESCAPED_UNICODE);
                } else if ($request) {
                    echo json_encode(['status' => true, 'msg' => "Venta $mensaje correctamente."], JSON_UNESCAPED_UNICODE);
                } else {
                    echo json_encode(['status' => false, 'msg' => 'Error al cambiar el estado del venta.'], JSON_UNESCAPED_UNICODE);
                }
            }
            die();
        }

        //FUNCIONES ADICIONALES

        // Método para buscar cliente
        public function buscarCliente(string $dni) {
            $strDni = strClean($dni);
            if ($strDni != "") {
                $arrData = $this->model->selectClienteDoc($strDni);
                if (empty($arrData)) {
                    echo json_encode(['status' => false, 'msg' => 'Cliente no encontrado.'], JSON_UNESCAPED_UNICODE);
                } else {
                    echo json_encode(['status' => true, 'data' => $arrData], JSON_UNESCAPED_UNICODE);
                }
            }
            die();
        }

        // Método para buscar producto
        public function buscarProducto(string $codigo) {
            $strCod = strClean($codigo);
            if ($strCod != "") {
                $arrData = $this->model->selectProductoDoc($strCod);
                if (empty($arrData)) {
                    echo json_encode(['status' => false, 'msg' => 'Producto no encontrado.'], JSON_UNESCAPED_UNICODE);
                } else {
                    echo json_encode(['status' => true, 'data' => $arrData], JSON_UNESCAPED_UNICODE);
                }
            }
            die();
        }
    }
?>