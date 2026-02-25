<?php
require "../config/database.php";
$db = (new Database())->connect();

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: index.php"); exit; }

$stmt = $db->prepare("SELECT * FROM vehiculos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$v = $stmt->get_result()->fetch_assoc();

if ($_POST) {
    $stmt = $db->prepare("
        UPDATE vehiculos SET
            placa=?, niv=?, folio=?, constancia=?, nci=?,
            marca=?, modelo=?, anio=?, clase=?, tipo=?,
            puertas=?, pais_origen=?, version=?, desplazamiento=?,
            cilindros=?, ejes=?, planta_ensamble=?,
            datos_complementarios=?, institucion=?,
            fecha_inscripcion=?, hora_inscripcion=?,
            entidad_emplaco=?, fecha_emplacado=?,
            fecha_actualizacion=?, estatus=?, observaciones=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "ssssssssssssssssssssssssssi",
        $_POST['placa'], $_POST['niv'], $_POST['folio'], $_POST['constancia'], $_POST['nci'],
        $_POST['marca'], $_POST['modelo'], $_POST['anio'], $_POST['clase'], $_POST['tipo'],
        $_POST['puertas'], $_POST['pais_origen'], $_POST['version'], $_POST['desplazamiento'],
        $_POST['cilindros'], $_POST['ejes'], $_POST['planta_ensamble'],
        $_POST['datos_complementarios'], $_POST['institucion'],
        $_POST['fecha_inscripcion'], $_POST['hora_inscripcion'],
        $_POST['entidad_emplaco'], $_POST['fecha_emplacado'],
        $_POST['fecha_actualizacion'], $_POST['estatus'], $_POST['observaciones'],
        $id
    );

    $stmt->execute();
    header("Location: index.php");
    exit;
}
?>