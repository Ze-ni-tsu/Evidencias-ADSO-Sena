<?php
// =============================================
// PASO 3: GUARDAR (CREATE)
// Recibe los datos del formulario y hace INSERT
// =============================================
require "conexion.php";

// 1. Leer los datos que llegan por POST (y quitar espacios)
$documento = trim($_POST["documento"] ?? "");
$nombre    = trim($_POST["nombre"] ?? "");
$programa  = trim($_POST["programa"] ?? "");

// 2. Validar en el servidor (el "required" del HTML se puede saltar)
if ($documento === "" || $nombre === "" || $programa === "") {
    header("Location: index.php?msg=" . urlencode("Todos los campos son obligatorios"));
    exit;
}

// 3. Consulta PREPARADA: los ? se reemplazan de forma segura
try {
    $sql  = "INSERT INTO aprendices (documento, nombre, programa) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $documento, $nombre, $programa); // s = string
    $stmt->execute();
    $msg = "✅ Aprendiz guardado";
} catch (mysqli_sql_exception $e) {
    // 1062 = el documento ya existe (campo UNIQUE)
    $msg = $e->getCode() == 1062 ? "⚠️ Ese documento ya está registrado" : "Error: " . $e->getMessage();
}

// 4. Volver al listado
header("Location: index.php?msg=" . urlencode($msg));
exit;
