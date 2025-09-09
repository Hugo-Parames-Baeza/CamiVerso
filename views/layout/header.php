<?php
use helpers\Utils;
?>
<!DOCTYPE HTML>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <title>CamiVerso</title>
    <link rel="stylesheet" href="<?= base_url ?>assets/css/styles.css">
</head>

<body>
    <!--CABECERA-->
    <header id="header">
        <div id="logo">
            <img src="<?= base_url ?>assets/img/logo.png" alt="Camiseta Logo" />
        </div>
    </header>
    <!--MENU-->
    <nav id="menu">
        <ul>
            <li>
                <a href="<?=base_url?>producto/index">Inicio</a>
            </li>
            <?php
            foreach (Utils::showCategories() as $valor) {
                echo '<li>
                <a href="'.base_url.'/producto/listado?catId='.$valor['id'].'">'.$valor['nombre'].'</a>
                </li>';
            }
            ?>
        </ul>
    </nav>
    <main id="content">
