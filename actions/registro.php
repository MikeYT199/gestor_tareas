<?php
session_start();
require_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO usuarios (nombre, correo, contrasena) VALUES (:nombre, :correo, :contrasena)";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':contrasena', $contrasena);

        if ($stmt->execute()) {
            $_SESSION['mensaje'] = "✅ Registro exitoso. Ahora inicia sesión.";
            header("Location: ../public/index.php");
            exit();
        } else {
            $_SESSION['error'] = "❌ Ocurrió un error al registrar el usuario.";
            header("Location: ../public/registro.php");
            exit();
        }
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Violación de restricción UNIQUE
            $_SESSION['error'] = "⚠️ Este correo ya está registrado.";
        } else {
            $_SESSION['error'] = "❌ Error en el registro: " . $e->getMessage();
        }
        header("Location: ../public/registro.php");
        exit();
    }
} else {
    header("Location: ../public/registro.php");
    exit();
}
