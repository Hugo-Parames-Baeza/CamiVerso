<?php if (isset($productoVer)): ?>
    <h1><?= $productoVer->getNombre() ?></h1>
    <div class="registro producto">
        <div class="productos">
            <?php if ($productoVer->getImagen()): ?>
                <img src="<?= base_url . 'uploads/images/' . $productoVer->getImagen() ?>" alt="Camiseta">
            <?php else: ?>
                <img src="<?= base_url ?>assets/img/logo.png" alt="Camiseta">
            <?php endif; ?>
        </div>
        <div class="data">
            <a href="<?= base_url ?>carrito/add?lugar=ver&id=<?= $productoVer->getId() ?>"
                class="button">Comprar</a>
            <p class="description"><?= $productoVer->getDescripcion() ?></p>
            <p><?= $productoVer->getPrecio() ?>$</p>
        </div>
    </div>
<?php else: ?>
    <div class="registro">
        <p>El producto no existe. Lo sentimos.</p>
    </div>
<?php endif; ?>