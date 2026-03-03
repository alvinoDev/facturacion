<?php

    class Controllers {
        public function __construct() {
            $this->views = new Views();
            $this->loadModel();
        }

        public function loadModel() {
            $model = get_class($this) . "Model";
            $routeClass = "Models/".$model.".php"; // Models/HomeModel.php
            if(file_exists($routeClass)) {
                require_once $routeClass;
                $this->model = new $model();
            }
            // else{
            //     echo "WARNINGx: El modelo no existe";
            // }
        }
    }
?>