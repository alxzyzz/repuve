<?php
require "../config/database.php";
$db = (new Database())->connect();

/* Campos permitidos para búsqueda */
$campos = ['placa', 'niv', 'nci', 'folio_constancia'];
$campo = $valor = null;

/* Detectar el criterio */
foreach ($campos as $c) {
    if (!empty($_POST[$c])) {
        $campo = $c;
        $valor = trim($_POST[$c]);
        break;
    }
}

if (!$campo) {
    echo "<div class='alert alert-warning text-center'>Ingrese un criterio válido</div>";
    exit;
}

/* Consulta segura */
$sql = "SELECT * FROM vehiculos WHERE $campo = ? LIMIT 1";
$stmt = $db->prepare($sql);
$stmt->bind_param("s", $valor);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo "<div class='alert alert-danger text-center'>Sin resultados</div>";
    exit;
}

$v = $res->fetch_assoc();
?>

<!-- ================= TABLA INFORMACIÓN DEL VEHÍCULO ================= -->
<table class="table table-bordered align-middle mb-4">
    <tbody>
        <tr class="table-light">
            <th colspan="2">Información del Vehículo</th>
        </tr>
        <tr><th style="width:40%">Marca</th><td><?= $v['marca'] ?></td></tr>
        <tr><th>Modelo</th><td><?= $v['modelo'] ?></td></tr>
        <tr><th>Año modelo</th><td><?= $v['anio_modelo'] ?></td></tr>
        <tr><th>Clase</th><td><?= $v['clase'] ?></td></tr>
        <tr><th>Tipo</th><td><?= $v['tipo'] ?></td></tr>
        <tr><th>Versión</th><td><?= $v['version'] ?></td></tr>
        <tr><th>País de origen</th><td><?= $v['pais_origen'] ?></td></tr>
        <tr><th>Desplazamiento (cc/L)</th><td><?= $v['desplazamiento'] ?></td></tr>
        <tr><th>Número de cilindros</th><td><?= $v['cilindros'] ?></td></tr>
        <tr><th>Número de puertas</th><td><?= $v['puertas'] ?></td></tr>
        <tr><th>Número de ejes</th><td><?= $v['ejes'] ?></td></tr>
    </tbody>
</table>

<!-- ================= TABLA IDENTIFICACIÓN ================= -->
<table class="table table-bordered align-middle mb-4">
    <tbody>
        <tr class="table-light">
            <th colspan="2">Identificación</th>
        </tr>
        <tr><th style="width:40%">NIV</th><td><?= $v['niv'] ?></td></tr>
        <tr><th>NCI</th><td><?= $v['nci'] ?></td></tr>
        <tr><th>Placa</th><td><?= $v['placa'] ?></td></tr>
        <tr><th>Folio de Constancia</th><td><?= $v['folio_constancia'] ?></td></tr>
    </tbody>
</table>

<!-- ================= TABLA REGISTRO ================= -->
<table class="table table-bordered align-middle mb-4">
    <tbody>
        <tr class="table-light">
            <th colspan="2">Datos de Registro</th>
        </tr>
        <tr><th style="width:40%">Institución que lo inscribió</th><td><?= $v['institucion_inscribio'] ?></td></tr>
        <tr><th>Fecha de inscripción</th><td><?= $v['fecha_inscripcion'] ?> <?= $v['hora_inscripcion'] ?></td></tr>
        <tr><th>Entidad que emplacó</th><td><?= $v['entidad_emplaco'] ?></td></tr>
        <tr><th>Fecha de emplacado</th><td><?= $v['fecha_emplacado'] ?></td></tr>
        <tr><th>Última actualización</th><td><?= $v['fecha_actualizacion'] ?></td></tr>
    </tbody>
</table>

<!-- ================= OBSERVACIONES ================= -->
<?php if (!empty($v['observaciones'])): ?>
<table class="table table-bordered align-middle">
    <tbody>
        <tr class="table-light">
            <th>Observaciones</th>
        </tr>
        <tr>
            <td><?= nl2br($v['observaciones']) ?></td>
        </tr>
    </tbody>
</table>
<?php endif; ?>