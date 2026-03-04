<?php
    class Productos extends Controllers {

        public function __construct() {
            parent::__construct();
            // Con esto proteges TODO el controlador
            getSessionAndPermisos();
            // Evita que al dar "atrás" se vea la información
            noCache();
        }

        public function productos() {
			$data['page_tag'] = "Productos";
			$data['page_title'] = "Productos del Sistema";
			$data['page_name'] = "Productos";
            $data['page_description'] = "Sistema de Gestión de Productos";
            $data['page_functions_js'] = "fn_productos.js";

            $this->views->getView($this,"productos",$data);
        }

        public function getProducto(int $id) {
            $idProducto = intval($id);
            if ($idProducto > 0) {
                $arrData = $this->model->getProducto($idProducto);
                if (empty($arrData)) {
                    echo json_encode(['status' => false, 'msg' => 'Datos no encontrados.'], JSON_UNESCAPED_UNICODE);
                } else {
                    echo json_encode(['status' => true, 'data' => $arrData], JSON_UNESCAPED_UNICODE);
                }
            }
            die();
        }

        public function getProductos() {
            $arrData = $this->model->getAllProductos();
            for ($i = 0; $i < count($arrData); $i++) {
                $btnEdit = '<button class="btn btn-primary btn-sm" onClick="fntEditProducto('.$arrData[$i]['id_producto'].')" title="Editar"><i class="fas fa-pencil-alt"></i></button>';
                
                $btnDelete = ($arrData[$i]['producto_estado'] == 1) 
                ? '<button class="btn btn-danger btn-sm" onClick="fntToggleProducto('.$arrData[$i]['id_producto'].', 1)" title="Desactivar"><i class="far fa-trash-alt"></i></button>'
                : '<button class="btn btn-success btn-sm" onClick="fntToggleProducto('.$arrData[$i]['id_producto'].', 0)" title="Restaurar"><i class="fas fa-trash-restore"></i></button>';
                
                $arrData[$i]['options'] = '<div class="text-center">'.$btnEdit.' '.$btnDelete.'</div>';
                // Formatear estado con Badges de AdminLTE
                $arrData[$i]['producto_estado'] = $arrData[$i]['producto_estado'] == 1 
                    ? '<span class="badge badge-success">Activo</span>' 
                    : '<span class="badge badge-danger">Inactivo</span>';
            }
            echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
            die();
        }

        public function setProducto() {
            if ($_POST) {
                if (empty($_POST['txtNombre']) || empty($_POST['txtCodigo']) || empty($_POST['numCantidad']) || empty($_POST['numCosto']) || empty($_POST['numPrecio']) || empty($_POST['listCategoria']) || empty($_POST['listMedida'])) {
                    echo json_encode(['status' => false, 'msg' => 'Datos incompletos.'], JSON_UNESCAPED_UNICODE);
                } else {
                    $idProducto = intval($_POST['id_producto']);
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

                    if ($idProducto == 0) {
                        $option = 1;
                        $request = $this->model->insertProducto($strNombre, $strCodigo, $numCantidad, $numCosto, $numPrecio, $idCategoria, $idMedida);
                    } else {
                        $option = 2;
                        $request = $this->model->updateProducto($idProducto, $strNombre, $strCodigo, $numCantidad, $numCosto, $numPrecio, $idCategoria, $idMedida);
                    }

                    if ($request > 0) {
                        $msg = ($option == 1) ? 'Producto guardado.' : 'Producto actualizado.';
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
            $idProducto = intval($id);
            if ($idProducto > 0) {
                $userData = $this->model->getProducto($idProducto);
                
                // Invertimos el estado: si es 1 pasa a 0, si es 0 pasa a 1
                $nuevoEstado = ($userData['producto_estado'] == 1) ? 0 : 1;
                $mensaje = ($nuevoEstado == 1) ? 'restaurado' : 'desactivado';

                $request = $this->model->updateStatusProducto($idProducto, $nuevoEstado);

                if ($request === "root") {
                    echo json_encode(['status' => false, 'msg' => 'No es posible modificar al producto principal.'], JSON_UNESCAPED_UNICODE);
                } else if ($request) {
                    echo json_encode(['status' => true, 'msg' => "Producto $mensaje correctamente."], JSON_UNESCAPED_UNICODE);
                } else {
                    echo json_encode(['status' => false, 'msg' => 'Error al cambiar el estado del producto.'], JSON_UNESCAPED_UNICODE);
                }
            }
            die();
        }

        //FUNCIONES ADICIONALES

        public function getSelectMedidas() {
            require_once("Models/MedidasModel.php");
            $objMedidas = new MedidasModel();
            $arrData = $objMedidas->selectMedidas(1);

            $htmlOptions = "<option value=''>Seleccione una medida</option>";
            if (count($arrData) > 0) {
                foreach ($arrData as $medida) {
                    $htmlOptions .= '<option value="'.$medida['id_medida'].'">'.$medida['descripcion_medida'].'</option>';
                }
            }
            echo $htmlOptions;
            die();
        }

        public function getSelectCategorias() {
            require_once("Models/CategoriasModel.php");
            $objCategorias = new CategoriasModel();
            $arrData = $objCategorias->selectCategorias(1);

            $htmlOptions = "<option value=''>Seleccione una categoría</option>";
            if (count($arrData) > 0) {
                foreach ($arrData as $categoria) {
                    $htmlOptions .= '<option value="'.$categoria['id_categoria'].'">'.$categoria['nombre_categoria'].'</option>';
                }
            }
            echo $htmlOptions;
            die();
        }
    }
?>