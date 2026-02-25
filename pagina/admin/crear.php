<?php
require "../config/database.php";
$db = (new Database())->connect();

if ($_POST) {
    $stmt = $db->prepare("
        INSERT INTO vehiculos (
            placa, niv, folio, constancia, nci,
            marca, modelo, anio, clase, tipo,
            puertas, pais_origen, version, desplazamiento,
            cilindros, ejes, planta_ensamble,
            datos_complementarios, institucion,
            fecha_inscripcion, hora_inscripcion,
            entidad_emplaco, fecha_emplacado,
            fecha_actualizacion, estatus, observaciones
        ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
    ");

    $stmt->bind_param(
        "ssssssssssssssssssssssssss",
        $_POST['placa'],
        $_POST['niv'],
        $_POST['folio'],
        $_POST['constancia'],
        $_POST['nci'],
        $_POST['marca'],
        $_POST['modelo'],
        $_POST['anio'],
        $_POST['clase'],
        $_POST['tipo'],
        $_POST['puertas'],
        $_POST['pais_origen'],
        $_POST['version'],
        $_POST['desplazamiento'],
        $_POST['cilindros'],
        $_POST['ejes'],
        $_POST['planta_ensamble'],
        $_POST['datos_complementarios'],
        $_POST['institucion'],
        $_POST['fecha_inscripcion'],
        $_POST['hora_inscripcion'],
        $_POST['entidad_emplaco'],
        $_POST['fecha_emplacado'],
        $_POST['fecha_actualizacion'],
        $_POST['estatus'],
        $_POST['observaciones']
    );

    $stmt->execute();
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registrar Vehículo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
<h3>Registrar Vehículo</h3>

<form method="POST">
<input class="form-control mb-2" name="placa" placeholder="Placa" required>
<input class="form-control mb-2" name="niv" placeholder="NIV" required>
<input class="form-control mb-2" name="nci" placeholder="NCI">
<input class="form-control mb-2" name="folio" placeholder="Folio">
<input class="form-control mb-2" name="constancia" placeholder="Constancia">
<input class="form-control mb-2" name="marca" placeholder="Marca">
<input class="form-control mb-2" name="modelo" placeholder="Modelo">
<input class="form-control mb-2" name="anio" placeholder="Año">
<input class="form-control mb-2" name="clase" placeholder="Clase">
<input class="form-control mb-2" name="tipo" placeholder="Tipo">
<input class="form-control mb-2" name="puertas" placeholder="Número de puertas">
<input class="form-control mb-2" name="pais_origen" placeholder="País de origen">
<input class="form-control mb-2" name="version" placeholder="Versión">
<input class="form-control mb-2" name="desplazamiento" placeholder="Desplazamiento (cc/L)">
<input class="form-control mb-2" name="cilindros" placeholder="Número de cilindros">
<input class="form-control mb-2" name="ejes" placeholder="Número de ejes">
<input class="form-control mb-2" name="planta_ensamble" placeholder="Planta de ensamble">
<input class="form-control mb-2" name="institucion" placeholder="Institución que lo inscribió">
<label class="form-label fw-semibold">Fecha de inscripción</label>
<input class="form-control mb-2" type="date" name="fecha_inscripcion">
<label class="form-label fw-semibold">Hora de inscripción</label>
<input class="form-control mb-2" type="time" name="hora_inscripcion">
<input class="form-control mb-2" name="entidad_emplaco" placeholder="Entidad que emplacó">
<label class="form-label fw-semibold">Fecha de emplacado</label>
<input class="form-control mb-2" type="date" name="fecha_emplacado">
<label class="form-label fw-semibold">Fecha de actualización</label>
<input class="form-control mb-2" type="date" name="fecha_actualizacion">
<input class="form-control mb-2" name="estatus" placeholder="Estatus">
<textarea class="form-control mb-2" name="datos_complementarios" placeholder="Datos complementarios"></textarea>
<textarea class="form-control mb-3" name="observaciones" placeholder="Observaciones"></textarea>

<button class="btn btn-success">Guardar</button>
<a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>
</div>

</body>
</html>