<?php
require "../config/database.php";
$db = (new Database())->connect();
$rows = $db->query("SELECT * FROM vehiculos");
?>

<a href="crear.php" class="btn btn-success m-3">Nuevo</a>

<table class="table">
<tr>
<th>Placa</th><th>NIV</th><th>Acciones</th>
</tr>

<?php while ($r = $rows->fetch_assoc()): ?>
<tr>
<td><?= $r['placa'] ?></td>
<td><?= $r['niv'] ?></td>
<td>
<a href="editar.php?id=<?= $r['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
<a href="eliminar.php?id=<?= $r['id'] ?>" class="btn btn-danger btn-sm">Eliminar</a>
<a href="eliminar.php?id=<?= $r['id'] ?>"
   class="btn btn-danger btn-sm"
   onclick="return confirm('¿Eliminar este registro?')">
   Eliminar
</a>
</td>
</tr>
<?php endwhile ?>
</table>