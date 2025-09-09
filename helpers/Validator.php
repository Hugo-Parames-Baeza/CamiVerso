<?php
namespace helpers;
class Validator
{
    public static function validateRegister($data)
    {
        return !empty($data['name']) && !empty($data['surname']) && !empty($data['email']) && !empty($data['password']);
    }
    public static function validateLogin($data)
    {
        return !empty($data['email']) && !empty($data['password']);
    }
    public static function validatePedido($data)
    {
        return !empty($data['provincia']) && !empty($data['ciudad']) && !empty($data['direccion']);
    }
    public static function validateProductCreation($data)
    {
        $resultado = false;
        if (!empty($data['category']) && !empty($data['name']) && !empty($data['description']) && isset($data['price']) && isset($data['stock']) && isset($data['offer'])) {
            $resultado = true;
        }
        return $resultado;
    }
}
