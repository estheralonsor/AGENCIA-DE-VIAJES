<?php

    include "data.php";

    $tiposeleccionado="Todos";
    $viajesfiltrados=$viajes;


        if(isset($_POST["filtrar"])){

            $tiposeleccionado = $_POST["tipo"];

            $viajesfiltrados=[];

            foreach ($viajes as $viaje) {

                if($tiposeleccionado=="Todos" || $viaje["tipo"]
                == $tiposeleccionado){
                    
                    $viajesfiltrados[] = $viaje;
                }
            }
        }
?>


<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agencia de Viajes SMR</title>
    <link rel="stylesheet" href="estilos.css">

</head>
<body>

    <div class="contenedor">
        <h1 class="titulo">Agencia de Viajes SMR </h1>

    <form method="POST" class="index.php">
            <div class="grupo-formulario">
                <label class="etiqueta">Tipo de viaje </label>
                <select name="tipo" class="campo">

                    <option>Todos</option>
                    <option value="Playa">Playa</option>
                    <option value="Montaña">Montaña</option>
                    <option value="Ciudad">Ciudad</option>
                    
                </select>
            </div>
        <button class="boton">Filtrar</button>
    </form>
    
    <?php if (count($viajesfiltrados) == 0): ?>
        <div class="mensaje-error"> No existen viajes con ese filtro </div>

    <?php else: ?>
        <table class="tabla">
            <tr>
                <th>Titulo</th>
                <th>Destino</th>
                <th>Tipo</th>
                <th>Plazas</th>
                <th>Acciones</th>
            </tr>

    <?php foreach ($viajesfiltrados as $viaje): ?>
        <tr>
            <td><?= $viaje["titulo"] ?></td>
            <td><?= $viaje["destino"] ?> (<?= $viaje["pais"] ?>)</td>
            <td><?= $viaje["tipo"] ?></td>
            <td><?= $viaje["plazas"] ?></td>
            <td>
                 <a class="boton" href="detalle.php?id=<?= $viaje["id"] ?>">Ver detalle</a>
            </td>
        </tr>

        <?php endforeach; ?>
        
        </table>
    <?php endif ?>
    </div>

</body>
</html>