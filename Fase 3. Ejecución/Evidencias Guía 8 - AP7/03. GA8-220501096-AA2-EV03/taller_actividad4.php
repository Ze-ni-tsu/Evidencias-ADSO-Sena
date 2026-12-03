$conn = new mysqli("localhost", "root", "", "sena_clase");

$stmt = $conn->prepare("DELETE FROM aprendices WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

while ($fila = $resultado->fetch_assoc()) {
    echo htmlspecialchars($fila["nombre"]);
}