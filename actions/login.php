<?php
session_start();
require_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo']);
    $contrasena = $_POST['contrasena'];

    try {
        $sql = "SELECT * FROM usuarios WHERE correo = :correo LIMIT 1";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':correo', $correo);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
            // Guardar datos de sesión
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['correo'] = $usuario['correo'];

            header("Location: ../public/tareas.php");
            exit();
        } else {
            $_SESSION['error'] = "⚠️ Correo o contraseña incorrectos.";
            header("Location: ../public/index.php");
            exit();
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "❌ Error en la base de datos: " . $e->getMessage();
        header("Location: ../public/index.php");
        exit();
    }
} else {
    header("Location: ../public/index.php");
    exit();
}
