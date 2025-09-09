<?php

use helpers\Utils;
?>
<h1>Gestionar Productos</h1>
<?php
if (isset($_SESSION['product_save'])) {
    Utils::sendMessage('product_save', 'exito');
} elseif (isset($_SESSION['delete_product'])) {
    Utils::sendMessage('delete_product', 'exito');
}
?>
<a href="<?= base_url ?>producto/create" class="button button-small">Agregar Producto</a>
<div class="tabla">
    <?php if (count($productos) > 0): ?>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Categoria</th>
                <th>Nombre</th>
                <th>Descripcion</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Oferta</th>
                <th>Fecha</th>
                <th>Imagen</th>
                <th>Acciones</th>
            </tr>
        <?php
        foreach ($productos as $valor) {
            echo '<tr>' .
                '<td>' . $valor['id'] . '</td>' .
                '<td>' . $valor['categoria'] . '</td>' .
                '<td>' . $valor['nombre'] . '</td>' .
                '<td>' . $valor['descripcion'] . '</td>' .
                '<td>' . $valor['precio'] . '$</td>' .
                '<td>' . $valor['stock'] . '</td>' .
                '<td>' . $valor['oferta'] . '</td>' .
                '<td>' . $valor['fecha'] . '</td>' .
                '<td>' . ($valor['imagen'] ? '<img width="100px" src="' . base_url . 'uploads/images/' . $valor['imagen'] . '"/>' : 'NO IMAGE') . '</td>' .
                '<td>
        <a href="' . base_url . 'producto/edit?id=' . $valor['id'] . '" class="button button-gestion sumar">Editar</a>
        <a href="' . base_url . 'producto/delete?id=' . $valor['id'] . '" class="button button-gestion button-red restar">Eliminar</a>
        </td>' .
                '</tr>';
        }
    endif; ?>
        </table>
</div>