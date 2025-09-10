<?php
session_start();
require_once("../config/db.php");

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../public/index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_tarea'])) {
    $id_tarea = $_POST['id_tarea'];
    $descripcion = trim($_POST['descripcion']);
    $prioridad = $_POST['prioridad'];
    $fecha_vencimiento = !empty($_POST['fecha_vencimiento']) ? $_POST['fecha_vencimiento'] : null;
    $estado = $_POST['estado'];

    $sql = "UPDATE tareas 
            SET descripcion = ?, prioridad = ?, fecha_vencimiento = ?, estado = ?, fecha_actualizacion = NOW()
            WHERE id_tareas = ? AND id_usuario = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([$descripcion, $prioridad, $fecha_vencimiento, $estado, $id_tarea, $_SESSION['id_usuario']]);

    header("Location: ../public/tareas.php");
    exit;
} else {
    header("Location: ../public/tareas.php");
    exit;
}
