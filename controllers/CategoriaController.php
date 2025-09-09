<?php
namespace controllers;
use helpers\Utils;
use models\Categoria;
class CategoriaController
{
    public function index()
    {
        Utils::isAdmin();
        $categorias = new Categoria()->getAll();
        require_once 'views/categories/index.php';
    }

    public function create()
    {
        Utils::isAdmin();
        require_once 'views/categories/create.php';
    }
    public function save()
    {
        Utils::isAdmin();
        if (isset($_GET) && isset($_GET['name'])) {
            $categoria = new Categoria($_GET['name']);
            $save = $categoria->save();
            $_SESSION['CategoriaSave'] = $save ? 'Categoria guardada con exito' : 'No se ha podido guardar la categoria';
        }
        header('Location:' . base_url . 'categoria/index');
    }

    public function delete()
    {
        if (isset($_GET) && isset($_GET['catId'])) {
            $categoria = new Categoria(id: $_GET['catId']);
            $resultado = $categoria->delete();
            $_SESSION['catDel'] = $resultado ? 'Se ha eliminado la categoria con exito' : 'Ha ocurrido algun problema, no se pudo eliminar la categoria';

        } else {
            $_SESSION['catDel'] = 'Ha ocurrido algun problema, no se pudo eliminar la categoria';
        }
        header('Location:' . base_url . 'categoria/index');
    }
}