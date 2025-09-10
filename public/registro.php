<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Registro</title>
</head>
<body class="bg-gray-100 flex justify-center items-center h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-md w-full max-w-md">
        <h1 class="text-2xl font-bold text-center mb-6">Registro de Usuario</h1>

        <?php if (isset($_SESSION['mensaje'])): ?>
            <p class="text-green-500 text-center mb-4">
                <?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?>
            </p>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <p class="text-red-500 text-center mb-4">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </p>
        <?php endif; ?>

        <form action="../actions/registro.php" method="POST" class="space-y-4">
            <!-- Nombre -->
            <div>
                <label for="nombre" class="block text-sm font-medium text-gray-700">Nombre</label>
                <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" required
                       value="<?php echo isset($_SESSION['old_nombre']) ? htmlspecialchars($_SESSION['old_nombre']) : ''; ?>"
                       class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-400 outline-none">
            </div>

            <!-- Correo -->
            <div>
                <label for="correo" class="block text-sm font-medium text-gray-700">Correo</label>
                <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" required
                       value="<?php echo isset($_SESSION['old_correo']) ? htmlspecialchars($_SESSION['old_correo']) : ''; ?>"
                       class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-400 outline-none">
            </div>

            <!-- Contraseña -->
            <div>
                <label for="contrasena" class="block text-sm font-medium text-gray-700">Contraseña</label>
                <input type="password" id="contrasena" name="contrasena" placeholder="********" required
                       class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-400 outline-none">
            </div>

            <!-- Botón -->
            <button type="submit" class="w-full bg-green-500 text-white p-2 rounded-lg hover:bg-green-600 transition">
                Registrarse
            </button>
        </form>

        <p class="text-center text-sm mt-4">
            ¿Ya tienes cuenta?
            <a href="index.php" class="text-blue-600 hover:underline">Inicia Sesión</a>
        </p>
    </div>
</body>
</html>
<?php
// Limpiar datos antiguos de sesión para no volver a rellenar campos
unset($_SESSION['old_nombre'], $_SESSION['old_correo']);
?>
