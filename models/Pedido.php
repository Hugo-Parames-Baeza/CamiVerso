<?php
namespace models;

use config\Connect;
class Pedido
{
    private static $db;
    private $id;
    private $usuarioId;
    private $provincia;
    private $localidad;
    private $direccion;
    private $coste;
    private $estado;
    private $fecha;
    private $hora;

    public function __construct($id=null, $usuarioId=null, $provincia=null, $localidad=null, $direccion=null, $coste=0, $estado=null)
    {
        self::$db = Connect::getConnection();
        $this->id = $id;
        $this->usuarioId = $usuarioId;
        $this->provincia = $provincia;
        $this->localidad = $localidad;
        $this->direccion = $direccion;
        $this->coste = $coste;
        $this->estado = $estado;
        $this->fecha = date('Y-m-d');
        $this->hora = date('H:i:s');
    }

    // Getter y Setter para id
    public function getId()
    {
        return $this->id??'NULL';
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    // Getter y Setter para usuarioId
    public function getUsuarioId()
    {
        return $this->usuarioId;
    }

    public function setUsuarioId($usuarioId)
    {
        $this->usuarioId = $usuarioId;
    }

    // Getter y Setter para provincia
    public function getProvincia()
    {
        return self::$db->real_escape_string($this->provincia);
    }

    public function setProvincia($provincia)
    {
        $this->provincia = $provincia;
    }

    // Getter y Setter para localidad
    public function getLocalidad()
    {
        return self::$db->real_escape_string($this->localidad);
    }

    public function setLocalidad($localidad)
    {
        $this->localidad = $localidad;
    }

    // Getter y Setter para direccion
    public function getDireccion()
    {
        return self::$db->real_escape_string($this->direccion);
    }

    public function setDireccion($direccion)
    {
        $this->direccion = $direccion;
    }

    // Getter y Setter para coste
    public function getCoste()
    {
        return $this->coste;
    }

    public function setCoste($coste)
    {
        $this->coste = $coste;
    }

    // Getter y Setter para estado
    public function getEstado()
    {
        return self::$db->real_escape_string($this->estado);
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
    }

    // Getter y Setter para fecha
    public function getFecha()
    {
        return $this->fecha;
    }

    public function setFecha($fecha)
    {
        $this->fecha = $fecha;
    }

    // Getter y Setter para hora
    public function getHora()
    {
        return $this->hora;
    }

    public function setHora($hora)
    {
        $this->hora = $hora;
    }

    public function add(){
        $queryPedido = "INSERT INTO PEDIDOS VALUES({$this->getId()}, {$this->getUsuarioId()}, '{$this->getProvincia()}', '{$this->getLocalidad()}', '{$this->getDireccion()}', {$this->getCoste()}, '{$this->getEstado()}', '{$this->getFecha()}', '{$this->getHora()}')";
        $addPedido = self::$db->query($queryPedido);
        $queryLinea = $this->addLinea($this->getIdPedido()['id']);
        $addLineas = self::$db->query($queryLinea);
        return $addPedido && $addLineas;
    }

    private function addLinea($idPedido){
        $query = "INSERT INTO lineas_pedidos VALUES";
        for($i = 0; $i<count($_SESSION['carrito']); $i++){
            $query .= "({$this->getId()}, $idPedido, {$_SESSION['carrito'][$i]['producto']->getId()}, {$_SESSION['carrito'][$i]['unidades']})";
            if($i < count($_SESSION['carrito'])-1){
                $query.=',';
            }
        }
        return $query;
    }

    private function getIdPedido(){
        return self::$db->query("SELECT id FROM PEDIDOS WHERE usuario_id = {$this->getUsuarioId()} AND fecha = '{$this->getFecha()}' AND hora = '{$this->getHora()}'")->fetch_assoc();
    }

    public function getAll($admin = false){
        return self::$db->query("SELECT p.id, CONCAT(p.provincia, ', ', p.localidad, ', ', p.direccion) AS direccion, p.coste, p.estado, p.fecha, p.hora, SUM(lp.unidades) productos FROM pedidos p JOIN lineas_pedidos lp ON lp.pedido_id = p.id ".(!$admin?"WHERE usuario_id = {$_SESSION['identity']->id}":'')." GROUP BY p.id")->fetch_all(MYSQLI_ASSOC);
    }

    public function getOne($id){
        return self::$db->query("SELECT p.coste, p.estado, p.fecha, p.hora, p.id, lp.unidades, pr.nombre, pr.precio, pr.imagen FROM pedidos p JOIN lineas_pedidos lp ON lp.pedido_id = p.id JOIN productos pr ON pr.id = lp.producto_id WHERE p.id = $id")->fetch_all(MYSQLI_ASSOC);
    }

    public function estado($estado){
        return self::$db->query("UPDATE PEDIDOS set estado = '$estado' WHERE id = {$this->getId()}");
    }

}
