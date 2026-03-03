<?php
    class Home extends Controllers {

        public function __construct() {
            parent::__construct();
        }

        public function home($params) {
            $data['page_tag'] = "Home";
            $data['page_title'] = "Página principal - FACTU.BO";
            $data['page_name'] = "home";
            
            // $arrData = $this->model->getUsuarios();
            // if(empty($arrData))
            // {
            //     $response = array('status' => false , 'msg' => 'No hay datos para mostrar', 'data' => '');
            // }else{
            //     $response = array('status' => true , 'msg' => 'Datos encontrados.', 'data' =>  $arrData);
            // }
            // echo json_encode($response,JSON_UNESCAPED_UNICODE);

            // $data['users'] = $this->model->getUsuarios();

            $this->views->getView($this,"index",$data);
        }
    }
?>