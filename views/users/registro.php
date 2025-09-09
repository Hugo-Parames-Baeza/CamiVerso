<?php
use helpers\Utils;
?>
<div class="registro">

    <h1>Registrarse</h1>
    <?php
if (isset($_SESSION['register']) ){
    Utils::sendMessage('register', 'complete');
} ?>

    <form action="<?= base_url ?>usuario/saveUsuario" method="POST">
        <label for="name">Nombre</label>
        <input type="text" name="name" id="name" required>
        <label for="surname">Apellidos</label>
        <input type="text" name="surname" id="surname" required>
        <label for="email">email</label>
        <input type="text" name="email" id="email" required>
        <label for="password">Contrasenia</label>
        <input type="text" name="password" id="password" required>
        <input type="submit" value="Registrarse">
    </form>

</div>