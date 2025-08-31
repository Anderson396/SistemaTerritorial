<?php
if (isUser()) {
    requireLogin();
} else {
    requireAdmin();
}

$db = conectar();
$error = '';
$success = '';
$user = getCurrentUser();

// Pagination
$page = max(1, intval($_REQUEST['page'] ?? 1));
$per_page = 20;
$offset = ($page - 1) * $per_page;

// Handle form variables
$accion = sanitizeInput($_REQUEST['accion'] ?? '');
$id_visita = sanitizeInput($_REQUEST['id_visita'] ?? '');
$id_persona = isUser() ? $user['id'] : (sanitizeInput($_REQUEST['id_persona'] ?? ''));
$institucion = sanitizeInput($_REQUEST['institucion'] ?? '');
$turno_visita = sanitizeInput($_REQUEST['turno_visita'] ?? '');
$seccion_visita = sanitizeInput($_REQUEST['seccion_visita'] ?? '');
$cantidad_estudiantes_visita = intval($_REQUEST['cantidad_estudiantes_visita'] ?? 0);
$observacion_visita = sanitizeInput($_REQUEST['observacion_visita'] ?? '');
$fecha_visita = sanitizeInput($_REQUEST['fecha_visita'] ?? date('Y-m-d'));

// Handle grade selection (multiple)
$grado_visita = '';
if (isset($_REQUEST['grado_visita']) && is_array($_REQUEST['grado_visita'])) {
    $grado_visita = implode(',', array_map('sanitizeInput', $_REQUEST['grado_visita']));
}

// Handle questions (dynamic generation for 3 sections, 7 questions each)
$preguntas = [];
$preguntas_comentarios = [];
for ($i = 1; $i <= 3; $i++) {
    for ($j = 1; $j <= 7; $j++) {
        $pregunta_key = sprintf('pregunta%02d%02d', $i, $j);
        $comentario_key = $pregunta_key . '_comentario';
        $preguntas[$pregunta_key] = sanitizeInput($_REQUEST[$pregunta_key] ?? 'no');
        $preguntas_comentarios[$comentario_key] = sanitizeInput($_REQUEST[$comentario_key] ?? '');
    }
}

