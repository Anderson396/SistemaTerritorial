<?php
requireAdmin();

$db = conectar();
$error = '';
$success = '';

// Pagination
$page = max(1, intval($_REQUEST['page'] ?? 1));
$per_page = 15;
$offset = ($page - 1) * $per_page;

// Handle form variables
$accion = sanitizeInput($_REQUEST['accion'] ?? 'crear');
$id_persona = sanitizeInput($_REQUEST['id_persona'] ?? '');
$id_rol = sanitizeInput($_REQUEST['id_rol'] ?? '');
$codigo_persona = sanitizeInput($_REQUEST['codigo_persona'] ?? '');
$correo_persona = sanitizeInput($_REQUEST['correo_persona'] ?? '');
$clave_persona = sanitizeInput($_REQUEST['clave_persona'] ?? '');
$nombre_persona = sanitizeInput($_REQUEST['nombre_persona'] ?? '');
$apellido_persona = sanitizeInput($_REQUEST['apellido_persona'] ?? '');
$documento_de_identificacion = sanitizeInput($_REQUEST['documento_de_identificacion'] ?? '');
$id_distrito_reside = sanitizeInput($_REQUEST['id_distrito_reside'] ?? '');
$id_departamento_labora = sanitizeInput($_REQUEST['id_departamento_labora'] ?? '');

// Process form actions
switch ($accion) {
    case "agregar":
        if (empty($nombre_persona) || empty($correo_persona) || empty($clave_persona)) {
            $error = 'Los campos nombre, correo y clave son requeridos';
            $accion = 'crear';
        } else if (!validateEmail($correo_persona)) {
            $error = 'El formato del correo electrónico no es válido';
            $accion = 'crear';
        } else {
            // Hash the password
            $hashed_password = hashPassword($clave_persona);
            
            $sql = "INSERT INTO persona (
                id_rol, codigo_persona, correo_persona, clave_persona, 
                nombre_persona, apellido_persona, documento_de_identificacion, 
                id_distrito_reside, id_departamento_labora
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $resultado = ejecutar($db, $sql, [
                $id_rol ?: null,
                $codigo_persona,
                $correo_persona,
                $hashed_password, // Use hashed password
                $nombre_persona,
                $apellido_persona,
                $documento_de_identificacion,
                $id_distrito_reside ?: null,
                $id_departamento_labora ?: null
            ]);
            
            if ($resultado) {
                $success = 'Persona agregada exitosamente';
                // Clear form
                $id_rol = $codigo_persona = $correo_persona = $clave_persona = '';
                $nombre_persona = $apellido_persona = $documento_de_identificacion = '';
                $id_distrito_reside = $id_departamento_labora = '';
                $accion = 'crear';
            } else {
                $error = 'Error al agregar la persona. El correo puede estar duplicado.';
                $accion = 'crear';
            }
        }
        break;
        
    case "editar":
        if (empty($nombre_persona) || empty($correo_persona) || empty($id_persona)) {
            $error = 'Datos incompletos para editar';
            $accion = 'modificar';
        } else if (!validateEmail($correo_persona)) {
            $error = 'El formato del correo electrónico no es válido';
            $accion = 'modificar';
        } else {
            // If password is provided, hash it; otherwise, keep the current one
            if (!empty($clave_persona)) {
                $hashed_password = hashPassword($clave_persona);
                $sql = "UPDATE persona SET 
                    codigo_persona = ?, correo_persona = ?, clave_persona = ?,
                    nombre_persona = ?, apellido_persona = ?, documento_de_identificacion = ?,
                    id_rol = ?, id_distrito_reside = ?, id_departamento_labora = ?
                    WHERE id_persona = ?";
                $params = [
                    $codigo_persona, $correo_persona, $hashed_password,
                    $nombre_persona, $apellido_persona, $documento_de_identificacion,
                    $id_rol ?: null, $id_distrito_reside ?: null, $id_departamento_labora ?: null,
                    $id_persona
                ];
            } else {
                $sql = "UPDATE persona SET 
                    codigo_persona = ?, correo_persona = ?,
                    nombre_persona = ?, apellido_persona = ?, documento_de_identificacion = ?,
                    id_rol = ?, id_distrito_reside = ?, id_departamento_labora = ?
                    WHERE id_persona = ?";
                $params = [
                    $codigo_persona, $correo_persona,
                    $nombre_persona, $apellido_persona, $documento_de_identificacion,
                    $id_rol ?: null, $id_distrito_reside ?: null, $id_departamento_labora ?: null,
                    $id_persona
                ];
            }
            
            $resultado = ejecutar($db, $sql, $params);
            
            if ($resultado) {
                $success = 'Persona editada exitosamente';
                $accion = 'crear';
                // Clear form
                $id_persona = $id_rol = $codigo_persona = $correo_persona = $clave_persona = '';
                $nombre_persona = $apellido_persona = $documento_de_identificacion = '';
                $id_distrito_reside = $id_departamento_labora = '';
            } else {
                $error = 'Error al editar la persona';
                $accion = 'modificar';
            }
        }
        break;
        
    case "borrar":
        if (empty($id_persona)) {
            $error = 'ID de persona requerido para eliminar';
        } else {
            $sql = "DELETE FROM persona WHERE id_persona = ?";
            $resultado = ejecutar($db, $sql, [$id_persona]);
            if ($resultado) {
                $success = 'Persona eliminada exitosamente';
            } else {
                $error = 'Error al eliminar la persona. Puede tener visitas asociadas.';
            }
        }
        $accion = 'crear';
        // Clear form
        $id_persona = $id_rol = $codigo_persona = $correo_persona = $clave_persona = '';
        $nombre_persona = $apellido_persona = $documento_de_identificacion = '';
        $id_distrito_reside = $id_departamento_labora = '';
        break;
}

