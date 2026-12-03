<?php
// =============================================
// RETO · PARTE B: editar.php
// =============================================

// 1. Incluye el archivo de conexión
require "conexion.php";

// 2. Lee el id que llega por la URL (editar.php?id=3) y conviértelo a entero
$id = (int) $_GET["id"];

// 3. Busca el aprendiz con una consulta PREPARADA:
//    SELECT * FROM aprendices WHERE id = ?
$stmt = $conn->prepare("SELECT * FROM aprendices WHERE id = ?");
//    (prepare → bind_param → execute → get_result()->fetch_assoc())
$stmt->bind_param("i", $id);
$stmt->execute();
$aprendiz = $stmt->get_result()->fetch_assoc();
?>

// 4. Si no existe, redirige a index.php y termina con exit

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar aprendiz</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>✏️ Editar aprendiz</h1>

    <!-- 5. Formulario que envía a actualizar.php por POST con:
        - un input OCULTO (hidden) con el id
        - los inputs documento, nombre y programa con su valor actual
            (usa htmlspecialchars para imprimir cada valor) -->
    <form action="actualizar.php" method="post">
        <input type="hidden" name="id" value="<?= $aprendiz["id"] ?>">
        <input type="text" name="documento" value="<?= htmlspecialchars($aprendiz["documento"]) ?>" required>
        <input type="text" name="nombre" value="<?= htmlspecialchars($aprendiz["nombre"]) ?>" required>
        <input type="text" name="programa" value="<?= htmlspecialchars($aprendiz["programa"]) ?>" required>
        <button type="submit">Actualizar</button>
    </form>

    <p><a href="index.php">⬅ Volver</a></p>
</body>
</html>