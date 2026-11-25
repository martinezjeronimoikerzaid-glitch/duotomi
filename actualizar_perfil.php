<?php
session_start();
require_once 'conexion.php';

header('Content-Type: application/json; charset=UTF-8');

if (!isset($_SESSION['id_usuario'])) {
    echo json_encode([
        'success' => false,
        'mensaje' => 'No hay sesión iniciada'
    ]);
    exit();
}

$id_usuario =$_SESSION['id_usuario'];

$sql = "
SELECT
    u.nombre,
    u.email,
    u.nivel,
    u.pais,
    COALESCE(p.porcentaje, 0) AS porcentaje,
    COALESCE(p.experiencia, 0) AS experiencia,
    COALESCE(p.racha, 0) AS racha,
    p.fecha_registro,
    p.id_curso,
    c.nombre AS nombre_curso
FROM usuario u
LEFT JOIN progreso p ON u.id_usuario = p.id_usuario
LEFT JOIN curso c ON p.id_curso = c.id_curso
WHERE u.id_usuario = ?
LIMIT 1
";

$stmt =$conn->prepare($sql);$stmt->bind_param("i", $id_usuario);$stmt->execute();
$resultado =$stmt->get_result();

if ($fila =$resultado->fetch_assoc()) {
    echo json_encode([
        'success' => true,
        'datos' => $fila
    ]);
} else {
    echo json_encode([
        'success' => false,
        'mensaje' => 'Perfil no encontrado'
    ]);
}

$stmt->close();$conn->close();
?>