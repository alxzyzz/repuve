<?php
require "../config/database.php";
$db = (new Database())->connect();

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: index.php"); exit; }

$stmt = $db->prepare("DELETE FROM vehiculos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: index.php");
exit;