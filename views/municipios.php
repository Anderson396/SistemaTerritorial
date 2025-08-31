<?php
requireAdmin();

$db = conectar();
$error = '';
$success = '';

// Handle form variables
$accion = sanitizeInput($_REQUEST['accion'] ?? 'crear');
$nombre_municipio = sanitizeInput($_REQUEST['nombre_municipio'] ?? '');
$id_municipio = sanitizeInput($_REQUEST['id_municipio'] ?? '');
$id_departamento = sanitizeInput($_REQUEST['id_departamento'] ?? '');
$filtro_departamento = sanitizeInput($_REQUEST['filtro_departamento'] ?? '');

$botonFormulario = '';
$accionFormulario = '';
$colorFormulario = '';
$editableFormulario = '';

// Process form actions
switch ($accion) {
    case "agregar":
        if (empty($nombre_municipio) || empty($id_departamento)) {
            $error = 'El nombre del municipio y departamento son requeridos';
            $accion = 'crear';
        } else {
            $sql = "INSERT INTO municipio (nombre_municipio, id_departamento) VALUES (?, ?)";
            $resultado = ejecutar($db, $sql, [$nombre_municipio, $id_departamento]);
            if ($resultado) {
                $success = 'Municipio agregado exitosamente';
                $nombre_municipio = '';
                $accion = 'crear';
            } else {
                $error = 'Error al agregar el municipio';
                $accion = 'crear';
            }
        }
        break;
        
    case "editar":
        if (empty($nombre_municipio) || empty($id_municipio) || empty($id_departamento)) {
            $error = 'Datos incompletos para editar';
            $accion = 'modificar';
        } else {
            $sql = "UPDATE municipio SET nombre_municipio = ?, id_departamento = ? WHERE id_municipio = ?";
            $resultado = ejecutar($db, $sql, [$nombre_municipio, $id_departamento, $id_municipio]);
            if ($resultado) {
                $success = 'Municipio editado exitosamente';
                $nombre_municipio = '';
                $id_municipio = '';
                $accion = 'crear';
            } else {
                $error = 'Error al editar el municipio';
                $accion = 'modificar';
            }
        }
        break;
        
    case "borrar":
        if (empty($id_municipio)) {
            $error = 'ID del municipio requerido para eliminar';
        } else {
            $sql = "DELETE FROM municipio WHERE id_municipio = ?";
            $resultado = ejecutar($db, $sql, [$id_municipio]);
            if ($resultado) {
                $success = 'Municipio eliminado exitosamente';
            } else {
                $error = 'Error al eliminar el municipio. Puede tener distritos asociados.';
            }
        }
        $accion = 'crear';
        $nombre_municipio = '';
        $id_municipio = '';
        break;
}

