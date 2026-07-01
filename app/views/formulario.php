<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Colaboradores</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="contenedor">

    <h1>Registro de Colaboradores</h1>

    <form action="app/controllers/ColaboradorController.php" method="POST">

        <label>Documento de Identidad</label>
        <input type="text" name="identidad" required>

        <label>Nombre</label>
        <input type="text" name="nombre" required>

        <label>Apellido</label>
        <input type="text" name="apellido" required>

        <label>Edad</label>
        <input type="number" name="edad" min="18" max="100" required>

        <label>Tipo de Sangre</label>
        <select name="tipo_sangre" required>
            <option value="">Seleccione...</option>

         <?php foreach($rutas as $r): ?>
    <option value="<?= $r['id']; ?>">
        <?= $r['nombre']; ?>
    </option>
<?php endforeach; ?>

        </select>

        <label>Sexo</label><br>

        <input type="radio" name="sexo" value="Masculino" required> Masculino
        <input type="radio" name="sexo" value="Femenino"> Femenino
        <input type="radio" name="sexo" value="Otro"> Otro

        <br><br>

        <label>País de Residencia</label>
        <select name="pais" required>

            <option value="">Seleccione...</option>

            <?php foreach($paises as $p): ?>
                <option value="<?= $p['id']; ?>">
                    <?= $p['nombre']; ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label>Nacionalidad</label>
        <select name="nacionalidad" required>

            <option value="">Seleccione...</option>

            <?php foreach($paises as $p): ?>
                <option value="<?= $p['id']; ?>">
                    <?= $p['nombre']; ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label>Ruta</label>
        <select name="ruta" required>

            <option value="">Seleccione...</option>

            <?php foreach($rutas as $r): ?>
                <option value="<?= $r['id']; ?>">
                    <?= $r['Nombre']; ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label>Correo</label>
        <input type="email" name="correo" required>

        <label>Celular</label>
        <input type="text" name="celular" required>

        <hr>

        <h2>Perfil Laboral</h2>

        <label>Ocupación</label>

        <select name="ocupacion" required>

            <option value="">Seleccione...</option>

            <?php foreach($ocupaciones as $o): ?>
                <option value="<?= $o['C_OCUP']; ?>">
                    <?= $o['OCUPACION']; ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label>Tipo de Planilla</label>

        <select name="planilla" required>

            <option value="">Seleccione...</option>

            <?php foreach($planillas as $pl): ?>
                <option value="<?= $pl['id']; ?>">
                    <?= $pl['Nombre']; ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label>Salario</label>
        <input type="number" step="0.01" name="salario" required>

        <label>Fecha Inicio</label>
        <input type="date" name="fecha_inicio" required>

        <label>Fecha Fin</label>
        <input type="date" name="fecha_fin">

        <label>Motivo</label>
        <textarea name="motivo"></textarea>

        <br><br>

        <button type="submit">Guardar</button>

    </form>

</div>

</body>
</html>