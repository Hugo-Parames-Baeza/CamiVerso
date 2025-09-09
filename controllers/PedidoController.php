<?php
namespace controllers;
use config\Connect;
use helpers\Utils;
use helpers\Validator;
use models\Pedido;
class PedidoController
{
    public function hacer()
    {
        require_once 'views/pedidos/hacer.php';
    }

    public function add()
    {
        if (isset($_SESSION['identity']) && isset($_POST) && Validator::validatePedido($_POST)) {
            $pedido = new Pedido(
                null,
                $_SESSION['identity']->id,
                $_POST['provincia'],
                $_POST['ciudad'],
                $_POST['direccion'],
                CarritoController::sumaTotal(),
                'Pendiente'
            );
            $resultado = $pedido->add();
            $_SESSION['pedido'] = $resultado ? 'Pedido realizado con exito' : 'No se ha podido realizar el pedido correctamente';
            if ($resultado) {
                CarritoController::deleteAll();
            }
        } else {
            $_SESSION['pedido'] = 'No se ha podido realizar el pedido correctamente';
        }
        header('Location:' . base_url);
    }

    public function ver()
    {
        if(!Utils::isUser()){
            $pedidos = new Pedido()->getAll();
            require_once 'views/pedidos/ver.php';
        }
    }
    public function gestion()
    {
        if(!Utils::isUser() && Utils::isAdmin()){
            $pedidos = new Pedido()->getAll(Utils::isAdmin());
            require_once 'views/pedidos/ver.php';
        }
    }
    public function detalle()
    {
        $isPedido = isset($_GET['id']);
        $pedido = $isPedido ?new Pedido()->getOne($_GET['id']):null;
        require_once 'views/pedidos/detalle.php';
    }

    public function estado(){
        if(isset($_POST['estado']) && isset($_GET['id'])){
            $cambio = new Pedido(id:$_GET['id'])->estado(Connect::getConnection()->real_escape_string($_POST['estado']));
            $_SESSION['cambio_estado'] = $cambio?'Se ha cambiado el estado del pedido con exito':'Ha habido algun erro en el cambio de estado del pedido';
        }else{
            $_SESSION['cambio_estado'] = 'Ha habido algun erro en el cambio de estado del pedido';
        }
        header('Location:'.base_url.'pedido/gestion');
    }
}