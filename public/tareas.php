<?php
require_once "../config/db.php";
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

// 🚀 Detectar filtro desde el sidebar
$filtro = $_GET['filtro'] ?? null;

$sql = "SELECT * FROM tareas WHERE id_usuario = :id";
$params = [":id" => $id_usuario];

switch ($filtro) {
    case "hoy":
        $sql .= " AND DATE(fecha_vencimiento) = CURDATE()";
        break;
    case "semana":
        $sql .= " AND YEARWEEK(fecha_vencimiento, 1) = YEARWEEK(CURDATE(), 1)";
        break;
    case "alta":
        $sql .= " AND prioridad = 'Alta'";
        break;
    case "completadas":
        $sql .= " AND completada = 1";
        break;
    case "pendientes":
        $sql .= " AND completada = 0";
        break;
    default:
        // todas las tareas
        break;
}

$sql .= " ORDER BY fecha_creacion DESC";

$stmt = $conexion->prepare($sql);
$stmt->execute($params);
$tareas = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "../includes/header.php";
?>

<!-- Título -->
<h1 class="text-3xl font-bold mb-6">
    <?php
    switch ($filtro) {
        case "hoy": echo "📅 Tareas de Hoy"; break;
        case "semana": echo "📆 Esta Semana"; break;
        case "alta": echo "🔥 Prioridad Alta"; break;
        case "completadas": echo "✅ Completadas"; break;
        case "pendientes": echo "🕒 Pendientes"; break;
        default: echo "📥 Bandeja de entrada"; break;
    }
    ?>
</h1>

<!-- Mensajes -->
<?php if (isset($_SESSION['mensaje'])): ?>
    <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4 text-center">
        <?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4 text-center">
        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

<?php if (empty($tareas)): ?>
    <!-- Si no hay tareas -->
    <div id="intro-text" class="flex flex-col items-center justify-center h-64 text-center">
        <h2 class="text-xl font-semibold mb-2">Captura ahora, planifica después</h2>
        <p class="text-gray-600 max-w-xs mb-4">
            La Bandeja de entrada es el lugar ideal para añadir tus tareas de forma rápida.
            Libera tu mente ahora, organiza después.
        </p>
        <button id="mostrar-formulario" class="px-4 py-2 rounded-lg bg-green-500 text-white hover:bg-green-600">
            + Añadir Tarea
        </button>
    </div>
    <div id="formulario-tarea" class="hidden">
        <!-- Formulario para agregar nueva tarea -->
        <div class="max-w-3xl mx-auto mt-10 bg-white border border-gray-300 rounded-xl shadow p-6">
            <h2 class="text-2xl font-bold mb-4">Añadir Tarea</h2>
            <form id="form-agregar-tarea" action="../actions/agregar_tarea.php" method="POST" class="space-y-4">
                <input type="text" name="descripcion" placeholder="Título de la tarea..." required
                       class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-400 outline-none">

                <div class="grid grid-cols-2 gap-4">
                    <select name="prioridad" class="border rounded-lg p-2">
                        <option value="Baja">Baja</option>
                        <option value="Media" selected>Media</option>
                        <option value="Alta">Alta</option>
                    </select>
                    <input type="datetime-local" name="fecha_vencimiento" class="border rounded-lg p-2">
                </div>

                <div class="flex justify-end gap-2 mt-6">
                    <button type="button" id="cancelar-formulario" class="px-3 py-1 rounded-lg bg-white border border-gray-300 text-gray-700 text-sm hover:bg-gray-100">
                        Cancelar
                    </button>
                    <button type="submit" class="px-3 py-1 rounded-lg bg-green-500 text-white text-sm hover:bg-green-600">
                        + Agregar Tarea
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script>
        document.getElementById('mostrar-formulario').onclick = function() {
            document.getElementById('intro-text').style.display = 'none';
            document.getElementById('formulario-tarea').style.display = 'block';
        };
        document.getElementById('cancelar-formulario').onclick = function() {
            document.getElementById('formulario-tarea').style.display = 'none';
            document.getElementById('intro-text').style.display = 'flex';
        };
    </script>

