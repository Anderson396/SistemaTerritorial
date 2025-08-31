<?php
requireAdmin();

$db = conectar();
$error = '';
$success = '';

// Manejo de variables del formulario
$accion = sanitizeInput($_REQUEST['accion'] ?? 'crear');
$id_institucion = sanitizeInput($_REQUEST['id_institucion'] ?? '');
$nombre_institucion = sanitizeInput($_REQUEST['nombre_institucion'] ?? '');
$codigo_de_infraestructura = sanitizeInput($_REQUEST['codigo_de_infraestructura'] ?? '');
$id_distrito = sanitizeInput($_REQUEST['id_distrito'] ?? '');
$sector = sanitizeInput($_REQUEST['sector_institucion'] ?? '');
$zona = sanitizeInput($_REQUEST['zona_institucion'] ?? '');
$latitud = sanitizeInput($_REQUEST['latitud_institucion'] ?? '');
$longitud = sanitizeInput($_REQUEST['longitud_institucion'] ?? '');

// Convertir latitud y longitud a float o NULL
$latitud_val = ($latitud !== '') ? floatval(str_replace(',', '.', $latitud)) : null;
$longitud_val = ($longitud !== '') ? floatval(str_replace(',', '.', $longitud)) : null;

// Filtros
$filtro_distrito = sanitizeInput($_REQUEST['filtro_distrito'] ?? '');

// Paginación
$page = max(1, intval($_REQUEST['page'] ?? 1));
$per_page = 15;
$offset = ($page - 1) * $per_page;

// Valores válidos según la base de datos
$sectores_validos = ['público', 'privado'];
$zonas_validas = ['urbana', 'rural'];

// Procesar formulario solo si se envió por POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validación sector y zona
    if (!in_array(strtolower($sector), $sectores_validos)) {
        $error = 'Sector inválido. Solo se permite "Público" o "Privado".';
    }
    if (!in_array(strtolower($zona), $zonas_validas)) {
        $error = 'Zona inválida. Solo se permite "Urbana" o "Rural".';
    }

    if (empty($error)) {
        switch ($accion) {
            case "agregar":
                if (empty($nombre_institucion) || empty($codigo_de_infraestructura) || empty($id_distrito)) {
                    $error = 'El nombre, código y distrito son requeridos';
                } else {
                    $sql = "INSERT INTO institucion 
                            (nombre_institucion, codigo_de_infraestructura, id_distrito, sector_institucion, zona_institucion, latitud_institucion, longitud_institucion)
                            VALUES (?, ?, ?, ?, ?, ?, ?)";
                    $resultado = ejecutar($db, $sql, [
                        $nombre_institucion, 
                        $codigo_de_infraestructura, 
                        $id_distrito,
                        $sector, 
                        $zona, 
                        $latitud_val, 
                        $longitud_val
                    ]);
                    if ($resultado) {
                        $success = 'Centro educativo agregado exitosamente';
                        $nombre_institucion = $codigo_de_infraestructura = '';
                        $id_distrito = $sector = $zona = $latitud = $longitud = '';
                        $accion = 'crear';
                    } else {
                        $error = 'Error al agregar el centro educativo. El código puede estar duplicado.';
                    }
                }
                break;

            case "editar":
                if (empty($id_institucion)) {
                    $error = 'ID del centro educativo requerido';
                } elseif (empty($nombre_institucion) || empty($codigo_de_infraestructura) || empty($id_distrito)) {
                    $error = 'El nombre, código y distrito son requeridos';
                } else {
                    $sql = "UPDATE institucion 
                            SET nombre_institucion=?, codigo_de_infraestructura=?, id_distrito=?, sector_institucion=?, zona_institucion=?, latitud_institucion=?, longitud_institucion=? 
                            WHERE id_institucion=?";
                    $resultado = ejecutar($db, $sql, [
                        $nombre_institucion, 
                        $codigo_de_infraestructura, 
                        $id_distrito,
                        $sector, 
                        $zona, 
                        $latitud_val, 
                        $longitud_val, 
                        $id_institucion
                    ]);

                    if ($resultado) {
                        $success = 'Centro educativo editado exitosamente';
                        $accion = 'crear';
                        $id_institucion = $nombre_institucion = $codigo_de_infraestructura = '';
                        $id_distrito = $sector = $zona = $latitud = $longitud = '';
                    } else {
                        $error = 'Error al editar el centro educativo';
                    }
                }
                break;

            case "borrar":
                if (empty($id_institucion)) {
                    $error = 'ID del centro educativo requerido para eliminar';
                } else {
                    $sql = "DELETE FROM institucion WHERE id_institucion = ?";
                    $resultado = ejecutar($db, $sql, [$id_institucion]);
                    if ($resultado) {
                        $success = 'Centro educativo eliminado exitosamente';
                    } else {
                        $error = 'Error al eliminar el centro educativo.';
                    }
                }
                $accion = 'crear';
                $id_institucion = $nombre_institucion = $codigo_de_infraestructura = '';
                $id_distrito = $sector = $zona = $latitud = $longitud = '';
                break;
        }
    }
}

