<?php

use helpers\Utils;

if (Utils::isAdmin()): ?>
    <h1>Gestionar Pedidos</h1>
<?php else: ?>
    <h1>Historial de Pedidos</h1>
<?php endif; ?>

<?php if (!empty($pedidos)): ?>
    <div class="tabla">
        <table>
            <tr>
                <th>Numero de Pedido</th>
                <th>Numero de Productos</th>
                <th>Coste Total</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Detalle</th>
            </tr>
            <?php foreach ($pedidos as $pedido): ?>
                <tr>
                    <td><?= $pedido['id'] ?></td>
                    <td><?= $pedido['productos'] ?></td>
                    <td><?= $pedido['coste'] ?></td>
                    <td><?= $pedido['estado'] ?></td>
                    <td><?= $pedido['fecha'] ?> - <?= $pedido['hora'] ?></td>
                    <td><a class="button" href="<?= base_url ?>pedido/detalle?id=<?= $pedido['id'] ?>">Detalle</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php else: ?>
    <div class="registro">
        <p>No hay ningun producto de la categoria. Lo sentimos.</p>
    </div>
<?php endif; ?>