<?php else: ?>
    <!-- Lista de tareas -->
    <ul class="space-y-2">
        <?php foreach ($tareas as $t): ?>
            <li class="border p-3 rounded-lg flex justify-between items-center <?php echo $t['completada'] ? 'bg-green-50' : ''; ?>">
                <div>
                    <p class="font-medium <?php echo $t['completada'] ? 'line-through text-gray-500' : ''; ?>">
                        <?php echo htmlspecialchars($t['descripcion']); ?>
                    </p>
                    <p class="text-sm text-gray-500">
                        Prioridad: <?php echo $t['prioridad']; ?>
                        <?php if (!empty($t['fecha_vencimiento'])): ?>
                            | Vence: <?php echo date("d/m/Y H:i", strtotime($t['fecha_vencimiento'])); ?>
                        <?php endif; ?>
                    </p>
                </div>
                <div class="flex gap-2">
                    <form action="../actions/completar_tarea.php" method="POST">
                        <input type="hidden" name="id_tareas" value="<?php echo $t['id_tareas']; ?>">
                        <button type="submit" class="text-sm px-3 py-1 rounded-lg <?php echo $t['completada'] ? 'bg-yellow-400' : 'bg-blue-500'; ?> text-white">
                            <?php echo $t['completada'] ? 'Desmarcar' : 'Completar'; ?>
                        </button>
                    </form>
                    <a href="tareas.php?editar=<?php echo $t['id_tareas']; ?>" 
                       class="text-sm px-3 py-1 rounded-lg bg-yellow-500 text-white">
                       ✏ Editar
                    </a>
                    <form action="../actions/eliminar_tarea.php" method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar esta tarea?')">
                        <input type="hidden" name="id_tareas" value="<?php echo $t['id_tareas']; ?>">
                        <button type="submit" class="text-sm px-3 py-1 rounded-lg bg-red-500 text-white">
                            🗑 Eliminar
                        </button>
                    </form>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>

    <!-- Formulario para agregar nueva tarea -->
    <div class="max-w-3xl mx-auto mt-10 bg-white border border-gray-300 rounded-xl shadow p-6" id="form">
        <h2 class="text-2xl font-bold mb-4">Añadir Tarea</h2>
        <form id="form-agregar-tarea" action="../actions/agregar_tarea.php" method="POST" class="space-y-4">
            <input type="text" name="descripcion" placeholder="Título de la tarea..." required
                   class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-blue-400 outline-none">

            <div class="grid grid-cols-2 gap-4">
                <select name="prioridad" class="border rounded-lg p-2">
                    <option value="Baja">Baja</option>
                    <option value="Media" selected>Media</option>
                    <option value="Alta">Alta</option>
                </select>
                <input type="datetime-local" name="fecha_vencimiento" class="border rounded-lg p-2">
            </div>

            <div class="flex justify-end gap-2 mt-6">
                <a href="tareas.php" class="px-3 py-1 rounded-lg bg-white border border-gray-300 text-gray-700 text-sm hover:bg-gray-100">
                    Cancelar
                </a>
                <button type="submit" class="px-3 py-1 rounded-lg bg-green-500 text-white text-sm hover:bg-green-600">
                    + Agregar Tarea
                </button>
            </div>
        </form>
    </div>
<?php endif; ?>

<?php
// 🚀 Formulario de edición
if (isset($_GET['editar'])) {
    $id_tarea = $_GET['editar'];
    $stmt = $conexion->prepare("SELECT * FROM tareas WHERE id_tareas = ? AND id_usuario = ?");
    $stmt->execute([$id_tarea, $_SESSION['id_usuario']]);
    $tarea = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($tarea):
?>
    <div class="max-w-3xl mx-auto mt-10 bg-yellow-50 border border-yellow-300 rounded-xl shadow p-6">
        <h2 class="text-2xl font-bold mb-4">Editar Tarea</h2>
        <form action="../actions/editar_tarea.php" method="POST" class="space-y-4">
            <input type="hidden" name="id_tarea" value="<?php echo $tarea['id_tareas']; ?>">

            <input type="text" name="descripcion" class="w-full border rounded-lg p-2"
                   value="<?php echo htmlspecialchars($tarea['descripcion']); ?>" required>

            <div class="grid grid-cols-2 gap-4">
                <select name="prioridad" class="border rounded-lg p-2">
                    <option value="Baja" <?php if ($tarea['prioridad']=="Baja") echo "selected"; ?>>Baja</option>
                    <option value="Media" <?php if ($tarea['prioridad']=="Media") echo "selected"; ?>>Media</option>
                    <option value="Alta" <?php if ($tarea['prioridad']=="Alta") echo "selected"; ?>>Alta</option>
                </select>

                <input type="datetime-local" name="fecha_vencimiento" class="border rounded-lg p-2"
                       value="<?php echo $tarea['fecha_vencimiento'] ? date('Y-m-d\TH:i', strtotime($tarea['fecha_vencimiento'])) : ''; ?>">
            </div>

            <select name="estado" class="border rounded-lg p-2 w-full">
                <option value="Pendiente" <?php if ($tarea['estado']=="Pendiente") echo "selected"; ?>>Pendiente</option>
                <option value="En progreso" <?php if ($tarea['estado']=="En progreso") echo "selected"; ?>>En progreso</option>
                <option value="Completada" <?php if ($tarea['estado']=="Completada") echo "selected"; ?>>Completada</option>
            </select>

            <div class="flex justify-end gap-2 mt-6">
                <a href="tareas.php" class="px-3 py-1 rounded-lg bg-white border border-gray-300 text-gray-700 text-sm hover:bg-gray-100">
                    Cancelar
                </a>
                <button type="submit" class="px-3 py-1 rounded-lg bg-yellow-500 text-white text-sm hover:bg-yellow-600">
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>
<?php
    endif;
}
?>

<?php include "../includes/footer.php"; ?>