// Load person data for editing/deleting
if (in_array($accion, ['modificar', 'eliminar']) && $id_persona) {
    $sql = "SELECT * FROM persona WHERE id_persona = ?";
    $persona_data = obtenerUno($db, $sql, [$id_persona]);
    if ($persona_data) {
        $id_rol = $persona_data['id_rol'];
        $codigo_persona = $persona_data['codigo_persona'];
        $correo_persona = $persona_data['correo_persona'];
        $nombre_persona = $persona_data['nombre_persona'];
        $apellido_persona = $persona_data['apellido_persona'];
        $documento_de_identificacion = $persona_data['documento_de_identificacion'];
        $id_distrito_reside = $persona_data['id_distrito_reside'];
        $id_departamento_labora = $persona_data['id_departamento_labora'];
        // Don't load password for security
    }
}

// Get dropdown data
$roles = consultar($db, "SELECT * FROM rol ORDER BY nombre_rol");
$departamentos = consultar($db, "SELECT * FROM departamento ORDER BY nombre_departamento");
$distritos = consultar($db, "SELECT * FROM distrito ORDER BY nombre_distrito");

// Get persons list with pagination
$sql = "SELECT 
    ROW_NUMBER() OVER (ORDER BY nombre_persona) as persona_numero,
    p.*, r.nombre_rol
    FROM persona p
    LEFT JOIN rol r ON p.id_rol = r.id_rol
    ORDER BY nombre_persona
    LIMIT $per_page OFFSET $offset";
$personas = consultar($db, $sql);

// Get total count for pagination
$total_personas = obtenerUno($db, "SELECT COUNT(*) as count FROM persona")['count'] ?? 0;
$pagination = getPaginationInfo($total_personas, $per_page, $page);

