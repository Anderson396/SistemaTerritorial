<?php
requireAdmin();

$db = conectar();
$error = '';
$success = '';

// Handle form actions
$accion = sanitizeInput($_REQUEST['accion'] ?? 'crear');
$nombre_rol = sanitizeInput($_REQUEST['nombre_rol'] ?? '');
$id_rol = sanitizeInput($_REQUEST['id_rol'] ?? '');

$botonFormulario = '';
$accionFormulario = '';
$colorFormulario = '';
$editableFormulario = '';

switch ($accion) {
    case "agregar":
        if (empty($nombre_rol)) {
            $error = 'El nombre del rol es requerido';
            $accion = 'crear';
        } else {
            $sql = "INSERT INTO rol (nombre_rol) VALUES (?)";
            $resultado = ejecutar($db, $sql, [$nombre_rol]);
            if ($resultado) {
                $success = 'Rol agregado exitosamente';
                $nombre_rol = '';
                $accion = 'crear';
            } else {
                $error = 'Error al agregar el rol';
                $accion = 'crear';
            }
        }
        break;
        
    case "editar":
        if (empty($nombre_rol) || empty($id_rol)) {
            $error = 'Datos incompletos para editar';
            $accion = 'modificar';
        } else {
            $sql = "UPDATE rol SET nombre_rol = ? WHERE id_rol = ?";
            $resultado = ejecutar($db, $sql, [$nombre_rol, $id_rol]);
            if ($resultado) {
                $success = 'Rol editado exitosamente';
                $nombre_rol = '';
                $id_rol = '';
                $accion = 'crear';
            } else {
                $error = 'Error al editar el rol';
                $accion = 'modificar';
            }
        }
        break;
        
    case "borrar":
        if (empty($id_rol)) {
            $error = 'ID del rol requerido para eliminar';
        } else {
            $sql = "DELETE FROM rol WHERE id_rol = ?";
            $resultado = ejecutar($db, $sql, [$id_rol]);
            if ($resultado) {
                $success = 'Rol eliminado exitosamente';
            } else {
                $error = 'Error al eliminar el rol. Puede tener usuarios asociados.';
            }
        }
        $accion = 'crear';
        $nombre_rol = '';
        $id_rol = '';
        break;
}

// Load role data for editing/deleting
if (in_array($accion, ['modificar', 'eliminar']) && $id_rol) {
    $sql = "SELECT * FROM rol WHERE id_rol = ?";
    $rol_data = obtenerUno($db, $sql, [$id_rol]);
    if ($rol_data) {
        $nombre_rol = $rol_data['nombre_rol'];
    }
}

// Set form configuration
$tituloFormulario = strtoupper($accion);
switch ($accion) {
    case "crear":
        $botonFormulario = "Agregar";
        $accionFormulario = "agregar";
        $colorFormulario = "blue";
        break;
    case "modificar":
        $botonFormulario = "Editar";
        $accionFormulario = "editar";
        $colorFormulario = "yellow";
        break;
    case "eliminar":
        $botonFormulario = "Eliminar";
        $accionFormulario = "borrar";
        $colorFormulario = "red";
        $editableFormulario = "disabled";
        break;
}

// Get all roles
$sql = "SELECT ROW_NUMBER() OVER (ORDER BY nombre_rol) as rol_numero, * FROM rol ORDER BY nombre_rol";
$roles = consultar($db, $sql);
?>

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Gestión de Roles</h1>
            <p class="mt-2 text-gray-600">Administrar los roles del sistema</p>
        </div>

        <!-- Messages -->
        <?php if ($error): ?>
            <div class="mb-6 rounded-md bg-red-50 p-4">
                <div class="flex">
                    <i class="fas fa-exclamation-circle text-red-400 mt-0.5"></i>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Error</h3>
                        <p class="mt-1 text-sm text-red-700"><?= htmlspecialchars($error) ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="mb-6 rounded-md bg-green-50 p-4">
                <div class="flex">
                    <i class="fas fa-check-circle text-green-400 mt-0.5"></i>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-green-800">Éxito</h3>
                        <p class="mt-1 text-sm text-green-700"><?= htmlspecialchars($success) ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form -->
            <div class="lg:col-span-1">
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">
                            <?= $tituloFormulario ?> ROL
                        </h3>
                    </div>
                    <form method="POST" class="p-6 space-y-4">
                        <input type="hidden" name="contenido" value="roles">
                        <input type="hidden" name="accion" value="<?= $accionFormulario ?>">
                        <?php if ($id_rol): ?>
                            <input type="hidden" name="id_rol" value="<?= $id_rol ?>">
                        <?php endif; ?>

                        <div>
                            <label for="nombre_rol" class="block text-sm font-medium text-gray-700 mb-2">
                                Nombre del Rol
                            </label>
                            <input type="text" 
                                   name="nombre_rol" 
                                   id="nombre_rol" 
                                   value="<?= htmlspecialchars($nombre_rol) ?>"
                                   <?= $editableFormulario ?>
                                   required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div class="flex space-x-3">
                            <a href="./?contenido=roles" 
                               class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-md text-center transition-colors">
                                Cancelar
                            </a>
                            <button type="submit" 
                                    class="flex-1 bg-<?= $colorFormulario ?>-600 hover:bg-<?= $colorFormulario ?>-700 text-white font-medium py-2 px-4 rounded-md transition-colors">
                                <?= $botonFormulario ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Roles List -->
            <div class="lg:col-span-2">
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">
                            Lista de Roles (<?= count($roles) ?>)
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <?php if (!empty($roles)): ?>
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            #
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Nombre del Rol
                                        </th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Acciones
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($roles as $rol): ?>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                <?= $rol['rol_numero'] ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    <?= htmlspecialchars($rol['nombre_rol']) ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                                <div class="flex justify-center space-x-2">
                                                    <a href="./?contenido=roles&accion=modificar&id_rol=<?= $rol['id_rol'] ?>" 
                                                       class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1 rounded text-xs transition-colors"
                                                       title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                        <span class="hidden sm:inline ml-1">Editar</span>
                                                    </a>
                                                    <a href="./?contenido=roles&accion=eliminar&id_rol=<?= $rol['id_rol'] ?>" 
                                                       class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs transition-colors"
                                                       title="Eliminar"
                                                       onclick="return confirm('¿Está seguro de eliminar este rol?')">
                                                        <i class="fas fa-trash"></i>
                                                        <span class="hidden sm:inline ml-1">Eliminar</span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="text-center py-8">
                                <i class="fas fa-user-tag text-gray-400 text-4xl mb-4"></i>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">No hay roles registrados</h3>
                                <p class="text-gray-500">Comience agregando el primer rol del sistema.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