// Load municipality data for editing/deleting
if (in_array($accion, ['modificar', 'eliminar']) && $id_municipio) {
    $sql = "SELECT * FROM municipio WHERE id_municipio = ?";
    $muni_data = obtenerUno($db, $sql, [$id_municipio]);
    if ($muni_data) {
        $nombre_municipio = $muni_data['nombre_municipio'];
        $id_departamento = $muni_data['id_departamento'];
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

// Get departments for dropdown
$departamentos = consultar($db, "SELECT * FROM departamento ORDER BY nombre_departamento");

// Get municipalities with department info
$sql = "SELECT m.*, d.nombre_departamento,
               (SELECT COUNT(*) FROM distrito dist WHERE dist.id_municipio = m.id_municipio) as total_distritos
        FROM municipio m 
        LEFT JOIN departamento d ON m.id_departamento = d.id_departamento";

$where_conditions = [];
$params = [];

if ($filtro_departamento) {
    $where_conditions[] = "m.id_departamento = ?";
    $params[] = $filtro_departamento;
}

if (!empty($where_conditions)) {
    $sql .= " WHERE " . implode(" AND ", $where_conditions);
}

$sql .= " ORDER BY d.nombre_departamento, m.nombre_municipio";
$municipios = consultar($db, $sql, $params);

// Get selected department name for filter
$departamento_filtrado = '';
if ($filtro_departamento) {
    $dept_data = obtenerUno($db, "SELECT nombre_departamento FROM departamento WHERE id_departamento = ?", [$filtro_departamento]);
    $departamento_filtrado = $dept_data['nombre_departamento'] ?? '';
}
?>

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Gestión de Municipios</h1>
            <p class="mt-2 text-gray-600">
                Administrar los municipios del país
                <?php if ($departamento_filtrado): ?>
                    - Filtrado por: <?= htmlspecialchars($departamento_filtrado) ?>
                <?php endif; ?>
            </p>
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

        <!-- Filter and Actions -->
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
            <div class="flex space-x-3">
                <form method="GET" class="flex space-x-3">
                    <input type="hidden" name="contenido" value="municipios">
                    <select name="filtro_departamento" 
                            onchange="this.form.submit()"
                            class="px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Todos los departamentos</option>
                        <?php foreach ($departamentos as $dept): ?>
                            <option value="<?= $dept['id_departamento'] ?>" <?= $filtro_departamento == $dept['id_departamento'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($dept['nombre_departamento']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
                <?php if ($filtro_departamento): ?>
                    <a href="./?contenido=municipios" 
                       class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-2 rounded-md text-sm transition-colors">
                        Limpiar Filtro
                    </a>
                <?php endif; ?>
            </div>
            
            <div class="flex space-x-3">
                <a href="./?contenido=departamentos" 
                   class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm transition-colors">
                    <i class="fas fa-map-marked-alt mr-2"></i>Departamentos
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form -->
            <div class="lg:col-span-1">
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">
                            <?= $tituloFormulario ?> MUNICIPIO
                        </h3>
                    </div>
                    <form method="POST" class="p-6 space-y-4">
                        <input type="hidden" name="contenido" value="municipios">
                        <input type="hidden" name="accion" value="<?= $accionFormulario ?>">
                        <?php if ($filtro_departamento): ?>
                            <input type="hidden" name="filtro_departamento" value="<?= $filtro_departamento ?>">
                        <?php endif; ?>
                        <?php if ($id_municipio): ?>
                            <input type="hidden" name="id_municipio" value="<?= $id_municipio ?>">
                        <?php endif; ?>

                        <div>
                            <label for="id_departamento" class="block text-sm font-medium text-gray-700 mb-2">
                                Departamento *
                            </label>
                            <select name="id_departamento" 
                                    id="id_departamento" 
                                    <?= $editableFormulario ?>
                                    required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Seleccionar departamento</option>
                                <?php foreach ($departamentos as $dept): ?>
                                    <option value="<?= $dept['id_departamento'] ?>" 
                                            <?= ($id_departamento == $dept['id_departamento'] || $filtro_departamento == $dept['id_departamento']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($dept['nombre_departamento']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label for="nombre_municipio" class="block text-sm font-medium text-gray-700 mb-2">
                                Nombre del Municipio *
                            </label>
                            <input type="text" 
                                   name="nombre_municipio" 
                                   id="nombre_municipio" 
                                   value="<?= htmlspecialchars($nombre_municipio) ?>"
                                   <?= $editableFormulario ?>
                                   required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div class="flex space-x-3">
                            <a href="./?contenido=municipios<?= $filtro_departamento ? '&filtro_departamento=' . $filtro_departamento : '' ?>" 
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
                                <div class="text-2xl font-bold text-blue-600"><?= count($municipios) ?></div>
                                <div class="text-sm text-gray-500">
                                    <?= $filtro_departamento ? 'Municipios en ' . $departamento_filtrado : 'Total Municipios' ?>
                                </div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-green-600">
                                    <?= array_sum(array_column($municipios, 'total_distritos')) ?>
                                </div>
                                <div class="text-sm text-gray-500">Total Distritos</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Municipalities List -->
            <div class="lg:col-span-2">
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">
                            Lista de Municipios (<?= count($municipios) ?>)
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <?php if (!empty($municipios)): ?>
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Municipio
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Departamento
                                        </th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Distritos
                                        </th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Acciones
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($municipios as $municipio): ?>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <i class="fas fa-city text-blue-500 mr-3"></i>
                                                    <div class="text-sm font-medium text-gray-900">
                                                        <?= htmlspecialchars($municipio['nombre_municipio']) ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                <?= htmlspecialchars($municipio['nombre_departamento']) ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                                    <?= number_format($municipio['total_distritos']) ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                                <div class="flex justify-center space-x-2">
                                                    <a href="./?contenido=municipios&accion=modificar&id_municipio=<?= $municipio['id_municipio'] ?><?= $filtro_departamento ? '&filtro_departamento=' . $filtro_departamento : '' ?>" 
                                                       class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1 rounded text-xs transition-colors"
                                                       title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                        <span class="hidden sm:inline ml-1">Editar</span>
                                                    </a>
                                                    <a href="./?contenido=distritos&filtro_municipio=<?= $municipio['id_municipio'] ?>" 
                                                       class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs transition-colors"
                                                       title="Ver Distritos">
                                                        <i class="fas fa-map-pin"></i>
                                                        <span class="hidden sm:inline ml-1">Distritos</span>
                                                    </a>
                                                    <a href="./?contenido=municipios&accion=eliminar&id_municipio=<?= $municipio['id_municipio'] ?><?= $filtro_departamento ? '&filtro_departamento=' . $filtro_departamento : '' ?>" 
                                                       class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs transition-colors"
                                                       title="Eliminar"
                                                       onclick="return confirm('¿Está seguro de eliminar este municipio?')">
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
                                <i class="fas fa-city text-gray-400 text-4xl mb-4"></i>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">No hay municipios registrados</h3>
                                <p class="text-gray-500">
                                    <?= $filtro_departamento ? 'No hay municipios en este departamento.' : 'Comience agregando el primer municipio.' ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