// Set form configuration
$tituloFormulario = strtoupper($accion);
$editableFormulario = ($accion === 'eliminar') ? 'disabled' : '';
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
        break;
}
?>

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Gestión de Personas</h1>
            <p class="mt-2 text-gray-600">Administrar usuarios del sistema</p>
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

        <!-- Form -->
        <div class="bg-white shadow rounded-lg mb-8">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">
                    <?= $tituloFormulario ?> PERSONA
                </h3>
            </div>
            <form method="POST" class="p-6">
                <input type="hidden" name="contenido" value="personas">
                <input type="hidden" name="accion" value="<?= $accionFormulario ?>">
                <?php if ($id_persona): ?>
                    <input type="hidden" name="id_persona" value="<?= $id_persona ?>">
                <?php endif; ?>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div>
                        <label for="codigo_persona" class="block text-sm font-medium text-gray-700 mb-2">
                            Código de Persona
                        </label>
                        <input type="text" 
                               name="codigo_persona" 
                               id="codigo_persona" 
                               value="<?= htmlspecialchars($codigo_persona) ?>"
                               <?= $editableFormulario ?>
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label for="correo_persona" class="block text-sm font-medium text-gray-700 mb-2">
                            Correo Electrónico *
                        </label>
                        <input type="email" 
                               name="correo_persona" 
                               id="correo_persona" 
                               value="<?= htmlspecialchars($correo_persona) ?>"
                               <?= $editableFormulario ?>
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label for="clave_persona" class="block text-sm font-medium text-gray-700 mb-2">
                            Contraseña <?= $accion === 'crear' ? '*' : '(dejar vacío para mantener actual)' ?>
                        </label>
                        <input type="password" 
                               name="clave_persona" 
                               id="clave_persona"
                               <?= $accion === 'crear' ? 'required' : '' ?>
                               <?= $editableFormulario ?>
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label for="documento_de_identificacion" class="block text-sm font-medium text-gray-700 mb-2">
                            Documento de Identificación
                        </label>
                        <input type="text" 
                               name="documento_de_identificacion" 
                               id="documento_de_identificacion" 
                               value="<?= htmlspecialchars($documento_de_identificacion) ?>"
                               <?= $editableFormulario ?>
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label for="nombre_persona" class="block text-sm font-medium text-gray-700 mb-2">
                            Nombre *
                        </label>
                        <input type="text" 
                               name="nombre_persona" 
                               id="nombre_persona" 
                               value="<?= htmlspecialchars($nombre_persona) ?>"
                               <?= $editableFormulario ?>
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label for="apellido_persona" class="block text-sm font-medium text-gray-700 mb-2">
                            Apellido
                        </label>
                        <input type="text" 
                               name="apellido_persona" 
                               id="apellido_persona" 
                               value="<?= htmlspecialchars($apellido_persona) ?>"
                               <?= $editableFormulario ?>
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label for="id_rol" class="block text-sm font-medium text-gray-700 mb-2">
                            Rol
                        </label>
                        <select name="id_rol" 
                                id="id_rol" 
                                <?= $editableFormulario ?>
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Seleccionar rol</option>
                            <?php foreach ($roles as $rol): ?>
                                <option value="<?= $rol['id_rol'] ?>" <?= $id_rol == $rol['id_rol'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($rol['nombre_rol']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="id_distrito_reside" class="block text-sm font-medium text-gray-700 mb-2">
                            Distrito donde Reside
                        </label>
                        <select name="id_distrito_reside" 
                                id="id_distrito_reside" 
                                <?= $editableFormulario ?>
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Seleccionar distrito</option>
                            <?php foreach ($distritos as $distrito): ?>
                                <option value="<?= $distrito['id_distrito'] ?>" <?= $id_distrito_reside == $distrito['id_distrito'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($distrito['nombre_distrito']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="id_departamento_labora" class="block text-sm font-medium text-gray-700 mb-2">
                            Departamento donde Labora
                        </label>
                        <select name="id_departamento_labora" 
                                id="id_departamento_labora" 
                                <?= $editableFormulario ?>
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Seleccionar departamento</option>
                            <?php foreach ($departamentos as $departamento): ?>
                                <option value="<?= $departamento['id_departamento'] ?>" <?= $id_departamento_labora == $departamento['id_departamento'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($departamento['nombre_departamento']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <a href="./?contenido=personas" 
                       class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-6 rounded-md transition-colors">
                        Cancelar
                    </a>
                    <button type="submit" 
                            class="bg-<?= $colorFormulario ?>-600 hover:bg-<?= $colorFormulario ?>-700 text-white font-medium py-2 px-6 rounded-md transition-colors">
                        <?= $botonFormulario ?>
                    </button>
                </div>
            </form>
        </div>

        <!-- Persons List -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">
                    Lista de Personas (<?= number_format($total_personas) ?>)
                </h3>
            </div>
            <div class="overflow-x-auto">
                <?php if (!empty($personas)): ?>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Correo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rol</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($personas as $persona): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?= ($page - 1) * $per_page + $persona['persona_numero'] ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?= htmlspecialchars($persona['codigo_persona']) ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
                                            <?= htmlspecialchars($persona['nombre_persona'] . ' ' . $persona['apellido_persona']) ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?= htmlspecialchars($persona['correo_persona']) ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                            <?= htmlspecialchars($persona['nombre_rol'] ?: 'Sin rol') ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <div class="flex justify-center space-x-2">
                                            <a href="./?contenido=personas&accion=modificar&id_persona=<?= $persona['id_persona'] ?>" 
                                               class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1 rounded text-xs transition-colors"
                                               title="Editar">
                                                <i class="fas fa-edit"></i>
                                                <span class="hidden sm:inline ml-1">Editar</span>
                                            </a>
                                            <a href="./?contenido=personas&accion=eliminar&id_persona=<?= $persona['id_persona'] ?>" 
                                               class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs transition-colors"
                                               title="Eliminar"
                                               onclick="return confirm('¿Está seguro de eliminar esta persona?')">
                                                <i class="fas fa-trash"></i>
                                                <span class="hidden sm:inline ml-1">Eliminar</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <!-- Pagination -->
                    <?= renderPagination($pagination, './?contenido=personas') ?>
                <?php else: ?>
                    <div class="text-center py-8">
                        <i class="fas fa-users text-gray-400 text-4xl mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No hay personas registradas</h3>
                        <p class="text-gray-500">Comience agregando la primera persona al sistema.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
