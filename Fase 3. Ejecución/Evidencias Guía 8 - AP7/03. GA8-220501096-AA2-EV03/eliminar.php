<?php
// =============================================
// PASO 4: ELIMINAR (DELETE)
// Recibe el id por la URL: eliminar.php?id=3
// =============================================
require "conexion.php";

$id = (int) ($_GET["id"] ?? 0);   // (int) convierte a número entero

$stmt = $conn->prepare("DELETE FROM aprendices WHERE id = ?");
$stmt->bind_param("i", $id);      // i = integer
$stmt->execute();

header("Location: index.php?msg=" . urlencode("🗑️ Aprendiz eliminado"));
exit;
