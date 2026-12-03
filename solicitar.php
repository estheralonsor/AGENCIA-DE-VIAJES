<?php
include "data.php";


$error = false;


    if (
        !isset($_POST["id"]) ||
        empty($_POST["nombre"]) ||
        empty($_POST["email"]) ||
        strpos($_POST["email"], "@") === false
    ) {
        $error = true;
    }


        $viaje = null;
        foreach ($viajes as $v) {
            if ($v["id"] == $_POST["id"]) {
                $viaje = $v;
                break;
            }
        }
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Solicitud</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>


<div class="contenedor">


<?php if ($error || $viaje == null): ?>
    <div class="mensaje mensaje-error">
        Los datos introducidos no son correctos
    </div>
    <a class="boton" href="index.php">Volver</a>
<?php else: ?>
    <div class="mensaje mensaje-ok">
        Solicitud enviada correctamente
    </div>


    <div class="tarjeta">
        <p class="texto"><strong>Nombre del solicitante:</strong> <?= $_POST["nombre"] ?></p>
        <p class="texto"><strong>Email:</strong> <?= $_POST["email"] ?></p>
        <p class="texto"><strong>Título del viaje solicitado:</strong> <?= $viaje["titulo"] ?></p>
        <p class="texto"><strong>Destino:</strong> <?= $viaje["destino"] ?></p>
        <p class="texto"><strong>Precio:</strong> <?= $viaje["precio"] ?> €</p>
        <p class="texto"><strong>Duración:</strong> <?= $viaje["duracion"] ?> días</p>
    </div>


    <a class="boton" href="index.php">Volver al listado</a>
<?php endif; ?>


</div>
</body>
</html>
