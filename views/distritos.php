<?php
requireAdmin();

$db = conectar();
$error = '';
$success = '';

// Handle form variables
$accion = sanitizeInput($_REQUEST['accion'] ?? 'crear');
$nombre_distrito = sanitizeInput($_REQUEST['nombre_distrito'] ?? '');
$id_distrito = sanitizeInput($_REQUEST['id_distrito'] ?? '');
$id_municipio = sanitizeInput($_REQUEST['id_municipio'] ?? '');
$filtro_municipio = sanitizeInput($_REQUEST['filtro_municipio'] ?? '');
$filtro_departamento = sanitizeInput($_REQUEST['filtro_departamento'] ?? '');

$botonFormulario = '';
$accionFormulario = '';
$colorFormulario = '';
$editableFormulario = '';

// Process form actions
switch ($accion) {
    case "agregar":
        if (empty($nombre_distrito) || empty($id_municipio)) {
            $error = 'El nombre del distrito y municipio son requeridos';
            $accion = 'crear';
        } else {
            $sql = "INSERT INTO distrito (nombre_distrito, id_municipio) VALUES (?, ?)";
            $resultado = ejecutar($db, $sql, [$nombre_distrito, $id_municipio]);
            if ($resultado) {
                $success = 'Distrito agregado exitosamente';
                $nombre_distrito = '';
                $accion = 'crear';
            } else {
                $error = 'Error al agregar el distrito';
                $accion = 'crear';
            }
        }
        break;
        
    case "editar":
        if (empty($nombre_distrito) || empty($id_distrito) || empty($id_municipio)) {
            $error = 'Datos incompletos para editar';
            $accion = 'modificar';
        } else {
            $sql = "UPDATE distrito SET nombre_distrito = ?, id_municipio = ? WHERE id_distrito = ?";
            $resultado = ejecutar($db, $sql, [$nombre_distrito, $id_municipio, $id_distrito]);
            if ($resultado) {
                $success = 'Distrito editado exitosamente';
                $nombre_distrito = '';
                $id_distrito = '';
                $accion = 'crear';
            } else {
                $error = 'Error al editar el distrito';
                $accion = 'modificar';
            }
        }
        break;
        
    case "borrar":
        if (empty($id_distrito)) {
            $error = 'ID del distrito requerido para eliminar';
        } else {
            $sql = "DELETE FROM distrito WHERE id_distrito = ?";
            $resultado = ejecutar($db, $sql, [$id_distrito]);
            if ($resultado) {
                $success = 'Distrito eliminado exitosamente';
            } else {
                $error = 'Error al eliminar el distrito. Puede tener instituciones asociadas.';
            }
        }
        $accion = 'crear';
        $nombre_distrito = '';
        $id_distrito = '';
        break;
}

