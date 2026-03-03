<?php

class Clientes extends Controllers {
    public function __construct() {
        parent::__construct();
        getSessionAndPermisos();
        noCache();
    }

    public function clientes() {
        $data['page_tag'] = "Clientes";
        $data['page_title'] = "Gestión de Clientes";
        $data['page_name'] = "Clientes";
        $data['page_description'] = "Sistema de Gestión de Clientes";
        $data['page_functions_js'] = "fn_clientes.js";
        $this->views->getView($this, "clientes", $data);
    }

    public function getClientes() {
        $arrData = $this->model->getAllClientes();
        for ($i=0; $i < count($arrData); $i++) {
            $btnEdit = '<button class="btn btn-primary btn-sm" onClick="fntEditCliente('.$arrData[$i]['id_cliente'].')" title="Editar"><i class="fas fa-pencil-alt"></i></button>';

            $btnDelete = ($arrData[$i]['cliente_estado'] == 1) 
                ? '<button class="btn btn-danger btn-sm" onClick="fntToggleCliente('.$arrData[$i]['id_cliente'].', 1)" title="Desactivar"><i class="far fa-trash-alt"></i></button>'
                : '<button class="btn btn-success btn-sm" onClick="fntToggleCliente('.$arrData[$i]['id_cliente'].', 0)" title="Restaurar"><i class="fas fa-trash-restore"></i></button>';
            
            $arrData[$i]['options'] = '<div class="text-center">'.$btnEdit.' '.$btnDelete.'</div>';
            $arrData[$i]['cliente_estado'] = $arrData[$i]['cliente_estado'] == 1 
                ? '<span class="badge badge-success">Activo</span>' 
                : '<span class="badge badge-danger">Inactivo</span>';
        }
        echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function setCliente() {
        if($_POST) {
            if(empty($_POST['txtDocumento']) || empty($_POST['txtRazonSocial']) || empty($_POST['sltTipoDocumento'])) {
                echo json_encode(['status' => false, 'msg' => 'Datos obligatorios incompletos.'], JSON_UNESCAPED_UNICODE);
            } else {
                $idCliente = intval($_POST['id_cliente']);
                $strDocumento = strClean($_POST['txtDocumento']);
                $strComplemento = strClean($_POST['txtComplemento']);
                $idTipoDocumento = intval($_POST['sltTipoDocumento']);
                $strRazonSocial = strClean($_POST['txtRazonSocial']);
                $strEmail = strtolower(strClean($_POST['txtEmail']));

                if($idCliente == 0) {
                    $request = $this->model->insertCliente($strDocumento, $strComplemento, $idTipoDocumento, $strRazonSocial, $strEmail);
                    $option = 1;
                } else {
                    $request = $this->model->updateCliente($idCliente, $strDocumento, $strComplemento, $idTipoDocumento, $strRazonSocial, $strEmail);
                    $option = 2;
                }

                if($request > 0) {
                    $msg = ($option == 1) ? 'Cliente registrado.' : 'Cliente actualizado.';
                    echo json_encode(['status' => true, 'msg' => $msg], JSON_UNESCAPED_UNICODE);
                } else if($request == 'exist') {
                    echo json_encode(['status' => false, 'msg' => 'El documento ya existe.'], JSON_UNESCAPED_UNICODE);
                } else {
                    echo json_encode(['status' => false, 'msg' => 'No se pudo almacenar los datos.'], JSON_UNESCAPED_UNICODE);
                }
            }
        }
        die();
    }

    public function getCliente(int $id) {
        $id_cliente = intval($id);
        if($id_cliente > 0) {
            $arrData = $this->model->getCliente($id_cliente);
            if(empty($arrData)) {
                echo json_encode(['status' => false, 'msg' => 'Datos no encontrados.'], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(['status' => true, 'data' => $arrData], JSON_UNESCAPED_UNICODE);
            }
        }
        die();
    }

    public function updateStatus(int $id) {
        $idCliente = intval($id);
        if ($idCliente > 0) {
            $clienteData = $this->model->getCliente($idCliente);
            
            // Invertimos el estado: si es 1 pasa a 0, si es 0 pasa a 1
            $nuevoEstado = ($clienteData['cliente_estado'] == 1) ? 0 : 1;
            $mensaje = ($nuevoEstado == 1) ? 'restaurado' : 'desactivado';

            $request = $this->model->updateStatus($idCliente, $nuevoEstado);

            if ($request) {
                echo json_encode(['status' => true, 'msg' => "Registro $mensaje correctamente."], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode(['status' => false, 'msg' => 'Error al cambiar el estado del registro.'], JSON_UNESCAPED_UNICODE);
            }
        }
        die();
    }

    //FUNCIONES ADICIONALES

    //OBTENER TIPO DOCUMENTO
    public function getSelectTipoDocumento() {
        require_once("Models/TiposDocumentoModel.php");
        $objTiposDocumento = new TiposDocumentoModel();
        $arrData = $objTiposDocumento->getAllTiposDocumento();

        $htmlOptions = "<option value=''>Seleccione un tipo de documento</option>";
        if (count($arrData) > 0) {
            foreach ($arrData as $tipo) {
                $htmlOptions .= '<option value="'.$tipo['id_tipodocumento'].'">'.$tipo['tipo_documento'].'</option>';
            }
        }
        echo $htmlOptions;
        die();
    }
}
?>