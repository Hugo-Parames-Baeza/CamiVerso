<?php
namespace helpers;
use models\Categoria;
class Utils
{
    public static function deleteSession($name)
    {
        if (isset($_SESSION[$name])) {
            unset($_SESSION[$name]);
        }
    }

    public static function isAdmin()
    {
        if (empty($_SESSION['admin'])) {
            header('Location:' . base_url);
        } else {
            return true;
        }
    }
    public static function isUser()
    {
        return empty($_SESSION['identity']);
    }

    public static function showCategories()
    {
        return new Categoria()->getAll();
    }

    public static function sendMessage($name, $contain)
    {
        $isTrue = self::trueFalse($name, $contain);
        if (isset($_SESSION) && isset($_SESSION[$name])) {
            echo '<p class="' . ($isTrue ? 'alert_green' : 'alert_red') . '">' . $_SESSION[$name] . '</p>';
        }
        self::deleteSession($name);
    }

    private static function trueFalse($name, $contain)
    {
        return str_contains($_SESSION[$name], $contain);
    }

    public static function fileFormProduct($file, $producto)
    {
        $filename = $file['name'];
        $mimetype = $file['type'];
        if ($mimetype == 'image/jpg' || $mimetype == 'image/jpeg' || $mimetype == 'image/png' || $mimetype == 'image/git' || $mimetype == 'image/webp') {
            if (!is_dir(base_url . 'uploads/images')) {
                mkdir(base_url . 'uploads/images', 0777);
                var_dump(__DIR__);
                die();
            }
            move_uploaded_file($file['tmp_name'], 'uploads/images' . $filename);
            $producto->setImagen($filename);
        }
    }

    public static function concatQuerySaveEdit($edit, $image, $id)
    {
        $query = '';
        if ($edit && $image) {
            $query .= ", imagen='$image' WHERE id=$id";
        } elseif ($edit && !$image) {
            $query .= ", imagen=NULL WHERE id=$id";
        } elseif (!$edit && $image) {
            $query .= ",'$image')";
        } else {
            $query .= ",NULL)";
        }
        return $query;
    }

    public static function calculatePrice($price, $offer)
    {
        return $price - (($price * $offer) / 100);
    }
}
