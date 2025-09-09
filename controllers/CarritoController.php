<?php
namespace controllers;
use helpers\Utils;
use models\Producto;
class CarritoController
{
    public function index()
    {
        require_once 'views/cart/ver.php';
    }

    public function add()
    {
        if(empty($_SESSION['carrito'])){
            $_SESSION['carrito'] = array();
        }
        if (isset($_GET['id'])) {
            $producto = new Producto();
            $producto->getOne($_GET['id']);
            $this->addElement($producto);
        }
        $this->redireccion();
    }
    public function delete()
    {
        if(isset($_GET['id'])){
            $producto = new Producto();
            $producto->getOne($_GET['id']);
            $_SESSION['carrito'] = array_filter($_SESSION['carrito'], fn($n)=>$n['producto']!=$producto);
        }
        $this->redireccion();
    }

    public function remove(){
        if(isset($_GET['id'])){
            $producto = new Producto();
            $producto->getOne($_GET['id']);
            if($_SESSION['carrito'][$this->comprobarRepetido($producto)]['unidades']-- <= 1){
                unset($_SESSION['carrito'][$this->comprobarRepetido($producto)]);
                $_SESSION['carrito'] = array_values($_SESSION['carrito']);
            }
        }
        $this->redireccion();
    }

    public static function deleteAll()
    {
        unset($_SESSION['carrito']);
        header('Location:' . base_url . 'carrito/index');
    }
    
    private function addElement($producto)
    {
        if (is_object($producto)) {
            $repetido = $this->comprobarRepetido($producto);
            if (is_numeric($repetido)) {
                $_SESSION['carrito'][$repetido]['unidades']++;
            }else {
                $_SESSION['carrito'][] = array(
                    'producto' => $producto,
                    'unidades' => 1
                );
            }
            $_SESSION['add'] = 'Se ha agregado el producto al carrito';
        }else{
            $_SESSION['add'] = 'No se pudo agregar el producto al carrito';
        }
    }
    
    private function comprobarRepetido($producto)
    {
        return array_search($producto, array_column($_SESSION['carrito'], 'producto'));
    }

    public static function unidadesCarrito(){
        if(isset($_SESSION['carrito']) && count($_SESSION['carrito'])>0){
            return array_reduce($_SESSION['carrito'], fn($acc, $n)=>$acc+$n['unidades'],0);
        }else{
            return false;
        }
    }
    
    public static function sumaTotal(){
        if(isset($_SESSION['carrito']) && count($_SESSION['carrito'])>0){
            return array_reduce($_SESSION['carrito'], fn($acc, $n)=>$acc+($n['unidades']*Utils::calculatePrice($n['producto']->getPrecio(), $n['producto']->getOferta())), 0);
        }else{
            return false;
        }

    }
    private function redireccion(){
        switch($_GET['lugar']){
            case 'ver':
                header('Location:' . base_url . 'producto/ver?id='.$_GET['id']);
                break;
            case 'cat':
                header('Location:' . base_url . 'producto/ver?id='.$_GET['id']);
                break;
            case 'carrito':
                header('Location:' . base_url .'carrito/index' );
                break;
            default:
            header('Location:' . base_url );
        }
    }
    
}