<fieldset>
    <legend>Informacion General</legend>

    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="vendedor[nombre]" placeholder="Nombre del Vendedor(a)" value="<?php echo s($vendedor->nombre); ?>">

    <label for="apellido">Apellido:</label>
    <input type="text" id="apellido" name="vendedor[apellido]" placeholder="Apellido del Vendedor(a)" value="<?php echo s($vendedor->apellido); ?>">
    <!-- name nos permite leer lo que el usurio escriba -->
</fieldset>

<fieldset>
    <legend>Informacion de Conatacto</legend>


    <label for="apellido">Telefono:</label>
    <input type="text" id="telefono" name="vendedor[telefono]" placeholder="telefono del Vendedor(a)" value="<?php echo s($vendedor->telefono); ?>">
</fieldset>