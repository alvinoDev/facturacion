<?php
    // Retorna la URL del proyecto
    function base_url() {
        return  BASE_URL;
    }

    // Retorna la URL de los archivos de media
    function media() {
        return  BASE_URL."/Assets";
    }

    // Incluye el componente Header
    function headerAdmin($data="") {
        $view_header = "Views/Template/headerAdmin.php";
        require_once $view_header;
    }

    // Incluye el componente Footer
    function footerAdmin($data="") {
        $view_footer = "Views/Template/footerAdmin.php";
        require_once $view_footer;
    }

    // Inlcuye los Modales
    function getModal(string $nameModal, $data) {
        $view_modal = "Views/Template/Modals/{$nameModal}.php";
        require_once $view_modal;
    }

    // Muestra informacion Formateada
    function dep($data) {
        $format = print_r('<pre>');
        $format .= print_r($data);
        $format .= print_r('</pre>');
        return $data;
    }

    // INICIA LA SESION Y VERIFICA EL TIEMPO DE EXPIRACION
    function sessionStart() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        $inactive = 15120; // Aprox 4 horas
        if (isset($_SESSION['timeout'])) {
            $session_in = time() - $_SESSION['inicio'];
            if ($session_in > $inactive) {
                // Es mejor destruir la sesión antes de redirigir
                session_unset();
                session_destroy();
                header('Location: ' . base_url() . '/login');
                exit;
            }
        }
    }

    //FUNCION PARA PROTEGER RUTAS: Si no hay login, rebota al usuario
    function getSessionAndPermisos() {
        sessionStart();
        if (empty($_SESSION['login'])) {
            header('Location: ' . base_url() . '/login');
            exit;
        }
    }

    // Evita que el navegador guarde en caché páginas protegidas
    function noCache() {
        header("Expires: Tue, 01 Jan 2000 00:00:00 GMT");
        header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
    }


    // LIMPIAR CARACTERES ESPECIALES
    function strClean($strCadena) {
        $string = preg_replace(['/\s+/','/^\s|\s$/'],[' ',''], $strCadena);
        $string = trim($string); //Elimina espacios en blanco al inicio y al final
        $string = stripslashes($string); // Elimina las \ invertidas
        $string = str_ireplace("<script>","",$string);
        $string = str_ireplace("</script>","",$string);
        $string = str_ireplace("<script src>","",$string);
        $string = str_ireplace("<script type=>","",$string);
        $string = str_ireplace("SELECT * FROM","",$string);
        $string = str_ireplace("DELETE FROM","",$string);
        $string = str_ireplace("INSERT INTO","",$string);
        $string = str_ireplace("SELECT COUNT(*) FROM","",$string);
        $string = str_ireplace("DROP TABLE","",$string);
        $string = str_ireplace("OR '1'='1","",$string);
        $string = str_ireplace('OR "1"="1"',"",$string);
        $string = str_ireplace('OR ´1´=´1´',"",$string);
        $string = str_ireplace("is NULL; --","",$string);
        $string = str_ireplace("is NULL; --","",$string);
        $string = str_ireplace("LIKE '","",$string);
        $string = str_ireplace('LIKE "',"",$string);
        $string = str_ireplace("LIKE ´","",$string);
        $string = str_ireplace("OR 'a'='a","",$string);
        $string = str_ireplace('OR "a"="a',"",$string);
        $string = str_ireplace("OR ´a´=´a","",$string);
        $string = str_ireplace("OR ´a´=´a","",$string);
        $string = str_ireplace("--","",$string);
        $string = str_ireplace("^","",$string);
        $string = str_ireplace("[","",$string);
        $string = str_ireplace("]","",$string);
        $string = str_ireplace("==","",$string);
        return $string;
    }

?>