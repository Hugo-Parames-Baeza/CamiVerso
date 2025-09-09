<?php if (isset($_SESSION['identity'])): ?>
    <div class="registro">

            <h1>Hacer pedido</h1>
            <a class="button" href="<?= base_url ?>carrito/index">Ver productos</a>
            <h3>Direccion para el envio</h3>
            <form action="<?=base_url?>pedido/add" method="POST">
                <label for="provincia">Provincia</label>
                <input type="text" name="provincia" id="provincia" required>
                <label for="ciudad">Ciudad</label>
                <input type="text" name="ciudad" id="ciudad" required>
                <label for="direccion">direccion</label>
                <input type="text" name="direccion" id="direccion" required>
                <input type="submit" value="Confirmar Pedido">
            </form>
        </div>
    </div>
<?php else: ?>
    <div class="registro">
        <h1>Necesitas estar identificado</h1>
        <p>Necesitas estar logueado en la web para poder realizar tu pedido.</p>
    </div>
<?php endif; ?>