// Process form actions
switch ($accion) {
    case "agregar":
        if (empty($institucion) || empty($turno_visita) || empty($fecha_visita)) {
            $error = 'Los campos institución, turno y fecha son requeridos';
            $accion = 'crear';
        } else {
            $codigo_institucion = substr($institucion, 0, 5);
            
            // Build dynamic SQL for questions
            $question_fields = [];
            $question_values = [];
            $question_params = [];
            
            foreach ($preguntas as $key => $value) {
                $question_fields[] = $key;
                $question_values[] = '?';
                $question_params[] = $value;
            }
            
            foreach ($preguntas_comentarios as $key => $value) {
                $question_fields[] = $key;
                $question_values[] = '?';
                $question_params[] = $value;
            }
            
            $sql = "INSERT INTO visita (
                id_persona, id_institucion, turno_visita, grado_visita, 
                seccion_visita, cantidad_estudiantes_visita, observacion_visita, 
                fecha_visita, " . implode(', ', $question_fields) . "
            ) VALUES (
                ?, (SELECT id_institucion FROM institucion WHERE codigo_de_infraestructura = ?),
                ?, ?, ?, ?, ?, ?, " . implode(', ', $question_values) . "
            )";
            
            $params = array_merge([
                $id_persona, $codigo_institucion, $turno_visita, $grado_visita,
                $seccion_visita, $cantidad_estudiantes_visita, $observacion_visita, $fecha_visita
            ], $question_params);
            
            $resultado = ejecutar($db, $sql, $params);
            
            if ($resultado) {
                $success = 'Visita registrada exitosamente';
                // Clear form
                $institucion = $turno_visita = $seccion_visita = $observacion_visita = '';
                $cantidad_estudiantes_visita = 0;
                $grado_visita = '';
                $preguntas = array_fill_keys(array_keys($preguntas), 'no');
                $preguntas_comentarios = array_fill_keys(array_keys($preguntas_comentarios), '');
                $accion = '';
            } else {
                $error = 'Error al registrar la visita';
                $accion = 'crear';
            }
        }
        break;
        
    case "editar":
        if (empty($id_visita) || empty($institucion) || empty($turno_visita)) {
            $error = 'Datos incompletos para editar';
            $accion = 'modificar';
        } else {
            $codigo_institucion = substr($institucion, 0, 5);
            
            // Build update SQL for questions
            $question_updates = [];
            $question_params = [];
            
            foreach (array_merge($preguntas, $preguntas_comentarios) as $key => $value) {
                $question_updates[] = "$key = ?";
                $question_params[] = $value;
            }
            
            $sql = "UPDATE visita SET 
                id_institucion = (SELECT id_institucion FROM institucion WHERE codigo_de_infraestructura = ?),
                turno_visita = ?, grado_visita = ?, seccion_visita = ?,
                cantidad_estudiantes_visita = ?, observacion_visita = ?, fecha_visita = ?,
                " . implode(', ', $question_updates) . "
                WHERE id_visita = ?";
            
            $params = array_merge([
                $codigo_institucion, $turno_visita, $grado_visita, $seccion_visita,
                $cantidad_estudiantes_visita, $observacion_visita, $fecha_visita
            ], $question_params, [$id_visita]);
            
            $resultado = ejecutar($db, $sql, $params);
            
            if ($resultado) {
                $success = 'Visita editada exitosamente';
                $accion = '';
            } else {
                $error = 'Error al editar la visita';
                $accion = 'modificar';
            }
        }
        break;
        
    case "borrar":
        if (empty($id_visita)) {
            $error = 'ID de visita requerido para eliminar';
        } else {
            $sql = "DELETE FROM visita WHERE id_visita = ?";
            $resultado = ejecutar($db, $sql, [$id_visita]);
            if ($resultado) {
                $success = 'Visita eliminada exitosamente';
            } else {
                $error = 'Error al eliminar la visita';
            }
        }
        $accion = '';
        break;
}

// Load visit data for editing/deleting
if (in_array($accion, ['modificar', 'eliminar']) && $id_visita) {
    $sql = "SELECT v.*, i.codigo_de_infraestructura, i.nombre_institucion 
            FROM visita v 
            LEFT JOIN institucion i ON v.id_institucion = i.id_institucion 
            WHERE v.id_visita = ?";
    $visita_data = obtenerUno($db, $sql, [$id_visita]);
    if ($visita_data) {
        $institucion = $visita_data['codigo_de_infraestructura'] . '-' . $visita_data['nombre_institucion'];
        $turno_visita = $visita_data['turno_visita'];
        $grado_visita = $visita_data['grado_visita'];
        $seccion_visita = $visita_data['seccion_visita'];
        $cantidad_estudiantes_visita = $visita_data['cantidad_estudiantes_visita'];
        $observacion_visita = $visita_data['observacion_visita'];
        $fecha_visita = $visita_data['fecha_visita'];
        
        // Load questions
        foreach ($preguntas as $key => $value) {
            if (isset($visita_data[$key])) {
                $preguntas[$key] = $visita_data[$key];
            }
        }
        foreach ($preguntas_comentarios as $key => $value) {
            if (isset($visita_data[$key])) {
                $preguntas_comentarios[$key] = $visita_data[$key];
            }
        }
    }
}