// Ajustar el valor del botón y del hidden "accion" en el formulario
$botonFormulario = ($accion === 'editar') ? "Guardar Cambios" : "Agregar Centro";

// Si se quiere editar, precargar los datos
if (isset($_GET['editar'])) {
    $id_edit = intval($_GET['editar']);
    $inst_data = obtenerUno($db, "SELECT * FROM institucion WHERE id_institucion=?", [$id_edit]);
    if ($inst_data) {
        $accion = 'editar';
        $id_institucion = $inst_data['id_institucion'];
        $nombre_institucion = $inst_data['nombre_institucion'];
        $codigo_de_infraestructura = $inst_data['codigo_de_infraestructura'];
        $id_distrito = $inst_data['id_distrito'];
        $sector = $inst_data['sector_institucion'];
        $zona = $inst_data['zona_institucion'];
        $latitud = $inst_data['latitud_institucion'];
        $longitud = $inst_data['longitud_institucion'];

        // Convertir a float también para que el mapa funcione
        $latitud_val = ($latitud !== '') ? floatval($latitud) : null;
        $longitud_val = ($longitud !== '') ? floatval($longitud) : null;
    }
}

// Dropdowns de distritos
$distritos = consultar($db, "SELECT d.*, m.nombre_municipio, dep.nombre_departamento 
                              FROM distrito d 
                              LEFT JOIN municipio m ON d.id_municipio = m.id_municipio 
                              LEFT JOIN departamento dep ON m.id_departamento = dep.id_departamento 
                              ORDER BY dep.nombre_departamento, m.nombre_municipio, d.nombre_distrito");

// Listado de instituciones
$sql = "SELECT i.*, d.nombre_distrito, m.nombre_municipio, dep.nombre_departamento
        FROM institucion i
        LEFT JOIN distrito d ON i.id_distrito = d.id_distrito
        LEFT JOIN municipio m ON d.id_municipio = m.id_municipio
        LEFT JOIN departamento dep ON m.id_departamento = dep.id_departamento";

$params = [];
if ($filtro_distrito) {
    $sql .= " WHERE i.id_distrito=?";
    $params[] = $filtro_distrito;
}

$sql .= " ORDER BY dep.nombre_departamento, m.nombre_municipio, d.nombre_distrito, i.nombre_institucion
          LIMIT $per_page OFFSET $offset";

$instituciones = consultar($db, $sql, $params);

// Total count para paginación
$count_sql = "SELECT COUNT(*) as count FROM institucion i
              LEFT JOIN distrito d ON i.id_distrito=d.id_distrito
              LEFT JOIN municipio m ON d.id_municipio=m.id_municipio";
if ($filtro_distrito) $count_sql .= " WHERE i.id_distrito=?";
$total_instituciones = obtenerUno($db, $count_sql, $params)['count'] ?? 0;
$pagination = getPaginationInfo($total_instituciones, $per_page, $page);
?>



<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- HEADER -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Gestión de Centros Educativos</h1>
            <p class="mt-2 text-gray-600">
                Administrar instituciones educativas del país
                <?php if ($filtro_distrito): 
                    $distrito_filtrado = $municipio_filtrado = $departamento_filtrado = '';
                    foreach ($distritos as $dist) {
                        if ($dist['id_distrito'] == $filtro_distrito) {
                            $distrito_filtrado = $dist['nombre_distrito'];
                            $municipio_filtrado = $dist['nombre_municipio'];
                            $departamento_filtrado = $dist['nombre_departamento'];
                            break;
                        }
                    }
                ?>
                    - Filtrado por: <?= htmlspecialchars($distrito_filtrado . ', ' . $municipio_filtrado . ', ' . $departamento_filtrado) ?>
                <?php endif; ?>
            </p>
        </div>

        <!-- MENSAJES DE ERROR / ÉXITO -->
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

        <!-- FILTROS Y ACCIONES -->
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
            <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                <form method="GET" class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                    <input type="hidden" name="contenido" value="centros">
                    <select name="filtro_distrito" onchange="this.form.submit()"
                            class="px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Todos los distritos</option>
                        <?php foreach ($distritos as $dist): ?>
                            <option value="<?= $dist['id_distrito'] ?>" <?= $filtro_distrito == $dist['id_distrito'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($dist['nombre_distrito'] . ' (' . $dist['nombre_municipio'] . ', ' . $dist['nombre_departamento'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>

                <?php if ($filtro_distrito): ?>
                    <a href="./?contenido=centros" 
                       class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-2 rounded-md text-sm transition-colors">
                        Limpiar Filtros
                    </a>
                <?php endif; ?>
            </div>

            <?php if (!in_array($accion, ['crear', 'editar', 'eliminar'])): ?>
                <a href="./?contenido=centros&accion=crear" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm transition-colors">
                    <i class="fas fa-plus mr-2"></i>Nuevo Centro
                </a>
            <?php endif; ?>
        </div>

        <!-- FORMULARIO CREAR / EDITAR / ELIMINAR -->
        <?php if (in_array($accion, ['crear', 'editar', 'eliminar'])): ?>
            <div class="bg-white shadow rounded-lg mb-8">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">
                        <?= strtoupper($accion) ?> CENTRO EDUCATIVO
                    </h3>
                </div>
                <form method="POST" class="p-6">
                    <input type="hidden" name="contenido" value="centros">
                    <input type="hidden" name="accion" value="<?= $accion ?>">
                    <?php if ($id_institucion): ?>
                        <input type="hidden" name="id_institucion" value="<?= htmlspecialchars($id_institucion) ?>">
                    <?php endif; ?>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div>
                            <label for="nombre_institucion" class="block text-sm font-medium text-gray-700 mb-2">Nombre de la Institución *</label>
                            <input type="text" name="nombre_institucion" id="nombre_institucion" 
                                   value="<?= htmlspecialchars($nombre_institucion) ?>" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label for="codigo_de_infraestructura" class="block text-sm font-medium text-gray-700 mb-2">Código de Infraestructura *</label>
                            <input type="text" name="codigo_de_infraestructura" id="codigo_de_infraestructura" 
                                   value="<?= htmlspecialchars($codigo_de_infraestructura) ?>" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label for="id_distrito" class="block text-sm font-medium text-gray-700 mb-2">Distrito *</label>
                            <select name="id_distrito" id="id_distrito" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Seleccionar distrito</option>
                                <?php foreach ($distritos as $dist): ?>
                                    <option value="<?= $dist['id_distrito'] ?>" <?= $id_distrito == $dist['id_distrito'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($dist['nombre_distrito'] . ' (' . $dist['nombre_municipio'] . ', ' . $dist['nombre_departamento'] . ')') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                           <label for="sector_institucion">Sector</label>
                            <select name="sector_institucion" id="sector_institucion" required>
                                <option value="">Seleccionar sector</option>
                                <option value="público" <?= $sector === 'público' ? 'selected' : '' ?>>Público</option>
                                <option value="privado" <?= $sector === 'privado' ? 'selected' : '' ?>>Privado</option>
                            </select>

                            <label for="zona_institucion">Zona</label>
                            <select name="zona_institucion" id="zona_institucion" required>
                                <option value="">Seleccionar zona</option>
                                <option value="urbana" <?= $zona === 'urbana' ? 'selected' : '' ?>>Urbana</option>
                                <option value="rural" <?= $zona === 'rural' ? 'selected' : '' ?>>Rural</option>
                            </select>
                        </div>

                        <div>
                            <label for="latitud" class="block text-sm font-medium text-gray-700 mb-2">Latitud</label>
                            <input type="number" name="latitud_institucion" id="latitud"
                                value="<?= htmlspecialchars($latitud_val ?? '') ?>" step="any"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <div>
                                <label for="longitud" class="block text-sm font-medium text-gray-700 mb-2">Longitud</label>
                                <input type="number" name="longitud_institucion" id="longitud"
                                    value="<?= htmlspecialchars($longitud_val ?? '') ?>" step="any"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>



                        <div class="lg:col-span-3">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Ubicación en el mapa</label>
                            <div id="map" class="w-full h-96 rounded-md border border-gray-300"></div>
                            <p class="mt-2 text-sm text-gray-500">Arrastra el marcador para actualizar latitud y longitud.</p>
                        </div>
                    </div>

                    <!-- BOTÓN -->
                    <div class="mt-6">
                        <button type="submit" 
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium transition-colors">
                            <?= $botonFormulario ?>
                        </button>
                    </div>

                    <!-- SCRIPT MAPA -->
                    <script>
                    document.addEventListener("DOMContentLoaded", function () {
                        let lat = <?= $latitud !== '' ? floatval($latitud) : 13.6929 ?>;
                        let lng = <?= $longitud !== '' ? floatval($longitud) : -89.2182 ?>;
                        let map = L.map('map').setView([lat, lng], 13);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap contributors' }).addTo(map);
                        let marker = L.marker([lat, lng], {draggable: true}).addTo(map);
                        marker.on('dragend', function () {
                            let pos = marker.getLatLng();
                            document.getElementById("latitud").value = pos.lat.toFixed(6);
                            document.getElementById("longitud").value = pos.lng.toFixed(6);
                        });
                        document.getElementById("latitud").addEventListener("change", function () {
                            let newLat = parseFloat(this.value);
                            let newLng = parseFloat(document.getElementById("longitud").value);
                            if (!isNaN(newLat) && !isNaN(newLng)) { marker.setLatLng([newLat, newLng]); map.setView([newLat, newLng], 13); }
                        });
                        document.getElementById("longitud").addEventListener("change", function () {
                            let newLat = parseFloat(document.getElementById("latitud").value);
                            let newLng = parseFloat(this.value);
                            if (!isNaN(newLat) && !isNaN(newLng)) { marker.setLatLng([newLat, newLng]); map.setView([newLat, newLng], 13); }
                        });
                    });
                    </script>
                </form>
            </div>
        <?php endif; ?>

        <!-- LISTA DE CENTROS -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Lista de Centros Educativos (<?= number_format($total_instituciones) ?>)</h3>
            </div>
            <div class="overflow-x-auto">
                <?php if (!empty($instituciones)): ?>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Institución</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ubicación</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($instituciones as $institucion): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 flex items-center">
                                        <i class="fas fa-school text-blue-500 mr-3"></i>
                                        <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($institucion['nombre_institucion']) ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($institucion['codigo_de_infraestructura']) ?></td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900"><?= htmlspecialchars($institucion['nombre_distrito']) ?></div>
                                        <div class="text-sm text-gray-500"><?= htmlspecialchars($institucion['nombre_municipio'] . ', ' . $institucion['nombre_departamento']) ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <div class="flex justify-center space-x-2">
                                            <a href="./?contenido=centros&accion=editar&editar=<?= $institucion['id_institucion'] ?>" 
                                               class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1 rounded text-xs transition-colors" title="Editar">
                                                <i class="fas fa-edit"></i><span class="hidden sm:inline ml-1">Editar</span>
                                            </a>
                                            <a href="./?contenido=centros&accion=eliminar&id_institucion=<?= $institucion['id_institucion'] ?>" 
                                               class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs transition-colors" title="Eliminar"
                                               onclick="return confirm('¿Está seguro de eliminar este centro educativo?')">
                                                <i class="fas fa-trash"></i><span class="hidden sm:inline ml-1">Eliminar</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?= renderPagination($pagination, './?contenido=centros' . ($filtro_distrito ? '&filtro_distrito=' . $filtro_distrito : '')) ?>
                <?php else: ?>
                    <div class="text-center py-8">
                        <i class="fas fa-school text-gray-400 text-4xl mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No hay centros educativos registrados</h3>
                        <p class="text-gray-500 mb-4">
                            <?= $filtro_distrito ? 'No hay centros educativos en este distrito.' : 'Comience registrando el primer centro educativo.' ?>
                        </p>
                        <a href="./?contenido=centros&accion=crear" 
                           class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition-colors">
                            <i class="fas fa-plus mr-2"></i>Registrar Centro Educativo
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
