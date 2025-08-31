<?php
requireAdmin();

$db = conectar();
$error = '';
$success = '';

// Handle form variables
$accion = sanitizeInput($_REQUEST['accion'] ?? 'crear');
$nombre_departamento = sanitizeInput($_REQUEST['nombre_departamento'] ?? '');
$id_departamento = sanitizeInput($_REQUEST['id_departamento'] ?? '');

$botonFormulario = '';
$accionFormulario = '';
$colorFormulario = '';
$editableFormulario = '';

// Process form actions
switch ($accion) {
    case "agregar":
        if (empty($nombre_departamento)) {
            $error = 'El nombre del departamento es requerido';
            $accion = 'crear';
        } else {
            $sql = "INSERT INTO departamento (nombre_departamento) VALUES (?)";
            $resultado = ejecutar($db, $sql, [$nombre_departamento]);
            if ($resultado) {
                $success = 'Departamento agregado exitosamente';
                $nombre_departamento = '';
                $accion = 'crear';
            } else {
                $error = 'Error al agregar el departamento';
                $accion = 'crear';
            }
        }
        break;
        
    case "editar":
        if (empty($nombre_departamento) || empty($id_departamento)) {
            $error = 'Datos incompletos para editar';
            $accion = 'modificar';
        } else {
            $sql = "UPDATE departamento SET nombre_departamento = ? WHERE id_departamento = ?";
            $resultado = ejecutar($db, $sql, [$nombre_departamento, $id_departamento]);
            if ($resultado) {
                $success = 'Departamento editado exitosamente';
                $nombre_departamento = '';
                $id_departamento = '';
                $accion = 'crear';
            } else {
                $error = 'Error al editar el departamento';
                $accion = 'modificar';
            }
        }
        break;
        
    case "borrar":
        if (empty($id_departamento)) {
            $error = 'ID del departamento requerido para eliminar';
        } else {
            $sql = "DELETE FROM departamento WHERE id_departamento = ?";
            $resultado = ejecutar($db, $sql, [$id_departamento]);
            if ($resultado) {
                $success = 'Departamento eliminado exitosamente';
            } else {
                $error = 'Error al eliminar el departamento. Puede tener municipios asociados.';
            }
        }
        $accion = 'crear';
        $nombre_departamento = '';
        $id_departamento = '';
        break;
}

// Load department data for editing/deleting
if (in_array($accion, ['modificar', 'eliminar']) && $id_departamento) {
    $sql = "SELECT * FROM departamento WHERE id_departamento = ?";
    $dept_data = obtenerUno($db, $sql, [$id_departamento]);
    if ($dept_data) {
        $nombre_departamento = $dept_data['nombre_departamento'];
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

// Get all departments with statistics
$sql = "SELECT d.*, 
               (SELECT COUNT(*) FROM municipio m WHERE m.id_departamento = d.id_departamento) as total_municipios,
               (SELECT COUNT(*) FROM persona p WHERE p.id_departamento_labora = d.id_departamento) as total_personas
        FROM departamento d 
        ORDER BY d.nombre_departamento";
$departamentos = consultar($db, $sql);
?>

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Gestión de Departamentos</h1>
            <p class="mt-2 text-gray-600">Administrar los departamentos del país</p>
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
                            <?= $tituloFormulario ?> DEPARTAMENTO
                        </h3>
                    </div>
                    <form method="POST" class="p-6 space-y-4">
                        <input type="hidden" name="contenido" value="departamentos">
                        <input type="hidden" name="accion" value="<?= $accionFormulario ?>">
                        <?php if ($id_departamento): ?>
                            <input type="hidden" name="id_departamento" value="<?= $id_departamento ?>">
                        <?php endif; ?>

                        <div>
                            <label for="nombre_departamento" class="block text-sm font-medium text-gray-700 mb-2">
                                Nombre del Departamento
                            </label>
                            <input type="text" 
                                   name="nombre_departamento" 
                                   id="nombre_departamento" 
                                   value="<?= htmlspecialchars($nombre_departamento) ?>"
                                   <?= $editableFormulario ?>
                                   required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div class="flex space-x-3">
                            <a href="./?contenido=departamentos" 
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

                <!-- Quick Stats -->
                <div class="mt-6 bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Estadísticas</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 gap-4">
                            <div class="text-center">
                                <div class="text-2xl font-bold text-blue-600"><?= count($departamentos) ?></div>
                                <div class="text-sm text-gray-500">Total Departamentos</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-green-600">
                                    <?= array_sum(array_column($departamentos, 'total_municipios')) ?>
                                </div>
                                <div class="text-sm text-gray-500">Total Municipios</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-purple-600">
                                    <?= array_sum(array_column($departamentos, 'total_personas')) ?>
                                </div>
                                <div class="text-sm text-gray-500">Personas Laborando</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Departments List -->
            <div class="lg:col-span-2">
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">
                            Lista de Departamentos (<?= count($departamentos) ?>)
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <?php if (!empty($departamentos)): ?>
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Nombre del Departamento
                                        </th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Municipios
                                        </th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Personas
                                        </th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Acciones
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($departamentos as $departamento): ?>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <i class="fas fa-map-marked-alt text-blue-500 mr-3"></i>
                                                    <div class="text-sm font-medium text-gray-900">
                                                        <?= htmlspecialchars($departamento['nombre_departamento']) ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                                    <?= number_format($departamento['total_municipios']) ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                    <?= number_format($departamento['total_personas']) ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                                <div class="flex justify-center space-x-2">
                                                    <a href="./?contenido=departamentos&accion=modificar&id_departamento=<?= $departamento['id_departamento'] ?>" 
                                                       class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1 rounded text-xs transition-colors"
                                                       title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                        <span class="hidden sm:inline ml-1">Editar</span>
                                                    </a>
                                                    <a href="./?contenido=municipios&filtro_departamento=<?= $departamento['id_departamento'] ?>" 
                                                       class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs transition-colors"
                                                       title="Ver Municipios">
                                                        <i class="fas fa-city"></i>
                                                        <span class="hidden sm:inline ml-1">Municipios</span>
                                                    </a>
                                                    <a href="./?contenido=departamentos&accion=eliminar&id_departamento=<?= $departamento['id_departamento'] ?>" 
                                                       class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs transition-colors"
                                                       title="Eliminar"
                                                       onclick="return confirm('¿Está seguro de eliminar este departamento?')">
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
                                <i class="fas fa-map-marked-alt text-gray-400 text-4xl mb-4"></i>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">No hay departamentos registrados</h3>
                                <p class="text-gray-500">Comience agregando el primer departamento del país.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
