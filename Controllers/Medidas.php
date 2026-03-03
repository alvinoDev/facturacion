<?php
class Medidas extends Controllers {
    public function __construct() {
        parent::__construct();
        getSessionAndPermisos();
        noCache();
    }

    public function medidas() {
        $data['page_tag'] = "Medidas";
        $data['page_title'] = "Medidas de Productos";
        $data['page_description'] = "Sistema de Gestión de Medidas";
        $data['page_functions_js'] = "fn_medidas.js";
        $this->views->getView($this, "medidas", $data);
    }

    public function getMedidas() {
        $arrData = $this->model->selectMedidas();
        for ($i=0; $i < count($arrData); $i++) {
            $btnEdit = '<button class="btn btn-primary btn-sm" onClick="fntEditMedida('.$arrData[$i]['id_medida'].')" title="Editar"><i class="fas fa-pencil-alt"></i></button>';
            $btnDelete = ($arrData[$i]['medida_estado'] == 1) 
                ? '<button class="btn btn-danger btn-sm" onClick="fntToggleMedida('.$arrData[$i]['id_medida'].', 1)" title="Desactivar"><i class="far fa-trash-alt"></i></button>'
                : '<button class="btn btn-success btn-sm" onClick="fntToggleMedida('.$arrData[$i]['id_medida'].', 0)" title="Restaurar"><i class="fas fa-trash-restore"></i></button>';
            
            $arrData[$i]['options'] = '<div class="text-center">'.$btnEdit.' '.$btnDelete.'</div>';

            $arrData[$i]['medida_estado'] = $arrData[$i]['medida_estado'] == 1 
                ? '<span class="badge badge-success">Activo</span>' 
                : '<span class="badge badge-danger">Inactivo</span>';
        }
        echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
        die();
    }

    
    public function getMedida(int $id) {
        $id_medida = intval($id);
        if($id_medida > 0) {
            $arrData = $this->model->getMedida($id_medida);
            if(empty($arrData)) {
                echo json_encode(['status' => false, 'msg' => 'Datos no encontrados.'], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(['status' => true, 'data' => $arrData], JSON_UNESCAPED_UNICODE);
            }
        }
        die();
    }

    public function setMedida() {
        if($_POST) {
            if(empty($_POST['txtMedida']) || empty($_POST['txtAbreviatura']) || empty($_POST['txtCodigo'])) {
                echo json_encode(['status' => false, 'msg' => 'Datos incompletos.'], JSON_UNESCAPED_UNICODE);
            }else {
                $idMedida = intval($_POST['id_medida']);
                $strMedida = strClean($_POST['txtMedida']);
                $strAbreviatura = strClean($_POST['txtAbreviatura']);
                $intCodigo = intval($_POST['txtCodigo']);

                if($idMedida == 0) {
                    $request = $this->model->insertMedida($strMedida, $strAbreviatura, $intCodigo);
                    $option = 1;
                } else {
                    $request = $this->model->updateMedida($idMedida, $strMedida, $strAbreviatura, $intCodigo);
                    $option = 2;
                }

                if($request > 0) {
                    $msg = ($option == 1) ? 'Medida guardada.' : 'Medida actualizada.';
                    echo json_encode(['status' => true, 'msg' => $msg], JSON_UNESCAPED_UNICODE);
                } else {
                    echo json_encode(['status' => false, 'msg' => 'Error al procesar la medida.'], JSON_UNESCAPED_UNICODE);
                }
            }
            
        }
        die();
    }

    public function updateStatus(int $id) {
        $idMedida = intval($id);
        if ($idMedida > 0) {
            $medidaData = $this->model->getMedida($idMedida);
            
            // Invertimos el estado: si es 1 pasa a 0, si es 0 pasa a 1
            $nuevoEstado = ($medidaData['medida_estado'] == 1) ? 0 : 1;
            $mensaje = ($nuevoEstado == 1) ? 'restaurado' : 'desactivado';

            $request = $this->model->updateStatus($idMedida, $nuevoEstado);
            // if($request === "has_products") {
            //     echo json_encode(['status' => false, 'msg' => 'No se puede cambiar el estado. La medida tiene productos asociados.'], JSON_UNESCAPED_UNICODE);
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