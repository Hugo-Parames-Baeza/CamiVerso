<?php
use controllers\CarritoController;
use helpers\Utils;
?>
<aside id="lateral">
    <div id="carrito" class="block_aside">
        <h3>Mi carrito</h3>
        <ul>
            <li><a href="<?= base_url ?>carrito/index">Ver el carrito</a></li>
            <!-- Unidades en el carrito -->
            <?php if (CarritoController::unidadesCarrito()): ?>
                <li><?= CarritoController::unidadesCarrito() ?> Productos</li>
            <?php endif; ?>
            <!-- Total en el carrito -->
            <?php if (CarritoController::sumaTotal()): ?>
                <li>Total: <?= CarritoController::sumaTotal() ?>$</li>
            <?php endif; ?>
        </ul>
    </div>
    <div id="login" class="block_aside">
        <?php if (!isset($_SESSION['identity'])): ?>
            <?php if (isset($_SESSION['error_login'])): ?>
                <h3><?= $_SESSION['error_login'] ?></h3>
            <?php else: ?>
                <h3>Entar en la Web</h3>
            <?php endif;
            Utils::deleteSession('error_login');
            ?>
            <form action="<?= base_url . 'usuario/login' ?>" method="POST">
                <label for="email">Email</label>
                <input type="text" name="email" id="email">
                <label for="password">Password</label>
                <input type="password" name="password" id="password">
                <div>
                    <input type="submit" value="Enviar">
                    <a id="register" href="<?= base_url . 'usuario/register' ?>">Registrarse</a>
                </div>
            </form>
        <?php else: ?>
            <h3><?= $_SESSION['identity']->nombre . ' ' . $_SESSION['identity']->apellidos ?></h3>
        <?php endif; ?>
        <ul>
            <?php if (isset($_SESSION['admin'])): ?>
                <li>
                    <a href="<?= base_url ?>categoria/index">Gestionar categorias</a>
                </li>
                <li>
                    <a href="<?= base_url ?>producto/gestion">Gestionar productos</a>
                </li>
                <li>
                    <a href="<?= base_url ?>pedido/gestion">Gestionar pedidos</a>
                </li>
            <?php endif; ?>
            <?php if (isset($_SESSION['identity'])): ?>
                <li>
                    <a href="<?= base_url ?>pedido/ver">Mis pedidos</a>
                </li>
                <li>
                    <a href="<?= base_url . 'usuario/logOut' ?>">Cerrar sesion</a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
    <?php if (isset($_SESSION['pedido'])) {
        Utils::sendMessage('pedido', 'exito');
    } ?>
    <?php if (isset($_SESSION['add'])) {
        Utils::sendMessage('add', 'agregado');
    }
    ?>
    <?php if (isset($_SESSION['cambio_estado'])) {
        Utils::sendMessage('cambio_estado', 'exito');
    }
    ?>
</aside>
<!--CONTENIDO PRINCIPAL-->

<div id="central">