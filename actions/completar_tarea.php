<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['id_usuario'])) {
    $_SESSION['error'] = "No has iniciado sesión.";
    header("Location: ../public/index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id_tareas'])) {
    $_SESSION['error'] = "Acceso inválido.";
    header("Location: ../public/tareas.php");
    exit();
}

$id_tareas = (int) $_POST['id_tareas'];
$id_usuario = (int) $_SESSION['id_usuario'];

try {
    // Obtenemos el estado actual de la tarea para este usuario
    $sql = "SELECT completada FROM tareas WHERE id_tareas = :id AND id_usuario = :usuario";
    $stmt = $conexion->prepare($sql);
    $stmt->bindValue(':id', $id_tareas, PDO::PARAM_INT);
    $stmt->bindValue(':usuario', $id_usuario, PDO::PARAM_INT);
    $stmt->execute();

    $tarea = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$tarea) {
        $_SESSION['error'] = "❌ No se encontró la tarea o no te pertenece.";
        header("Location: ../public/tareas.php");
        exit();
    }

    // Invertimos el estado de completada (0 → 1, 1 → 0)
    $nuevo_estado = $tarea['completada'] ? 0 : 1;

    $update = $conexion->prepare("UPDATE tareas SET completada = :nuevo_estado WHERE id_tareas = :id AND id_usuario = :usuario");
    $update->bindValue(':nuevo_estado', $nuevo_estado, PDO::PARAM_INT);
    $update->bindValue(':id', $id_tareas, PDO::PARAM_INT);
    $update->bindValue(':usuario', $id_usuario, PDO::PARAM_INT);

    if ($update->execute()) {
        $_SESSION['mensaje'] = $nuevo_estado 
            ? "✅ Tarea marcada como completada."
            : "🔄 Tarea desmarcada.";
    } else {
        $_SESSION['error'] = "❌ No se pudo actualizar el estado de la tarea.";
    }

} catch (PDOException $e) {
    $_SESSION['error'] = "❌ Error en la base de datos: " . $e->getMessage();
}

header("Location: ../public/tareas.php");
exit();
