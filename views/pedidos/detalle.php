<?php
use helpers\Utils;
if ($pedido): ?>
    <h1>Detalle del pedido: <?= $pedido[0]['id'] ?></h1>
    <div class="tabla">
        <table>
            <tr>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Cantidad</th>
            </tr>
            <?php foreach ($pedido as $ind): ?>
                <tr>
                    <td>
                        <?php if ($ind['imagen']): ?>
                            <img class="img_carrito" src="<?= base_url ?>uploads/images/<?= $ind['imagen'] ?>" alt="Camiseta">
                        <?php else: ?>
                            <img class="img_carrito" src="<?= base_url ?>assets/img/logo.png" alt="Camiseta">
                        <?php endif; ?>
                    </td>
                    <td><?= $ind['nombre'] ?></td>
                    <td><?= $ind['precio'] ?> $</td>
                    <td><?= $ind['unidades'] ?> ud</td>
                </tr>
            <?php endforeach; ?>
        </table>
        <?php if (Utils::isAdmin()): ?>
            <form class="estado" action="<?= base_url ?>pedido/estado?id=<?= $pedido[0]['id'] ?>" method="POST">
                <label for="estado">Estado</label>
                <select name="estado" id="estado">
                    <option value="pendiente" <?= strtolower($pedido[0]['estado']) == 'pendiente' ? 'selected' : '' ?>>Pendiente
                    </option>
                    <option value="confirmado" <?= strtolower($pedido[0]['estado']) == 'confirmado' ? 'selected' : '' ?>>Confirmado
                    </option>
                    <option value="enviado" <?= strtolower($pedido[0]['estado']) == 'enviado' ? 'selected' : '' ?>>Enviado</option>
                    <option value="entregado" <?= strtolower($pedido[0]['estado']) == 'entregado' ? 'selected' : '' ?>>Entregado
                    </option>
                </select>
                <input type="submit" value="Cambiar Estado">
            </form>
        <?php endif; ?>
        <p>Suma total: <?= $pedido[0]['coste'] ?> $</p>
        <p>Estado: <?= $pedido[0]['estado'] ?></p>
        <p>Fecha del pedido: <?= $pedido[0]['fecha'] . '-' . $pedido[0]['hora'] ?></p>
    </div>
<?php else: ?>
    <h1>Detalle del pedido</h1>
    <p>No se encuentra el pedido</p>
<?php endif ?>