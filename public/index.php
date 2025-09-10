<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Login</title>
</head>
<body class="bg-gray-100 flex justify-center items-center h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-md w-full max-w-md">
        <h1 class="text-2xl font-bold text-center mb-6">Gestor de Tareas</h1>

        <!-- Mensaje de éxito -->
        <?php if (isset($_SESSION['mensaje'])): ?>
            <p class="text-green-500 text-center mb-4">
                <?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?>
            </p>
        <?php endif; ?>

        <!-- Mensaje de error -->
        <?php if (isset($_SESSION['error'])): ?>
            <p class="text-red-500 text-center mb-4">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </p>
        <?php endif; ?>

        <form action="../actions/login.php" method="POST" class="space-y-4">
            <input type="email" name="correo" placeholder="Correo" required class="w-full border rounded-lg p-2">
            <input type="password" name="contrasena" placeholder="Contraseña" required class="w-full border rounded-lg p-2">
            <button type="submit" class="w-full bg-blue-500 text-white p-2 rounded-lg hover:bg-blue-600">
                Iniciar Sesión
            </button>
        </form>

        <p class="text-center text-sm mt-4">
            ¿No tienes cuenta? <a href="registro.php" class="text-blue-600 hover:underline">Regístrate</a>
        </p>
    </div>
</body>
</html>
