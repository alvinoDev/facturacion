<?php
    class Dashboard extends Controllers{
        public function __construct()
        {
            parent::__construct();
            // Con esto proteges TODO el controlador
            getSessionAndPermisos();
            // Evita que al dar "atrás" se vea la información
            noCache();
        }

        public function dashboard()
        {
            $data['page_tag'] = "Dashboard - FACTU.BO";
            $data['page_title'] = "Dashboard";
            $data['page_name'] = "dashboard";
            $data['page_description'] = "Pagina de Dashboard - FACTU.BO";
            $data['page_functions_js'] = "functions_dashboard.js";
            $this->views->getView($this, "dashboard", $data);
        }
    }
?>