// Get institutions for the user's department (if user) or all (if admin)
if (isUser()) {
    $sql = "SELECT i.*, m.nombre_municipio, d.nombre_distrito, dep.nombre_departamento
            FROM institucion i
            LEFT JOIN distrito d ON i.id_distrito = d.id_distrito
            LEFT JOIN municipio m ON d.id_municipio = m.id_municipio
            LEFT JOIN departamento dep ON m.id_departamento = dep.id_departamento
            WHERE dep.id_departamento = ?
            ORDER BY d.nombre_distrito, i.codigo_de_infraestructura";
    $instituciones = consultar($db, $sql, [$user['departamento_labora']]);
} else {
    $sql = "SELECT i.*, m.nombre_municipio, d.nombre_distrito, dep.nombre_departamento
            FROM institucion i
            LEFT JOIN distrito d ON i.id_distrito = d.id_distrito
            LEFT JOIN municipio m ON d.id_municipio = m.id_municipio
            LEFT JOIN departamento dep ON m.id_departamento = dep.id_departamento
            ORDER BY dep.nombre_departamento, d.nombre_distrito, i.codigo_de_infraestructura";
    $instituciones = consultar($db, $sql);
}

// Get visits list
if (isUser()) {
    $sql = "SELECT v.*, i.nombre_institucion, i.codigo_de_infraestructura,
                   p.nombre_persona, p.apellido_persona
            FROM visita v
            LEFT JOIN institucion i ON v.id_institucion = i.id_institucion
            LEFT JOIN persona p ON v.id_persona = p.id_persona
            WHERE v.id_persona = ?
            ORDER BY v.fecha_visita DESC
            LIMIT $per_page OFFSET $offset";
    $visitas = consultar($db, $sql, [$user['id']]);
    $total_visitas = obtenerUno($db, "SELECT COUNT(*) as count FROM visita WHERE id_persona = ?", [$user['id']])['count'] ?? 0;
} else {
    $sql = "SELECT v.*, i.nombre_institucion, i.codigo_de_infraestructura,
                   p.nombre_persona, p.apellido_persona
            FROM visita v
            LEFT JOIN institucion i ON v.id_institucion = i.id_institucion
            LEFT JOIN persona p ON v.id_persona = p.id_persona
            ORDER BY v.fecha_visita DESC
            LIMIT $per_page OFFSET $offset";
    $visitas = consultar($db, $sql);
    $total_visitas = obtenerUno($db, "SELECT COUNT(*) as count FROM visita")['count'] ?? 0;
}

$pagination = getPaginationInfo($total_visitas, $per_page, $page);

// Grade options
$grados_disponibles = ['I0', 'I1', 'I2', 'I3', 'S4', 'S5', 'S6', '1o', '2o', '3o', '4o', '5o', '6o', '7o', '8o', '9o', '1B', '2B', '3B'];
$grados_seleccionados = !empty($grado_visita) ? explode(',', $grado_visita) : [];

// Questions definition
$secciones_preguntas = [
    1 => [
        'titulo' => 'Ambiente de aula',
        'preguntas' => [
            1 => 'Genera un estado de orden y atención mediante el saludo, explicando la secuencia de la rutina o experiencia y desarrolla los momentos de la rutina con fluidez',
            2 => 'Desarrolla de manera ordenada, clara y precisa las instrucciones para participar en las experiencias de desarrollo y aprendizaje',
            3 => 'Propicia espacios para que los estudiantes expresen sus dudas o comentarios',
            4 => 'Responde a las dudas y brinda oportunidades de mejora con comentarios constructivos que retroalimentan a los estudiantes para el fortalecimiento de las habilidades',
            5 => 'Promueve el respeto mutuo de los estudiantes, fortaleciendo la comunicación y mediando de manera efectiva en las diferentes participaciones',
            6 => 'Genera espacios para que los estudiantes expresen sus dudas o comentarios',
            7 => 'Responde con acciones adecuadas para orientar a los estudiantes en las diferentes dificultades que se presentan'
        ]
    ],
    2 => [
        'titulo' => 'Metodología y recursos',
        'preguntas' => [
            1 => 'Utiliza metodologías activas que promuevan la participación de los estudiantes',
            2 => 'Emplea recursos didácticos apropiados para el nivel educativo',
            3 => 'Adapta las actividades según las necesidades de los estudiantes',
            4 => 'Fomenta el trabajo colaborativo entre estudiantes',
            5 => 'Integra tecnología educativa cuando es apropiado',
            6 => 'Utiliza evaluación formativa durante el proceso',
            7 => 'Conecta el aprendizaje con experiencias previas de los estudiantes'
        ]
    ],
    3 => [
        'titulo' => 'Gestión del tiempo y espacio',
        'preguntas' => [
            1 => 'Gestiona eficientemente el tiempo de la clase',
            2 => 'Organiza el espacio físico de manera funcional',
            3 => 'Mantiene la atención de los estudiantes durante toda la sesión',
            4 => 'Realiza transiciones fluidas entre actividades',
            5 => 'Utiliza el tiempo de manera productiva',
            6 => 'Adapta el ritmo según la respuesta de los estudiantes',
            7 => 'Concluye la sesión con un cierre efectivo'
        ]
    ]
];

