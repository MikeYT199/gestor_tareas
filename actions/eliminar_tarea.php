<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../public/index.php");
    exit();
}

// Verificar que se haya enviado un ID
if (!isset($_POST['id_tareas'])) {
    $_SESSION['error'] = "ID de tarea no válido.";
    header("Location: ../public/tareas.php");
    exit();
}

$id_tarea = $_POST['id_tareas'];
$id_usuario = $_SESSION['id_usuario'];

// Borrar la tarea SOLO si pertenece al usuario actual
$stmt = $conexion->prepare("DELETE FROM tareas WHERE id_tareas = :id AND id_usuario = :usuario");
$stmt->bindParam(':id', $id_tarea);
$stmt->bindParam(':usuario', $id_usuario);

if ($stmt->execute()) {
    $_SESSION['mensaje'] = "🗑️ Tarea eliminada con éxito.";
} else {
    $_SESSION['error'] = "Error al eliminar la tarea.";
}

// Redirigir de nuevo a la lista de tareas
header("Location: ../public/tareas.php");
exit();
