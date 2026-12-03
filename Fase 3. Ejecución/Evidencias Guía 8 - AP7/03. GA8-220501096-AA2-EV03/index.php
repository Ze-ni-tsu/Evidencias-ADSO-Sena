<?php
// =============================================
// PASO 2: LISTAR (READ) + FORMULARIO (CREATE)
// =============================================
require "conexion.php";

// Consultamos todos los aprendices
$resultado = $conn->query("SELECT * FROM aprendices ORDER BY id DESC");

// Mensaje que llega por la URL después de guardar o eliminar
$mensaje = $_GET["msg"] ?? "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi primer CRUD</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>🎓 Registro de aprendices</h1>

    <?php if ($mensaje): ?>
        <p class="mensaje"><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>

    <!-- Formulario: los datos viajan a guardar.php por POST -->
    <form action="guardar.php" method="post">
        <input type="text" name="documento" placeholder="Documento" required>
        <input type="text" name="nombre"    placeholder="Nombre completo" required>
        <input type="text" name="programa"  placeholder="Programa" required>
        <button type="submit">Guardar</button>
    </form>
    
    <!-- Tabla con los datos que vienen de MySQL -->
    <table>
        <tr><th>ID</th><th>Documento</th><th>Nombre</th><th>Programa</th><th></th></tr>
        <?php while ($fila = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= $fila["id"] ?></td>
                <td><?= htmlspecialchars($fila["documento"]) ?></td>
                <td><?= htmlspecialchars($fila["nombre"]) ?></td>
                <td><?= htmlspecialchars($fila["programa"]) ?></td>
                <td>
                    <!-- TODO Parte A: agrega aquí el enlace ✏️ que abre editar.php con el id de la fila -->
                    <a href="editar.php?id=<?= $fila["id"] ?>">
                    ✏️
                    </a>
                </td>
                <td>
                    <a href="eliminar.php?id=<?= $fila["id"] ?>"
                        onclick="return confirm('¿Eliminar este aprendiz?')">🗑️
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <p class="total">Total: <?= $resultado->num_rows ?> aprendiz(es)</p>
</body>
</html>