<?php
    use helpers\Utils;
?>
<h1>Gestionar Categorias</h1>
<?php if(isset($_SESSION['CategoriaSave'])):?>
    <p class="<?=str_contains($_SESSION['CategoriaSave'], 'exito')?'alert_green':'alert_red'?>"><?=$_SESSION['CategoriaSave']?></p>
<?php endif;?>
<?php if(isset($_SESSION['catDel'])):?>
    <p class="<?=str_contains($_SESSION['catDel'], 'exito')?'alert_green':'alert_red'?>"><?=$_SESSION['catDel']?></p>
<?php endif;
    Utils::deleteSession('CategoriaSave');
    Utils::deleteSession('catDel');
?>
<a href="<?=base_url?>categoria/create" class="button button-small">Crear Categoria</a>
<div class="tabla">
    <table border="1">
        <tr>
            <th style="width:10%;">ID</th>
            <th style="width:80%;">Nombre</th>
            <th style="width:10%;">Eliminar</th>
        </tr>
        <?php
    foreach ($categorias as $valor) {
        echo '<tr>'.
        '<td>'.$valor['id'].'</td>'.
        '<td>'.$valor['nombre'].'</td>'.
        '<td><a class="restar button" href="'.base_url.'categoria/delete?catId='.$valor['id'].'" class="button button-gestion button-red">Eliminar</a></td>'.
        '</tr>';
    }
    ?>
</table>
</div>
