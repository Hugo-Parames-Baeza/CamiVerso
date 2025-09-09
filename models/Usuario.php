<?php
namespace models;
use config\Connect;
use mysqli_sql_exception;
class Usuario
{
    private static $db;
    private $id;
    private $nombre;
    private $apellidos;
    private $email;
    private $password;
    private $rol;
    private $imagen;

    public function __construct($nombre, $apellidos, $email, $password, $id = null, $imagen = null, $rol = 'user')
    {
        self::$db = Connect::getConnection();
        $this->id = $id;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->email = $email;
        $this->password = $password;
        $this->rol = $rol;
        $this->imagen = $imagen;
    }

    public function getId()
    {
        return $this->id??'NULL';
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function setNombre($nombre)
    {
        $this->nombre = self::$db->real_escape_string($nombre);
    }

    public function getApellidos()
    {
        return $this->apellidos;
    }

    public function setApellidos($apellidos)
    {
        $this->apellidos = self::$db->real_escape_string($apellidos);
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($email)
    {
        $this->email = self::$db->real_escape_string($email);
    }

    public function getPassword()
    {
        return $this->password;
    }

    public function setPassword($password)
    {
        $this->password = password_hash(self::$db->real_escape_string($password), PASSWORD_BCRYPT, ['cost' => 4]);
    }

    public function getRol()
    {
        return $this->rol;
    }

    public function setRol($rol)
    {
        $this->rol = self::$db->real_escape_string($rol);
    }

    public function getImagen()
    {
        return $this->imagen??'NULL';
    }

    public function setImagen($imagen)
    {
        $this->imagen = self::$db->real_escape_string($imagen);
    }

    public function save()
    {
        try {
            $resultado = self::$db->query("INSERT INTO USUARIOS VALUES({$this->getId()}, '{$this->getNombre()}', '{$this->getApellidos()}', '{$this->getEmail()}', '{$this->getPassword()}', '{$this->getRol()}', {$this->getImagen()})");
        } catch (mysqli_sql_exception $e) {
            $resultado = false;
        }finally{
            return $resultado;
        }
    }

    public function login(){
        //Comprobar si existe el usuario
        $query = "SELECT * FROM USUARIOS WHERE EMAIL='{$this->email}'";
        $save = self::$db->query($query);
        if($save && $save->num_rows == 1){
            $usuario = $save->fetch_object();
            return password_verify($this->password, $usuario->password)?$usuario:false;
        }else{
            return false;
        }
    }
}
