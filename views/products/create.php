<?php

use helpers\Utils;

$url_producto = base_url . 'producto/save';
if (isset($edit) && $edit) {
    $url_producto .= '?edit=true&id=' . $product->getId();
}
?>

<div class="registro create">
    <h1><?= !empty($edit) && $edit && isset($product) && is_object($product) ? 'Editar Producto: ' . $product->getNombre() : 'Agregar Producto' ?></h1>
    <form action="<?= $url_producto ?>" method="POST" enctype="multipart/form-data">
        <label for="category">Categoria</label>
        <select name="category" id="category" required>
            <?php
            foreach (Utils::showCategories() as $valor) {
                echo '<option value="' . $valor['id'] . '"' . (!empty($edit) && $edit && $valor['id'] == $product->getCategoriaId() ? 'selected' : '') . '>' .
                    $valor['nombre'] . '
                </option>';
            }
            ?>
        </select>
        <label for="name">Nombre</label>
        <input type="text" name="name" id="name" <?= !empty($edit) && $edit ? "value=\"{$product->getNombre()}\"" : '' ?> required>
        <label for="description">Descripcion</label>
        <textarea name="description" id="description"><?= !empty($edit) && $edit ? $product->getDescripcion() : '' ?></textarea>
        <label for="price">Precio</label>
        <input type="number" name="price" id="price" <?= !empty($edit) && $edit ? "value=\"{$product->getPrecio()}\"" : '' ?> required>
        <label for="stock">Stock</label>
        <input type="number" name="stock" id="stock" <?= !empty($edit) && $edit ? "value=\"{$product->getStock()}\"" : '' ?> required>
        <label for="offer">Oferta</label>
        <input type="number" name="offer" id="offer" <?= !empty($edit) && $edit ? "value=\"{$product->getOferta()}\"" : '' ?> required>
        <label for="image">Imagen</label>
        <?php if (!empty($edit) && $edit && isset($product) && is_object($product) && $product->getImagen()): ?>
            <img class="thumb" width="100"" src=" <?= base_url . 'uploads/images/' . $product->getImagen() ?>" alt="Foto de Camiseta">
        <?php endif; ?>
        <input type="file" name="image" id="image">
        <input type="submit" value="Guardar">
    </form>
</div>