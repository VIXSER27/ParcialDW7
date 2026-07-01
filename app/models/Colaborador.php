<?php

require_once __DIR__ . "/../config/Conexion.php";

class Colaborador
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = Conexion::conectar();
    }

    public function obtenerPaises()
    {
        $sql = "SELECT * FROM paises ORDER BY nombre";
        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerTiposSangre()
    {
        $sql = "SELECT * FROM cat_tiposangre ORDER BY Nombre";
        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerRutas()
    {
        $sql = "SELECT * FROM rutas ORDER BY nombre";
        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPlanillas()
    {
        $sql = "SELECT * FROM cat_tipoempleado ORDER BY Nombre";
        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerOcupaciones()
    {
        $sql = "SELECT * FROM cat_ocupaciones WHERE Activo=1 ORDER BY OCUPACION";
        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardarColaborador($datos)
    {
        $sql = "INSERT INTO colaboradores
        (
            identidad,
            nombre,
            apellido,
            edad,
            tipo_sangre_id,
            sexo,
            pais_residencia_id,
            nacionalidad_id,
            ruta_id,
            correo,
            celular,
            ocupacion_id,
            planilla_id,
            salario,
            fecha_inicio,
            fecha_fin,
            motivo
        )
        VALUES
        (
            :identidad,
            :nombre,
            :apellido,
            :edad,
            :tipo_sangre,
            :sexo,
            :pais,
            :nacionalidad,
            :ruta,
            :correo,
            :celular,
            :ocupacion,
            :planilla,
            :salario,
            :fecha_inicio,
            :fecha_fin,
            :motivo
        )";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute($datos);
    }
}