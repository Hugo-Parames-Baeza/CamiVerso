<?php
function controllerAutoloader($className)
{
    require_once substr(__DIR__, 0).'\\'.(String) $className . '.php';
}

spl_autoload_register('controllerAutoloader');
