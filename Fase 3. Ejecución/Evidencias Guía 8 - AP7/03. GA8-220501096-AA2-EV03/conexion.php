<?php
// =============================================
// PASO 1: CONEXIÓN A LA BASE DE DATOS
// Este archivo se incluye en todas las páginas.
// =============================================

$host     = "localhost";   // servidor de MySQL
$usuario  = "root";        // usuario por defecto de XAMPP
$clave    = "";            // en XAMPP la clave viene vacía
$baseDatos = "sena_clase";

// Si algo falla, mysqli lanzará un error que podemos atrapar
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $usuario, $clave, $baseDatos);
    $conn->set_charset("utf8mb4"); // para que se vean bien tildes y ñ
} catch (mysqli_sql_exception $e) {
    die("❌ Error de conexión: " . $e->getMessage());
}
