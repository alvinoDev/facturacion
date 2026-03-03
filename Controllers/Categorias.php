<?php
class Categorias extends Controllers {
    public function __construct() {
        parent::__construct();
        getSessionAndPermisos();
    }

    public function categorias() {
        $data['page_tag'] = "Categorías";
        $data['page_title'] = "Categorías de Productos";
        $data['page_description'] = "Sistema de Gestión de Categorías";
        $data['page_functions_js'] = "fn_categorias.js";
        $this->views->getView($this, "categorias", $data);
    }

    public function getCategorias() {
        $arrData = $this->model->selectCategorias();
        for ($i=0; $i < count($arrData); $i++) {
            $btnEdit = '<button class="btn btn-primary btn-sm" onClick="fntEditCategoria('.$arrData[$i]['id_categoria'].')" title="Editar"><i class="fas fa-pencil-alt"></i></button>';
            $btnDelete = ($arrData[$i]['categoria_estado'] == 1) 
                ? '<button class="btn btn-danger btn-sm" onClick="fntToggleCategoria('.$arrData[$i]['id_categoria'].', 1)" title="Desactivar"><i class="far fa-trash-alt"></i></button>'
                : '<button class="btn btn-success btn-sm" onClick="fntToggleCategoria('.$arrData[$i]['id_categoria'].', 0)" title="Restaurar"><i class="fas fa-trash-restore"></i></button>';
            
            $arrData[$i]['options'] = '<div class="text-center">'.$btnEdit.' '.$btnDelete.'</div>';

            $arrData[$i]['categoria_estado'] = $arrData[$i]['categoria_estado'] == 1 
                ? '<span class="badge badge-success">Activo</span>' 
                : '<span class="badge badge-danger">Inactivo</span>';
        }
        echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
        die();
    }

    
    public function getCategoria(int $id) {
        $id_categoria = intval($id);
        if($id_categoria > 0) {
            $arrData = $this->model->getCategoria($id_categoria);
            if(empty($arrData)) {
                echo json_encode(['status' => false, 'msg' => 'Datos no encontrados.'], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(['status' => true, 'data' => $arrData], JSON_UNESCAPED_UNICODE);
            }
        }
        die();
    }

    public function setCategoria() {
        if($_POST) {
            $idCat = intval($_POST['id_categoria']);
            $strNombre = strClean($_POST['txtNombre']);
            $intCodigo = intval($_POST['txtCodigo']);

            if($idCat == 0) {
                $request = $this->model->insertCategoria($strNombre, $intCodigo);
                $option = 1;
            } else {
                $request = $this->model->updateCategoria($idCat, $strNombre, $intCodigo);
                $option = 2;
            }

            if($request > 0) {
                $msg = ($option == 1) ? 'Categoría guardada.' : 'Categoría actualizada.';
                echo json_encode(['status' => true, 'msg' => $msg], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(['status' => false, 'msg' => 'Error al procesar la categoría.'], JSON_UNESCAPED_UNICODE);
            }
        }
        die();
    }

    public function updateStatus(int $id) {
        $idCategoria = intval($id);
        if ($idCategoria > 0) {
            $categoriaData = $this->model->getCategoria($idCategoria);
            
            // Invertimos el estado: si es 1 pasa a 0, si es 0 pasa a 1
            $nuevoEstado = ($categoriaData['categoria_estado'] == 1) ? 0 : 1;
            $mensaje = ($nuevoEstado == 1) ? 'restaurado' : 'desactivado';

            $request = $this->model->updateStatus($idCategoria, $nuevoEstado);
            // if($request === "has_products") {
            //     echo json_encode(['status' => false, 'msg' => 'No se puede cambiar el estado. La categoría tiene productos asociados.'], JSON_UNESCAPED_UNICODE);
            // }
            if ($request) {
                echo json_encode(['status' => true, 'msg' => "Registro $mensaje correctamente."], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(['status' => false, 'msg' => 'Error al cambiar el estado del registro.'], JSON_UNESCAPED_UNICODE);
            }
        }
        die();
    }
}
?>