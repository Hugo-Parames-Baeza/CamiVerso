<?php
namespace controllers;

use helpers\Utils;
use helpers\Validator;
use models\Categoria;
use models\Producto;
use RuntimeException;
class ProductoController
{
    public function index()
    {
        $productos = new Producto();
        $productosObtenidos = $productos->getRandom();
        require_once 'views/products/destacados.php';
    }
    public function listado()
    {
        if (isset($_GET) && isset($_GET['catId'])) {
            $cat = new Categoria()->getOne($_GET['catId']);
            if($cat){
                $productos = new Producto();
                $productosObtenidos = $productos->getRandom(limit:null, categoria: $_GET['catId']);
                require_once 'views/products/destacados.php';
            }else{
                new ErrorController()->index();
            }
        } else {
            $this->index();
        }
    }

    public function ver()
    {
        if (isset($_GET['id'])) {
            $productoVer = new Producto();
            $productoVer->getOne($_GET['id']);
        }
        require_once 'views/products/ver.php';
    }

    public function gestion()
    {
        Utils::isAdmin();
        $productos = new Producto()->getAll();
        require_once 'views/products/gestion.php';
    }

    public function create()
    {
        Utils::isAdmin();
        require_once 'views/products/create.php';
    }
    public function save()
    {
        Utils::isAdmin();
        define('UPLOAD_DIR', 'uploads/images/');
        if (isset($_POST) && Validator::validateProductCreation($_POST)) {
            $producto = new Producto($_POST['category'], $_POST['name'], $_POST['description'], $_POST['price'], $_POST['stock'], $_POST['offer']);
            if ($_FILES['image']['error'] == 0) {
                $filename = $_FILES['image']['name'];
                $mimetype = $_FILES['image']['type'];
                if ($mimetype == 'image/jpg' || $mimetype == 'image/jpeg' || $mimetype == 'image/png' || $mimetype == 'image/gif' || $mimetype == 'image/webp') {
                    if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0777, true) && !is_dir(UPLOAD_DIR)) {
                        throw new RuntimeException('No se pudo crear la carpeta ' . UPLOAD_DIR);
                    }
                    if (!move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_DIR . $filename)) {
                        throw new RuntimeException('No se pudo pasar la imagen a ' . UPLOAD_DIR);
                    }
                    $producto->setImagen($filename);
                }
            }
            $resultado = $producto->save(edit: isset($_GET) && isset($_GET['edit']), id: isset($_GET) && isset($_GET['id']) ? $_GET['id'] : null);
            $_SESSION['product_save'] = $resultado ? 'El producto fue guardado con exito' : 'El producto no fue guardado';
        } else {
            $_SESSION['product_save'] = 'El producto no fue guardado';
        }
        header('Location:' . base_url . 'producto/gestion');
    }

    public function delete()
    {
        Utils::isAdmin();
        if (isset($_GET) && isset($_GET['id'])) {
            $producto = new Producto();
            $producto->setId($_GET['id']);

            $result = $producto->delete();
            $_SESSION['delete_product'] = $result ? 'El producto se ha borrado con exito' : 'El producto no se ha podido borrar';
        } else {
            $_SESSION['delete_product'] = 'El producto no se ha podido borrar';
        }
        header('Location:' . base_url . 'producto/gestion');
    }

    public function edit()
    {
        if (isset($_GET) && isset($_GET['id'])) {
            $edit = true;
            $product = new Producto();
            $product->getOne($_GET['id']);
            require_once 'views/products/create.php';
        }
    }
}