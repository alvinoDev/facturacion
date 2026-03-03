<?php
class Cajas extends Controllers {
    public function __construct() {
        parent::__construct();
        getSessionAndPermisos();
    }

    public function cajas() {
        $data['page_tag'] = "Cajas";
        $data['page_title'] = "Cajas del Sistema";
        $data['page_description'] = "Sistema de Gestión de Cajas";
        $data['page_functions_js'] = "fn_cajas.js";
        $this->views->getView($this, "cajas", $data);
    }

    public function getCajas() {
        $arrData = $this->model->getAllCajas();
        for ($i=0; $i < count($arrData); $i++) {
            $btnEdit = '<button class="btn btn-primary btn-sm" onClick="fntEditCaja('.$arrData[$i]['id_caja'].')" title="Editar"><i class="fas fa-pencil-alt"></i></button>';

            $btnDelete = ($arrData[$i]['caja_estado'] == 1) 
                ? '<button class="btn btn-danger btn-sm" onClick="fntToggleCaja('.$arrData[$i]['id_caja'].', 1)" title="Desactivar"><i class="far fa-trash-alt"></i></button>'
                : '<button class="btn btn-success btn-sm" onClick="fntToggleCaja('.$arrData[$i]['id_caja'].', 0)" title="Restaurar"><i class="fas fa-trash-restore"></i></button>';

            $arrData[$i]['options'] = '<div class="text-center">'.$btnEdit.' '.$btnDelete.'</div>';

            $arrData[$i]['caja_estado'] = $arrData[$i]['caja_estado'] == 1 
                ? '<span class="badge badge-success">Activo</span>' 
                : '<span class="badge badge-danger">Inactivo</span>';
        }
        echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function getCaja(int $id) {
        $id_caja = intval($id);
        if($id_caja > 0) {
            $arrData = $this->model->getCaja($id_caja);
            if(empty($arrData)) {
                echo json_encode(['status' => false, 'msg' => 'Datos no encontrados.'], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(['status' => true, 'data' => $arrData], JSON_UNESCAPED_UNICODE);
            }
        }
        die();
    }

    public function setCaja() {
        if($_POST) {
            $idCaja = intval($_POST['id_caja']);
            $strCaja = strClean($_POST['txtCaja']);

            if($idCaja == 0) {
                $request = $this->model->insertCaja($strCaja);
                $option = 1;
            } else {
                $request = $this->model->updateCaja($idCaja, $strCaja);
                $option = 2;
            }

            if($request > 0) {
                $msg = ($option == 1) ? 'Caja guardada.' : 'Caja actualizada.';
                echo json_encode(['status' => true, 'msg' => $msg], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(['status' => false, 'msg' => 'Error al procesar.'], JSON_UNESCAPED_UNICODE);
            }
        }
        die();
    }

    public function updateStatus(int $id) {
        $idCaja = intval($id);
        if ($idCaja > 0) {
            $cajaData = $this->model->getCaja($idCaja);
            
            // Invertimos el estado: si es 1 pasa a 0, si es 0 pasa a 1
            $nuevoEstado = ($cajaData['caja_estado'] == 1) ? 0 : 1;
            $mensaje = ($nuevoEstado == 1) ? 'restaurado' : 'desactivado';

            $request = $this->model->updateStatus($idCaja, $nuevoEstado);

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