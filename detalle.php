<?php
include "data.php";


$viajeEncontrado = null;

/* Comprobamos si llega el id por GET */
if (isset($_GET["id"])) {
    $id = $_GET["id"];

    /* Buscamos el viaje en el array */
    foreach ($viajes as $viaje) {
        if ($viaje["id"] == $id) {
            $viajeEncontrado = $viaje;
            break; // paramos cuando lo encontramos
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalles del viaje</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="contenedor">
    <h1 class="titulo">Detalle del viaje</h1>

    <?php if ($viajeEncontrado === null): ?>
        <!-- Mensaje de error si no hay id o no existe el viaje -->
        <div class="mensaje mensaje-error">
            Viaje no encontrado
        </div>
        <p><a class="boton" href="index.php">Volver</a></p>

    <?php else: ?>
        <!-- Información del viaje -->
        <div class="tarjeta">
            <img class="imagen"
                 src="img/<?= $viajeEncontrado["imagen"] ?>"
                 alt="<?= $viajeEncontrado["titulo"] ?>">
<<<<<<< HEAD
            <p class="texto">
                <strong>Destino:</strong>
                <?= $viajeEncontrado["destino"] ?> (<?= $viajeEncontrado["pais"] ?>)
            </p>

            <p class="texto"><strong>Tipo:</strong> <?= $viajeEncontrado["tipo"] ?></p>
            <p class="texto"><strong>Duración:</strong> <?= $viajeEncontrado["duracion"] ?> días</p>
            <p class="texto"><strong>Precio:</strong> <?= $viajeEncontrado["precio"] ?> €</p>
            <p class="texto"><strong>Plazas:</strong> <?= $viajeEncontrado["plazas"] ?></p>
            <p class="texto"><?= $viajeEncontrado["descripcion"] ?></p>
        </div>

        <!-- Formulario de solicitud -->
        <h2 class="subtitulo">Solicitar viaje</h2>

        <form method="POST" action="solicitar.php" class="formulario">
            <input type="hidden" name="id" value="<?= $viajeEncontrado["id"] ?>">

            <div class="grupo-formulario">
                <label class="etiqueta">Nombre</label>
                <input class="campo" type="text" name="nombre" required>
            </div>

            <div class="grupo-formulario">
                <label class="etiqueta">Email</label>
                <input class="campo" type="email" name="email" required>
            </div>

            <button class="boton">Enviar solicitud</button>
        </form>

=======

            <p class="texto">
                <strong>Destino:</strong>
                <?= $viajeEncontrado["destino"] ?> (<?= $viajeEncontrado["pais"] ?>)
            </p>

            <p class="texto"><strong>Tipo:</strong> <?= $viajeEncontrado["tipo"] ?></p>
            <p class="texto"><strong>Duración:</strong> <?= $viajeEncontrado["duracion"] ?> días</p>
            <p class="texto"><strong>Precio:</strong> <?= $viajeEncontrado["precio"] ?> €</p>
            <p class="texto"><strong>Plazas:</strong> <?= $viajeEncontrado["plazas"] ?></p>
            <p class="texto"><?= $viajeEncontrado["descripcion"] ?></p>
        </div>

        <!-- Formulario de solicitud -->
        <h2 class="subtitulo">Solicitar viaje</h2>

        <form method="POST" action="solicitar.php" class="formulario">
            <input type="hidden" name="id" value="<?= $viajeEncontrado["id"] ?>">

            <div class="grupo-formulario">
                <label class="etiqueta">Nombre</label>
                <input class="campo" type="text" name="nombre" required>
            </div>

            <div class="grupo-formulario">
                <label class="etiqueta">Email</label>
                <input class="campo" type="email" name="email" required>
            </div>

            <button class="boton">Enviar solicitud</button>
        </form>

>>>>>>> 617e7daa816d7c34c76405dc54ad586a3c5fed9c
        <a class="boton" href="index.php">Volver al listado</a>

    <?php endif; ?>
</div>

</body>
</html>