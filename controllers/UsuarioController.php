<?php
namespace controllers;
use models\Usuario;
use helpers\Validator;
use helpers\Utils;
class UsuarioController
{
    public function register()
    {
        require_once 'views/users/registro.php';
    }

    public function saveUsuario()
    {
        if (isset($_POST) && Validator::validateRegister($_POST)) {
            $usuario = new Usuario($_POST['name'], $_POST['surname'], $_POST['email'], password_hash($_POST['password'], PASSWORD_BCRYPT, ['cost'=>4]), rol: 'user');
            $result = $usuario->save();
            $_SESSION['register'] = $result ? 'complete' : 'Ha habido algun fallo en el registro';
        } else {
            $_SESSION['register'] = 'Ha habido algun fallo en el registro';
        }
        if($result){
            $this->login();
            header('Location:' .base_url.'producto/index');
        }else{
            header('Location:' .base_url.'usuario/register');
        }
    }

    public function login()
    {
        if (isset($_POST) && Validator::validateLogin($_POST)) {
            $usuario = new Usuario(null, null, $_POST['email'], $_POST['password']);
            $result = $usuario->login();
            if ($result) {
                $_SESSION['identity'] = $result;
            } else {
                $_SESSION['error_login'] = 'Ha habido un fallo en el inicio de sesion';
            }

            if ($result->rol == 'admin') {
                $_SESSION['admin'] = true;
            }
        } else {
            $_SESSION['error_login'] = 'Ha habido un fallo en el inicio de sesion';
        }
        header('Location:' . base_url . 'producto/index');
    }
    public function logOut()
    {
        Utils::deleteSession('identity');
        Utils::deleteSession('admin');
        header('Location:' . base_url . 'producto/index');
    }
}
