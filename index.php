<?php
//Controlador frontal
require_once 'Autoload.php';
if(!isset($_SESSION)){
    session_start();
}
require_once 'config/parameters.php';
require_once 'views/layout/header.php';
require_once 'views/layout/sidebar.php';

use controllers\ErrorController;


function showErrorView(){
    $error = new ErrorController();
    $error->index();
}

if(isset($_GET['controller'])){
    $nombreControlador = '\\controllers\\'.$_GET['controller'].'Controller';
}elseif(!isset($_GET['controller']) && !isset($_GET['action'])){
    $nombreControlador = '\\controllers\\'.controller_default;

}
else{
    showErrorView();
    exit();
}
if(class_exists($nombreControlador)){
    
    $controlador = new $nombreControlador();
    if(isset($_GET['action']) && method_exists($controlador, $_GET['action'])){
        $action = $_GET['action'];
        $controlador->$action();
    }elseif(!isset($_GET['controller']) && !isset($_GET['action'])){
        $default = action_default;
        $controlador->$default();
    }else{
        showErrorView();
    }
}else{
    showErrorView();
}

require_once 'views/layout/footer.php';