// Load district data for editing/deleting
if (in_array($accion, ['modificar', 'eliminar']) && $id_distrito) {
    $sql = "SELECT * FROM distrito WHERE id_distrito = ?";
    $dist_data = obtenerUno($db, $sql, [$id_distrito]);
    if ($dist_data) {
        $nombre_distrito = $dist_data['nombre_distrito'];
        $id_municipio = $dist_data['id_municipio'];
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

// Get departments and municipalities for dropdowns
$departamentos = consultar($db, "SELECT * FROM departamento ORDER BY nombre_departamento");
$municipios = consultar($db, "SELECT m.*, d.nombre_departamento FROM municipio m LEFT JOIN departamento d ON m.id_departamento = d.id_departamento ORDER BY d.nombre_departamento, m.nombre_municipio");

// Get districts with related info
$sql = "SELECT dist.*, m.nombre_municipio, d.nombre_departamento,
               (SELECT COUNT(*) FROM institucion i WHERE i.id_distrito = dist.id_distrito) as total_instituciones,
               (SELECT COUNT(*) FROM persona p WHERE p.id_distrito_reside = dist.id_distrito) as total_personas
        FROM distrito dist 
        LEFT JOIN municipio m ON dist.id_municipio = m.id_municipio
        LEFT JOIN departamento d ON m.id_departamento = d.id_departamento";

$where_conditions = [];
$params = [];

if ($filtro_municipio) {
    $where_conditions[] = "dist.id_municipio = ?";
    $params[] = $filtro_municipio;
}

if ($filtro_departamento) {
    $where_conditions[] = "m.id_departamento = ?";
    $params[] = $filtro_departamento;
}

if (!empty($where_conditions)) {
    $sql .= " WHERE " . implode(" AND ", $where_conditions);
}

$sql .= " ORDER BY d.nombre_departamento, m.nombre_municipio, dist.nombre_distrito";
$distritos = consultar($db, $sql, $params);

// Get filtered names for display
$municipio_filtrado = '';
$departamento_filtrado = '';

if ($filtro_municipio) {
    $muni_data = obtenerUno($db, "SELECT m.nombre_municipio, d.nombre_departamento FROM municipio m LEFT JOIN departamento d ON m.id_departamento = d.id_departamento WHERE m.id_municipio = ?", [$filtro_municipio]);
    if ($muni_data) {
        $municipio_filtrado = $muni_data['nombre_municipio'];
        $departamento_filtrado = $muni_data['nombre_departamento'];
    }
}

if ($filtro_departamento && !$filtro_municipio) {
    $dept_data = obtenerUno($db, "SELECT nombre_departamento FROM departamento WHERE id_departamento = ?", [$filtro_departamento]);
    $departamento_filtrado = $dept_data['nombre_departamento'] ?? '';
}
?>

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Gestión de Distritos</h1>
            <p class="mt-2 text-gray-600">
                Administrar los distritos del país
                <?php if ($municipio_filtrado): ?>
                    - Filtrado por: <?= htmlspecialchars($municipio_filtrado . ', ' . $departamento_filtrado) ?>
                <?php elseif ($departamento_filtrado): ?>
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
            <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                <form method="GET" class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                    <input type="hidden" name="contenido" value="distritos">
                    <select name="filtro_departamento" 
                            id="filtro_departamento"
                            onchange="updateMunicipios(); this.form.submit();"
                            class="px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Todos los departamentos</option>
                        <?php foreach ($departamentos as $dept): ?>
                            <option value="<?= $dept['id_departamento'] ?>" <?= $filtro_departamento == $dept['id_departamento'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($dept['nombre_departamento']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <select name="filtro_municipio" 
                            id="filtro_municipio"
                            onchange="this.form.submit()"
                            class="px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Todos los municipios</option>
                        <?php foreach ($municipios as $muni): ?>
                            <option value="<?= $muni['id_municipio'] ?>" 
                                    data-departamento="<?= $muni['id_departamento'] ?>"
                                    <?= $filtro_municipio == $muni['id_municipio'] ? 'selected' : '' ?>
                                    <?= $filtro_departamento && $filtro_departamento != $muni['id_departamento'] ? 'style="display:none"' : '' ?>>
                                <?= htmlspecialchars($muni['nombre_municipio'] . ' (' . $muni['nombre_departamento'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
                <?php if ($filtro_municipio || $filtro_departamento): ?>
                    <a href="./?contenido=distritos" 
                       class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-2 rounded-md text-sm transition-colors">
                        Limpiar Filtros
                    </a>
                <?php endif; ?>
            </div>
            
            <div class="flex space-x-3">
                <a href="./?contenido=municipios" 
                   class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm transition-colors">
                    <i class="fas fa-city mr-2"></i>Municipios
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form -->
            <div class="lg:col-span-1">
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">
                            <?= $tituloFormulario ?> DISTRITO
                        </h3>
                    </div>
                    <form method="POST" class="p-6 space-y-4">
                        <input type="hidden" name="contenido" value="distritos">
                        <input type="hidden" name="accion" value="<?= $accionFormulario ?>">
                        <?php if ($filtro_municipio): ?>
                            <input type="hidden" name="filtro_municipio" value="<?= $filtro_municipio ?>">
                        <?php endif; ?>
                        <?php if ($filtro_departamento): ?>
                            <input type="hidden" name="filtro_departamento" value="<?= $filtro_departamento ?>">
                        <?php endif; ?>
                        <?php if ($id_distrito): ?>
                            <input type="hidden" name="id_distrito" value="<?= $id_distrito ?>">
                        <?php endif; ?>

                        <div>
                            <label for="id_municipio" class="block text-sm font-medium text-gray-700 mb-2">
                                Municipio *
                            </label>
                            <select name="id_municipio" 
                                    id="id_municipio" 
                                    <?= $editableFormulario ?>
                                    required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Seleccionar municipio</option>
                                <?php foreach ($municipios as $muni): ?>
                                    <option value="<?= $muni['id_municipio'] ?>" 
                                            <?= ($id_municipio == $muni['id_municipio'] || $filtro_municipio == $muni['id_municipio']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($muni['nombre_municipio'] . ' (' . $muni['nombre_departamento'] . ')') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label for="nombre_distrito" class="block text-sm font-medium text-gray-700 mb-2">
                                Nombre del Distrito *
                            </label>
                            <input type="text" 
                                   name="nombre_distrito" 
                                   id="nombre_distrito" 
                                   value="<?= htmlspecialchars($nombre_distrito) ?>"
                                   <?= $editableFormulario ?>
                                   required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div class="flex space-x-3">
                            <a href="./?contenido=distritos<?= $filtro_municipio ? '&filtro_municipio=' . $filtro_municipio : ($filtro_departamento ? '&filtro_departamento=' . $filtro_departamento : '') ?>" 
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
                                <div class="text-2xl font-bold text-blue-600"><?= count($distritos) ?></div>
                                <div class="text-sm text-gray-500">
                                    <?= $filtro_municipio ? 'Distritos en ' . $municipio_filtrado : ($filtro_departamento ? 'Distritos en ' . $departamento_filtrado : 'Total Distritos') ?>
                                </div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-green-600">
                                    <?= array_sum(array_column($distritos, 'total_instituciones')) ?>
                                </div>
                                <div class="text-sm text-gray-500">Total Instituciones</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-purple-600">
                                    <?= array_sum(array_column($distritos, 'total_personas')) ?>
                                </div>
                                <div class="text-sm text-gray-500">Personas Residiendo</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Districts List -->
            <div class="lg:col-span-2">
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">
                            Lista de Distritos (<?= count($distritos) ?>)
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <?php if (!empty($distritos)): ?>
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Distrito
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Municipio
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Departamento
                                        </th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Instituciones
                                        </th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Acciones
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($distritos as $distrito): ?>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <i class="fas fa-map-pin text-blue-500 mr-3"></i>
                                                    <div class="text-sm font-medium text-gray-900">
                                                        <?= htmlspecialchars($distrito['nombre_distrito']) ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                <?= htmlspecialchars($distrito['nombre_municipio']) ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                <?= htmlspecialchars($distrito['nombre_departamento']) ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                                    <?= number_format($distrito['total_instituciones']) ?>
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                                <div class="flex justify-center space-x-2">
                                                    <a href="./?contenido=distritos&accion=modificar&id_distrito=<?= $distrito['id_distrito'] ?><?= $filtro_municipio ? '&filtro_municipio=' . $filtro_municipio : ($filtro_departamento ? '&filtro_departamento=' . $filtro_departamento : '') ?>" 
                                                       class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1 rounded text-xs transition-colors"
                                                       title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                        <span class="hidden sm:inline ml-1">Editar</span>
                                                    </a>
                                                    <a href="./?contenido=centros&filtro_distrito=<?= $distrito['id_distrito'] ?>" 
                                                       class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs transition-colors"
                                                       title="Ver Centros">
                                                        <i class="fas fa-school"></i>
                                                        <span class="hidden sm:inline ml-1">Centros</span>
                                                    </a>
                                                    <a href="./?contenido=distritos&accion=eliminar&id_distrito=<?= $distrito['id_distrito'] ?><?= $filtro_municipio ? '&filtro_municipio=' . $filtro_municipio : ($filtro_departamento ? '&filtro_departamento=' . $filtro_departamento : '') ?>" 
                                                       class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs transition-colors"
                                                       title="Eliminar"
                                                       onclick="return confirm('¿Está seguro de eliminar este distrito?')">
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
                                <i class="fas fa-map-pin text-gray-400 text-4xl mb-4"></i>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">No hay distritos registrados</h3>
                                <p class="text-gray-500">
                                    <?= $filtro_municipio ? 'No hay distritos en este municipio.' : ($filtro_departamento ? 'No hay distritos en este departamento.' : 'Comience agregando el primer distrito.') ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateMunicipios() {
    const departamentoSelect = document.getElementById('filtro_departamento');
    const municipioSelect = document.getElementById('filtro_municipio');
    const selectedDepartamento = departamentoSelect.value;
    
    // Show/hide municipality options based on selected department
    Array.from(municipioSelect.options).forEach(option => {
        if (option.value === '') {
            option.style.display = 'block';
        } else {
            const optionDepartamento = option.getAttribute('data-departamento');
            if (!selectedDepartamento || optionDepartamento === selectedDepartamento) {
                option.style.display = 'block';
            } else {
                option.style.display = 'none';
            }
        }
    });
    
    // Reset municipality selection if it's not visible
    if (municipioSelect.selectedOptions[0] && municipioSelect.selectedOptions[0].style.display === 'none') {
        municipioSelect.value = '';
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', updateMunicipios);
</script>
