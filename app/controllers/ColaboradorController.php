<?php

require_once __DIR__ . "/../models/Colaborador.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $colaborador = new Colaborador();

    $datos = [
        "identidad"    => $_POST["identidad"],
        "nombre"       => $_POST["nombre"],
        "apellido"     => $_POST["apellido"],
        "edad"         => $_POST["edad"],
        "tipo_sangre"  => $_POST["tipo_sangre"],
        "sexo"         => $_POST["sexo"],
        "pais"         => $_POST["pais"],
        "nacionalidad" => $_POST["nacionalidad"],
        "ruta"         => $_POST["ruta"],
        "correo"       => $_POST["correo"],
        "celular"      => $_POST["celular"],
        "ocupacion"    => $_POST["ocupacion"],
        "planilla"     => $_POST["planilla"],
        "salario"      => $_POST["salario"],
        "fecha_inicio" => $_POST["fecha_inicio"],
        "fecha_fin"    => empty($_POST["fecha_fin"]) ? null : $_POST["fecha_fin"],
        "motivo"       => empty($_POST["motivo"]) ? null : $_POST["motivo"]
    ];

    if ($colaborador->guardarColaborador($datos)) {

        echo "<script>
                alert('Colaborador guardado correctamente');
                window.location='../../index.php';
              </script>";

    } else {

        echo "<script>
                alert('Error al guardar el colaborador');
                history.back();
              </script>";

    }
}