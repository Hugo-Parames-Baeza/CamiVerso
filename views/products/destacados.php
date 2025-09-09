<?php if (isset($cat)): ?>
    <h1><?= $cat['nombre'] ?></h1>
<?php endif; ?>
<?php if (count($productosObtenidos) > 0):?>
<div class="productos">

        <?php foreach ($productosObtenidos as $valor): ?>
            <div class="product">
                <a href="<?= base_url ?>producto/ver?id=<?= $valor['id'] ?>">
                    <?php if ($valor['imagen']): ?>
                        <img src="<?= base_url . 'uploads/images/' . $valor['imagen'] ?>" alt="Camiseta">
                    <?php else: ?>
                        <img src="<?= base_url ?>assets/img/logo.png" alt="Camiseta">
                    <?php endif; ?>
                </a>
                <div>
                    <a href="<?= base_url ?>producto/ver?id=<?= $valor['id'] ?>">
                        <h2><?= $valor['nombre'] ?></h2>
                    </a>
                    <p><?= $valor['precio'] ?>$</p>
                    <a href="<?= base_url ?>carrito/add?id=<?= $valor['id'] . (isset($cat) ? '&lugar=cat' : '') ?>" class="button">Comprar</a>
                </div>
            </div>
        <?php
        endforeach; ?>
</div>
<?php else: ?>
    <div class="registro">
        <p>No hay ningun producto de la categoria. Lo sentimos.</p>
    </div>
<?php endif; ?>