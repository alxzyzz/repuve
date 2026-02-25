<?php
require "../config/database.php";
$db = (new Database())->connect();

$campos = ['placa', 'niv', 'nci', 'folio_constancia'];

$campo = null;
$valor = null;

foreach ($campos as $c) {
    if (!empty($_POST[$c])) {
        $campo = $c;
        $valor = trim($_POST[$c]);
        break;
    }
}

if (!$campo) {
    echo "<tr><td colspan='6' class='text-center'>Ingrese un criterio</td></tr>";
    exit;
}

$stmt = $db->prepare("SELECT * FROM vehiculos WHERE $campo = ?");
$stmt->bind_param("s", $valor);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo "<tr><td colspan='6' class='text-center'>Sin resultados</td></tr>";
    exit;
}

while ($v = $res->fetch_assoc()) {
    echo "<tr>
        <td>{$v['placa']}</td>
        <td>{$v['niv']}</td>
        <td>{$v['marca']}</td>
        <td>{$v['modelo']}</td>
        <td>{$v['anio_modelo']}</td>
        <td>ENCONTRADO</td>
    </tr>";
}