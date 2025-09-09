<?php
use helpers\Utils;
use controllers\CarritoController;
if (isset($_SESSION['carrito']) && count($_SESSION['carrito']) > 0): ?>
    <h1>Lista de Productos</h1>
    <div class="tabla">
        <table>
            <tr>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Unidades</th>
                <th>Acciones</th>
            </tr>
            <?php foreach ($_SESSION['carrito'] as $valor):
                $producto = $valor['producto'] ?>
                <tr>
                    <td>
                        <?php if ($producto->getImagen()): ?>
                            <img class="img_carrito" src="<?= base_url ?>uploads/images/<?= $producto->getImagen() ?>"
                                alt="Camiseta">
                        <?php else: ?>
                            <img class="img_carrito" src="<?= base_url ?>assets/img/logo.png" alt="Camiseta">
                        <?php endif; ?>
                    </td>
                    <td><a href="<?= base_url ?>producto/ver?id=<?= $producto->getId() ?>"><?= $producto->getNombre() ?></a>
                    </td>
                    <td><?= Utils::calculatePrice($producto->getPrecio(), $producto->getOferta()) ?>$</td>
                    <td><?= $valor['unidades'] ?></td>
                    <td>
                        <a class="button sumar" href="<?= base_url ?>carrito/add?id=<?= $producto->getId() ?>&lugar=carrito">+</a>
                        <a class="button button-red restar"
                            href="<?= base_url ?>carrito/remove?id=<?= $producto->getId() ?>&lugar=carrito">-</a>
                        <a class="button button-red restar"
                            href="<?= base_url ?>carrito/delete?id=<?= $producto->getId() ?>&lugar=carrito">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <div class="total-carrito">
            <h3>Precio Total: <?= CarritoController::sumaTotal() ?> $</h3>
            <a href="<?= base_url ?>pedido/hacer" class="button button-pedido">Hacer pedido</a>
        </div>
    </div>
<?php else: ?>
    <div class="registro">
            <p>No hay ningun producto en tu carrito.</p>
    </div>
<?php endif; ?>