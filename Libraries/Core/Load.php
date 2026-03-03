<?php
    $controller = ucwords($controller);
    $controllerFile = "Controllers/".$controller.".php";
    if(file_exists($controllerFile))
    {
        require_once($controllerFile);
        $controller = new $controller();
        if(method_exists($controller, $method))
		{
			$controller->{$method}($params);
		}else{
            // EL METODO NO EXISTE
            require_once("Controllers/Errors.php");
        }
    }else{
        // EL CONTROLADOR NO EXISTE
        require_once("Controllers/Errors.php");
    }
?>