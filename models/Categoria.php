<?php
namespace models;
use config\Connect;
use mysqli;
class Categoria{
    private static $db;
    private $id;
    private $nombre;

    public function __construct($nombre=null, $id=null){
        self::$db = Connect::getConnection();
        $this->nombre = $nombre;
        $this->id = $id;
    }

    public function getId() {
        return $this->id??'NULL';
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getNombre() {
        return self::$db->real_escape_string($this->nombre);
    }

    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    public function getAll(){
        return self::$db->query('SELECT * FROM CATEGORIAS')->fetch_all(MYSQLI_ASSOC);
    }
    public function save(){
        $query = self::$db->query("INSERT INTO CATEGORIAS VALUES({$this->getId()}, '{$this->getNombre()}')");
        return $query?true:false;
    }
    public function delete(){
        return self::$db->query("DELETE FROM CATEGORIAS WHERE id = {$this->getId()}");
    }
    public function getOne($id){
        return self::$db->query("SELECT * FROM CATEGORIAS WHERE id = $id")->fetch_assoc();
    }
}

