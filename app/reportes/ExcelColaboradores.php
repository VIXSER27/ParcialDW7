<?php

require_once __DIR__ . "/../../vendor/autoload.php";
require_once __DIR__ . "/../config/Conexion.php";

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$conexion = Conexion::conectar();

$sql = "SELECT
c.identidad,
c.nombre,
c.apellido,
ts.Nombre AS tipo_sangre,
r.nombre AS ruta,
o.OCUPACION,
tp.Nombre AS planilla,
pl.salario,
pl.fecha_inicio,
pl.fecha_fin,
c.correo,
c.celular
FROM colaboradores c
INNER JOIN cat_tiposangre ts
ON c.tipo_sangre_id = ts.id
INNER JOIN rutas r
ON c.ruta_id = r.id
INNER JOIN perfiles_laborales pl
ON c.id = pl.colaborador_id
INNER JOIN cat_ocupaciones o
ON pl.ocupacion_id = o.C_OCUP
INNER JOIN cat_tipoempleado tp
ON pl.tipo_planilla_id = tp.id";

$datos = $conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$excel = new Spreadsheet();

$hoja = $excel->getActiveSheet();

$hoja->setCellValue('A1', 'Identidad');
$hoja->setCellValue('B1', 'Nombre');
$hoja->setCellValue('C1', 'Apellido');
$hoja->setCellValue('D1', 'Tipo Sangre');
$hoja->setCellValue('E1', 'Ruta');
$hoja->setCellValue('F1', 'Ocupación');
$hoja->setCellValue('G1', 'Planilla');
$hoja->setCellValue('H1', 'Salario');
$hoja->setCellValue('I1', 'Fecha Inicio');
$hoja->setCellValue('J1', 'Fecha Fin');
$hoja->setCellValue('K1', 'Correo');
$hoja->setCellValue('L1', 'Celular');

$fila = 2;

foreach ($datos as $d) {

    $hoja->setCellValue('A'.$fila, $d['identidad']);
    $hoja->setCellValue('B'.$fila, $d['nombre']);
    $hoja->setCellValue('C'.$fila, $d['apellido']);
    $hoja->setCellValue('D'.$fila, $d['tipo_sangre']);
    $hoja->setCellValue('E'.$fila, $d['ruta']);
    $hoja->setCellValue('F'.$fila, $d['OCUPACION']);
    $hoja->setCellValue('G'.$fila, $d['planilla']);
    $hoja->setCellValue('H'.$fila, $d['salario']);
    $hoja->setCellValue('I'.$fila, $d['fecha_inicio']);
    $hoja->setCellValue('J'.$fila, $d['fecha_fin']);
    $hoja->setCellValue('K'.$fila, $d['correo']);
    $hoja->setCellValue('L'.$fila, $d['celular']);

    $fila++;
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Colaboradores.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($excel);
$writer->save('php://output');

exit;