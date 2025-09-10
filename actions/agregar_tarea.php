<?php
session_start();

// Muestra errores mientras depuramos (quitar en producción)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Ajusta la ruta según tu estructura: este archivo asume /actions y /config al mismo nivel
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['id_usuario'])) {
    $_SESSION['error'] = "No has iniciado sesión.";
    header("Location: ../public/index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = "Acceso inválido.";
    header("Location: ../public/tareas.php");
    exit();
}

// Recibir y sanitizar datos
$descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';
$prioridad = isset($_POST['prioridad']) ? $_POST['prioridad'] : 'Media';
$fecha_vencimiento_raw = isset($_POST['fecha_vencimiento']) ? trim($_POST['fecha_vencimiento']) : '';
$fecha_vencimiento = ($fecha_vencimiento_raw === '') ? null : $fecha_vencimiento_raw;
$id_usuario = (int) $_SESSION['id_usuario'];

// Validaciones básicas
if ($descripcion === '') {
    $_SESSION['error'] = "⚠️ La descripción de la tarea es obligatoria.";
    header("Location: ../public/tareas.php");
    exit();
}
if (mb_strlen($descripcion) > 255) {
    $_SESSION['error'] = "⚠️ La descripción no puede superar 255 caracteres.";
    header("Location: ../public/tareas.php");
    exit();
}

try {
    $sql = "INSERT INTO tareas (descripcion, prioridad, fecha_vencimiento, id_usuario)
            VALUES (:descripcion, :prioridad, :fecha_vencimiento, :id_usuario)";
    $stmt = $conexion->prepare($sql);

    $stmt->bindValue(':descripcion', $descripcion, PDO::PARAM_STR);
    $stmt->bindValue(':prioridad', $prioridad, PDO::PARAM_STR);

    if ($fecha_vencimiento === null) {
        $stmt->bindValue(':fecha_vencimiento', null, PDO::PARAM_NULL);
    } else {
        // Aseguramos formato aceptable para MySQL (la entrada viene de datetime-local)
        $stmt->bindValue(':fecha_vencimiento', $fecha_vencimiento, PDO::PARAM_STR);
    }

    $stmt->bindValue(':id_usuario', $id_usuario, PDO::PARAM_INT);

    if ($stmt->execute()) {
        $_SESSION['mensaje'] = "✅ Tarea agregada con éxito.";
    } else {
        $err = $stmt->errorInfo();
        $_SESSION['error'] = "❌ No se pudo agregar la tarea. SQLSTATE: {$err[0]} - {$err[2]}";
    }

} catch (PDOException $e) {
    // Mensaje de error claro para depuración
    $_SESSION['error'] = "❌ Error en la base de datos: " . $e->getMessage();
}

// Volver a la lista de tareas
header("Location: ../public/tareas.php");
exit();
