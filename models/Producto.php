<?php
namespace models;
use config\Connect;
use helpers\Utils;
use mysqli_sql_exception;
class Producto {
    private static $db;
    private $id;
    private $categoria_id;
    private $nombre;
    private $descripcion;
    private $precio;
    private $stock;
    private $oferta;
    private $fecha;
    private $imagen;

    public function __construct($categoria_id=null, $nombre=null, $descripcion=null, $precio=null, $stock=null, $oferta=0, $imagen=null){
        self::$db = Connect::getConnection();
        $this->id = null;
        $this->categoria_id = $categoria_id;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->precio = $precio;
        $this->stock = $stock;
        $this->oferta = $oferta;
        $this->fecha = date("Y-m-d");
        $this->imagen = $imagen;
    }

    // ID
    public function getId() {
        return $this->id??'NULL';
    }
    public function setId($id) {
        $this->id = $id;
    }

    // Categoria_id
    public function getCategoriaId() {
        return $this->categoria_id;
    }
    public function setCategoriaId($categoria_id) {
        $this->categoria_id = $categoria_id;
    }

    // Nombre
    public function getNombre() {
        if(!self::$db){
            self::$db=Connect::getConnection();
        }
        return self::$db->real_escape_string($this->nombre);
    }
    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    // Descripcion
    public function getDescripcion() {
        if(!self::$db){
            self::$db=Connect::getConnection();
        }
        return self::$db->real_escape_string($this->descripcion);
    }
    public function setDescripcion($descripcion) {
        return $this->descripcion = $descripcion;
    }

    // Precio
    public function getPrecio() {
        return $this->precio;
    }
    public function setPrecio($precio) {
        $this->precio = $precio;
    }

    // Stock
    public function getStock() {
        return $this->stock;
    }
    public function setStock($stock) {
        $this->stock = $stock;
    }

    // Oferta
    public function getOferta() {
        return $this->oferta;
    }
    public function setOferta($oferta) {
        $this->oferta = $oferta;
    }

    // Fecha
    public function getFecha() {
        if(!self::$db){
            self::$db=Connect::getConnection();
        }
        return self::$db->real_escape_string($this->fecha);
    }
    public function setFecha($fecha) {
        $this->fecha = $fecha;
    }

    // Imagen
    public function getImagen() {
        if(!self::$db){
            self::$db=Connect::getConnection();
        }
        
        return self::$db->real_escape_string($this->imagen??'');
    }
    public function setImagen($imagen) {
        $this->imagen = $imagen;
    }

    public function getAll(){
        return self::$db->query("SELECT p.id, c.nombre categoria, p.nombre, p.descripcion, p.precio, p.stock, p.oferta, p.fecha, p.imagen FROM productos p JOIN categorias c ON p.categoria_id = c.id;")->fetch_all(MYSQLI_ASSOC);
    }

    public function save($edit, $id){
        $imagen = Utils::concatQuerySaveEdit($edit, $this->getImagen(), $id);
        $query = "INSERT INTO PRODUCTOS VALUES({$this->getId()}, {$this->getCategoriaId()}, '{$this->getNombre()}', '{$this->getDescripcion()}', {$this->getPrecio()}, {$this->getStock()}, {$this->getOferta()}, '{$this->getFecha()}'".$imagen ;
        if($edit && isset($_POST)){
            $query = "UPDATE PRODUCTOS SET categoria_id = {$this->getCategoriaId()}, nombre='{$this->getNombre()}', descripcion='{$this->getDescripcion()}', precio={$this->getPrecio()}, stock={$this->getStock()}, oferta={$this->getOferta()}, fecha='{$this->getFecha()}'".$imagen;
        }
        $save = self::$db->query($query);
        return $save?true:false;
    }

    public function delete(){
        $query = "DELETE FROM PRODUCTOS WHERE ID = {$this->getId()}";
        try {
            $save = self::$db->query($query);
            return $save?true:false;
        } catch (mysqli_sql_exception $err) {
            return false;
        }
    }

    public function getOne($id){
        $query = "SELECT * FROM PRODUCTOS WHERE ID = $id";
        $save = self::$db->query($query);
        if($save->num_rows == 1){
            $tuple = $save->fetch_assoc();
            $this->setId($tuple['id']);
            $this->setCategoriaId($tuple['categoria_id']);
            $this->setNombre($tuple['nombre']);
            $this->setDescripcion($tuple['descripcion']);
            $this->setPrecio($tuple['precio']);
            $this->setStock($tuple['stock']);
            $this->setOferta($tuple['oferta']);
            $this->setFecha($tuple['fecha']);
            $this->setImagen($tuple['imagen']);
        }
    }

    public function getRandom($limit=6, $categoria=null){
        return self::$db->query("SELECT * FROM PRODUCTOS ".($categoria?"WHERE categoria_id=$categoria":'')." ORDER BY RAND() ".($limit?"LIMIT $limit":''))->fetch_all(MYSQLI_ASSOC);
    }
}

