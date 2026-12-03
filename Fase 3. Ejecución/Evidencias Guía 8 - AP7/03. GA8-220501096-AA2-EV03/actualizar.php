<?php
// =============================================
// RETO · PARTE C: actualizar.php
// =============================================

// 1. Incluye el archivo de conexión
require "conexion.php";

// 2. Lee los datos que llegan por POST:
//    id (conviértelo a entero), documento, nombre y programa (con trim)
$id = (int) ($_POST["id"] ?? 0);
$documento = trim($_POST["documento"] ?? "");
$nombre    = trim($_POST["nombre"] ?? "");
$programa  = trim($_POST["programa"] ?? "");

// 3. Valida que ningún campo esté vacío; si falta algo, redirige con un mensaje
if ($documento === "" || $nombre === "" || $programa === "") {
    header("Location: index.php?msg=" . urlencode("Todos los campos son obligatorios"));
    exit;
}

// 4. Actualiza con una consulta PREPARADA dentro de try / catch:
//    UPDATE aprendices SET documento = ?, nombre = ?, programa = ? WHERE id = ?
//    Ojo con los tipos en bind_param: tres textos y un entero
try {
    $stmt = $conn->prepare("UPDATE aprendices SET documento = ?, nombre = ?, programa = ? WHERE id = ?");
    $stmt->bind_param("sssi", $documento, $nombre, $programa, $id);
    $stmt->execute();

// 5. Redirige a index.php con un mensaje y termina con exit
    header("Location: index.php?msg=" . urlencode("Actualizado"));
    exit;
} catch (mysqli_sql_exception $e) {
    header("Location: index.php?msg=" . urlencode("Error: " . $e->getMessage()));
    exit;
}