// Form configuration
$editableFormulario = ($accion === 'eliminar') ? 'disabled' : '';
switch ($accion) {
    case "crear":
        $botonFormulario = "Registrar Visita";
        $accionFormulario = "agregar";
        $colorFormulario = "blue";
        break;
    case "modificar":
        $botonFormulario = "Actualizar Visita";
        $accionFormulario = "editar";
        $colorFormulario = "yellow";
        break;
    case "eliminar":
        $botonFormulario = "Eliminar Visita";
        $accionFormulario = "borrar";
        $colorFormulario = "red";
        break;
    default:
        $accion = '';
}
?>

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">
                <?= isUser() ? 'Mis Visitas' : 'Gestión de Visitas' ?>
            </h1>
            <p class="mt-2 text-gray-600">
                <?= isUser() ? 'Registrar y gestionar mis visitas educativas' : 'Administrar todas las visitas del sistema' ?>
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

        <!-- Action buttons -->
        <div class="mb-6 flex justify-between items-center">
            <div class="flex space-x-3">
                <?php if (!in_array($accion, ['crear', 'modificar', 'eliminar'])): ?>
                    <a href="./?contenido=visitas&accion=crear" 
                       class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition-colors">
                        <i class="fas fa-plus mr-2"></i>Nueva Visita
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <?php if (in_array($accion, ['crear', 'modificar', 'eliminar'])): ?>
            <!-- Form -->
            <div class="bg-white shadow rounded-lg mb-8">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">
                        <?= ucfirst($accion) ?> Visita
                    </h3>
                </div>
                <form method="POST" class="p-6">
                    <input type="hidden" name="contenido" value="visitas">
                    <input type="hidden" name="accion" value="<?= $accionFormulario ?>">
                    <?php if ($id_visita): ?>
                        <input type="hidden" name="id_visita" value="<?= $id_visita ?>">
                    <?php endif; ?>
                    <?php if (isUser()): ?>
                        <input type="hidden" name="id_persona" value="<?= $user['id'] ?>">
                    <?php endif; ?>

                    <!-- Basic Information -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                        <div class="space-y-6">
                            <div>
                                <label for="institucion" class="block text-sm font-medium text-gray-700 mb-2">
                                    Institución Educativa *
                                </label>
                                <input type="text" 
                                       name="institucion" 
                                       id="institucion" 
                                       value="<?= htmlspecialchars($institucion) ?>"
                                       list="instituciones"
                                       <?= $editableFormulario ?>
                                       required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="Buscar institución...">
                                <datalist id="instituciones">
                                    <?php foreach ($instituciones as $inst): ?>
                                        <option value="<?= htmlspecialchars($inst['codigo_de_infraestructura'] . '-' . $inst['nombre_institucion']) ?>">
                                            <?= htmlspecialchars($inst['codigo_de_infraestructura'] . ' - ' . $inst['nombre_institucion']) ?>
                                            (<?= htmlspecialchars($inst['nombre_distrito'] . ', ' . $inst['nombre_departamento']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </datalist>
                            </div>

                            <div>
                                <label for="fecha_visita" class="block text-sm font-medium text-gray-700 mb-2">
                                    Fecha de Visita *
                                </label>
                                <input type="date" 
                                       name="fecha_visita" 
                                       id="fecha_visita" 
                                       value="<?= htmlspecialchars($fecha_visita) ?>"
                                       <?= $editableFormulario ?>
                                       required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <div>
                                <label for="turno_visita" class="block text-sm font-medium text-gray-700 mb-2">
                                    Turno *
                                </label>
                                <select name="turno_visita" 
                                        id="turno_visita" 
                                        <?= $editableFormulario ?>
                                        required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Seleccionar turno</option>
                                    <option value="matutino" <?= $turno_visita === 'matutino' ? 'selected' : '' ?>>Matutino</option>
                                    <option value="vespertino" <?= $turno_visita === 'vespertino' ? 'selected' : '' ?>>Vespertino</option>
                                    <option value="nocturno" <?= $turno_visita === 'nocturno' ? 'selected' : '' ?>>Nocturno</option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div>
                                <label for="seccion_visita" class="block text-sm font-medium text-gray-700 mb-2">
                                    Sección
                                </label>
                                <input type="text" 
                                       name="seccion_visita" 
                                       id="seccion_visita" 
                                       value="<?= htmlspecialchars($seccion_visita) ?>"
                                       <?= $editableFormulario ?>
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <div>
                                <label for="cantidad_estudiantes_visita" class="block text-sm font-medium text-gray-700 mb-2">
                                    Cantidad de Estudiantes
                                </label>
                                <input type="number" 
                                       name="cantidad_estudiantes_visita" 
                                       id="cantidad_estudiantes_visita" 
                                       value="<?= $cantidad_estudiantes_visita ?>"
                                       <?= $editableFormulario ?>
                                       min="0"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Grados Visitados
                                </label>
                                <div class="grid grid-cols-6 gap-2">
                                    <?php foreach ($grados_disponibles as $grado): ?>
                                        <label class="flex items-center">
                                            <input type="checkbox" 
                                                   name="grado_visita[]" 
                                                   value="<?= $grado ?>"
                                                   <?= in_array($grado, $grados_seleccionados) ? 'checked' : '' ?>
                                                   <?= $editableFormulario ?>
                                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                            <span class="ml-1 text-sm"><?= $grado ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Questions Section -->
                    <?php if ($accion !== 'eliminar'): ?>
                        <div class="mb-8">
                            <h4 class="text-lg font-medium text-gray-900 mb-4">Evaluación de la Visita</h4>
                            <div class="space-y-6">
                                <?php foreach ($secciones_preguntas as $seccion_num => $seccion): ?>
                                    <div class="bg-gray-50 rounded-lg p-6">
                                        <h5 class="text-md font-medium text-gray-900 mb-4">
                                            <?= $seccion_num ?>. <?= $seccion['titulo'] ?>
                                        </h5>
                                        <div class="space-y-4">
                                            <?php foreach ($seccion['preguntas'] as $pregunta_num => $pregunta_texto): ?>
                                                <?php 
                                                    $pregunta_key = sprintf('pregunta%02d%02d', $seccion_num, $pregunta_num);
                                                    $comentario_key = $pregunta_key . '_comentario';
                                                ?>
                                                <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 p-4 bg-white rounded border">
                                                    <div class="lg:col-span-2">
                                                        <label class="text-sm font-medium text-gray-700">
                                                            <?= $seccion_num ?>.<?= $pregunta_num ?>. <?= $pregunta_texto ?>
                                                        </label>
                                                    </div>
                                                    <div class="flex space-x-4">
                                                        <label class="flex items-center">
                                                            <input type="radio" 
                                                                   name="<?= $pregunta_key ?>" 
                                                                   value="si"
                                                                   <?= $preguntas[$pregunta_key] === 'si' ? 'checked' : '' ?>
                                                                   class="text-green-600 focus:ring-green-500">
                                                            <span class="ml-2 text-sm">Sí</span>
                                                        </label>
                                                        <label class="flex items-center">
                                                            <input type="radio" 
                                                                   name="<?= $pregunta_key ?>" 
                                                                   value="no"
                                                                   <?= $preguntas[$pregunta_key] === 'no' ? 'checked' : '' ?>
                                                                   class="text-red-600 focus:ring-red-500">
                                                            <span class="ml-2 text-sm">No</span>
                                                        </label>
                                                    </div>
                                                    <div>
                                                        <textarea name="<?= $comentario_key ?>" 
                                                                  rows="2"
                                                                  placeholder="Comentario..."
                                                                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm"><?= htmlspecialchars($preguntas_comentarios[$comentario_key]) ?></textarea>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Observations -->
                    <div class="mb-6">
                        <label for="observacion_visita" class="block text-sm font-medium text-gray-700 mb-2">
                            Observaciones Generales
                        </label>
                        <textarea name="observacion_visita" 
                                  id="observacion_visita" 
                                  rows="4"
                                  <?= $editableFormulario ?>
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Escriba sus observaciones sobre la visita..."><?= htmlspecialchars($observacion_visita) ?></textarea>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-end space-x-3">
                        <a href="./?contenido=visitas" 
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
        <?php endif; ?>

        <!-- Visits List -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">
                    Lista de Visitas (<?= number_format($total_visitas) ?>)
                </h3>
            </div>
            <div class="overflow-x-auto">
                <?php if (!empty($visitas)): ?>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Institución</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Turno</th>
                                <?php if (isAdmin()): ?>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Visitador</th>
                                <?php endif; ?>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($visitas as $visita): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <?= formatDate($visita['fecha_visita']) ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            <?= htmlspecialchars($visita['nombre_institucion']) ?>
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            <?= htmlspecialchars($visita['codigo_de_infraestructura']) ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                                   <?= $visita['turno_visita'] === 'matutino' ? 'bg-yellow-100 text-yellow-800' : 
                                                       ($visita['turno_visita'] === 'vespertino' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800') ?>">
                                            <?= ucfirst($visita['turno_visita']) ?>
                                        </span>
                                    </td>
                                    <?php if (isAdmin()): ?>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?= htmlspecialchars($visita['nombre_persona'] . ' ' . $visita['apellido_persona']) ?>
                                        </td>
                                    <?php endif; ?>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <div class="flex justify-center space-x-2">
                                            <a href="./?contenido=visitas&accion=modificar&id_visita=<?= $visita['id_visita'] ?>" 
                                               class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1 rounded text-xs transition-colors"
                                               title="Editar">
                                                <i class="fas fa-edit"></i>
                                                <span class="hidden sm:inline ml-1">Editar</span>
                                            </a>
                                            <a href="./?contenido=visitas&accion=eliminar&id_visita=<?= $visita['id_visita'] ?>" 
                                               class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs transition-colors"
                                               title="Eliminar"
                                               onclick="return confirm('¿Está seguro de eliminar esta visita?')">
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
                    <?= renderPagination($pagination, './?contenido=visitas') ?>
                <?php else: ?>
                    <div class="text-center py-8">
                        <i class="fas fa-clipboard-check text-gray-400 text-4xl mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No hay visitas registradas</h3>
                        <p class="text-gray-500 mb-4">
                            <?= isUser() ? 'Comience registrando su primera visita.' : 'No se han registrado visitas en el sistema.' ?>
                        </p>
                        <a href="./?contenido=visitas&accion=crear" 
                           class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition-colors">
                            <i class="fas fa-plus mr-2"></i>Registrar Primera Visita
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
