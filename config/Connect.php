<?php
namespace config;
use mysqli;
//Hace uso del patron singleton para solo tener una sola instancia
class Connect
{
    //La instancia que empieza como null al principio del programa
    private static $instance = null;

    //La conexion que se usa solo en la inicializacion cuando se usa el constructor
    private static $connection;

    private static $hostname = 'localhost';
    private static $username = 'root';
    private static $password = '4Tx]MY0g4wXC6zR)';
    private static $db = 'tienda_master';

    //Hago privado el constructor para que no se puedan crear instancias desde fuera
    private function __construct()
    {
        self::$connection = new mysqli(self::$hostname, self::$username, self::$password, self::$db);
        self::$connection->query('SET NAMES utf8');

        self::$instance = self::$connection;
    }

    //Hago privado el metodo magico para que no se pueda clonar
    private function __clone()
    {
        echo'';
    }
    // Destructor left empty intentionally; add cleanup code if needed in the future.
    public function __destruct()
    {
        //
    }

    //Obtengo la conexion de manera estatica
    public static function getConnection()
    {
        if (is_null(self::$connection)) {
            new Connect();
        }
        return self::$instance;
    }
}
