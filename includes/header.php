<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$nombre_usuario = $_SESSION['nombre'] ?? "Usuario";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Gestor de Tareas</title>
</head>
<body class="bg-gray-100 min-h-screen flex">
    <!-- SIDEBAR -->
    <aside class="w-64 bg-white shadow-md flex flex-col p-4">
        <!-- Nombre de usuario -->
        <div class="flex items-center justify-between mb-6">
            <span class="font-bold text-lg">
                <?php echo htmlspecialchars($nombre_usuario); ?>
            </span>
        </div>

        <!-- Menú -->
        <nav class="flex flex-col space-y-2">
            <!-- Bandeja de entrada -->
            <a href="tareas.php"
               class="px-4 py-2 rounded-lg hover:bg-gray-200 flex items-center gap-2
               <?php echo !isset($_GET['filtro']) ? 'bg-blue-500 text-white' : ''; ?>">
                📥 Bandeja de entrada
            </a>

            <!-- 🔎 Filtros -->
            <a href="tareas.php?filtro=hoy"
               class="px-4 py-2 rounded-lg hover:bg-gray-200 flex items-center gap-2
               <?php echo (isset($_GET['filtro']) && $_GET['filtro']=='hoy') ? 'bg-blue-500 text-white' : ''; ?>">
                📅 Hoy
            </a>
            <a href="tareas.php?filtro=semana"
               class="px-4 py-2 rounded-lg hover:bg-gray-200 flex items-center gap-2
               <?php echo (isset($_GET['filtro']) && $_GET['filtro']=='semana') ? 'bg-blue-500 text-white' : ''; ?>">
                📆 Esta semana
            </a>
            <a href="tareas.php?filtro=alta"
               class="px-4 py-2 rounded-lg hover:bg-gray-200 flex items-center gap-2
               <?php echo (isset($_GET['filtro']) && $_GET['filtro']=='alta') ? 'bg-blue-500 text-white' : ''; ?>">
                🔥 Prioridad Alta
            </a>
            <a href="tareas.php?filtro=completadas"
               class="px-4 py-2 rounded-lg hover:bg-gray-200 flex items-center gap-2
               <?php echo (isset($_GET['filtro']) && $_GET['filtro']=='completadas') ? 'bg-blue-500 text-white' : ''; ?>">
                ✅ Completadas
            </a>

            <!-- Cerrar sesión -->
            <a href="logout.php"
               class="px-4 py-2 rounded-lg hover:bg-red-500 hover:text-white flex items-center gap-2 mt-6">
                🚪 Cerrar sesión
            </a>
        </nav>
    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="flex-1 p-6">
        <script>
            function scrollToForm() {
                const form = document.querySelector("#form");
                if (form) {
                    form.scrollIntoView({ behavior: "smooth" });
                } else {
                    window.location.href = "tareas.php#form";
                }
            }
        </script>
