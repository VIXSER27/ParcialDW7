<?php

require_once "app/models/Colaborador.php";

$modelo = new Colaborador();

$paises = $modelo->obtenerPaises();
$sangres = $modelo->obtenerTiposSangre();
$rutas = $modelo->obtenerRutas();
$planillas = $modelo->obtenerPlanillas();
$ocupaciones = $modelo->obtenerOcupaciones();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Colaboradores</title>
</head>
<body>

<div style="margin-bottom:20px;">

    <a href="app/reportes/ExcelColaboradores.php">
        <button type="button">
             Exportar a Excel
        </button>
    </a>

</div>

<?php
require_once "app/views/formulario.php";
?>

</body>
</html>