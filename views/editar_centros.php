<?php
requireAdmin();
$db = conectar();
$error = '';
$success = '';

// Obtener el ID del centro a editar
$id_institucion = sanitizeInput($_GET['id_institucion'] ?? '');
if (!$id_institucion) {
    die("ID del centro no especificado.");
}

// Obtener datos del centro
$sql = "SELECT i.*, d.nombre_distrito, m.nombre_municipio, dep.nombre_departamento
        FROM institucion i
        LEFT JOIN distrito d ON i.id_distrito = d.id_distrito
        LEFT JOIN municipio m ON d.id_municipio = m.id_municipio
        LEFT JOIN departamento dep ON m.id_departamento = dep.id_departamento
        WHERE i.id_institucion=?";
$institucion = obtenerUno($db, $sql, [$id_institucion]);
if (!$institucion) die("Centro no encontrado.");

// Manejo del POST para guardar cambios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_institucion = sanitizeInput($_POST['nombre_institucion'] ?? '');
    $codigo_de_infraestructura = sanitizeInput($_POST['codigo_de_infraestructura'] ?? '');
    $id_distrito = sanitizeInput($_POST['id_distrito'] ?? '');
    $sector = sanitizeInput($_POST['sector'] ?? '');
    $latitud = sanitizeInput($_POST['latitud'] ?? null);
    $longitud = sanitizeInput($_POST['longitud'] ?? null);

    if (empty($nombre_institucion) || empty($codigo_de_infraestructura) || empty($id_distrito)) {
        $error = "Nombre, código y distrito son obligatorios.";
    } else {
        $sql = "UPDATE institucion SET nombre_institucion=?, codigo_de_infraestructura=?, id_distrito=?, sector=?, latitud=?, longitud=? WHERE id_institucion=?";
        $resultado = ejecutar($db, $sql, [
            $nombre_institucion, $codigo_de_infraestructura, $id_distrito,
            $sector, $latitud, $longitud, $id_institucion
        ]);
        if ($resultado) {
            $success = "Centro actualizado exitosamente.";
            // Refrescar datos
            $institucion = obtenerUno($db, $sql, [$id_institucion]);
        } else {
            $error = "Error al actualizar el centro educativo.";
        }
    }
}

// Dropdown de distritos
$distritos = consultar($db, "SELECT d.*, m.nombre_municipio, dep.nombre_departamento 
                              FROM distrito d 
                              LEFT JOIN municipio m ON d.id_municipio=m.id_municipio
                              LEFT JOIN departamento dep ON m.id_departamento=dep.id_departamento
                              ORDER BY dep.nombre_departamento, m.nombre_municipio, d.nombre_distrito");
?>

<div class="max-w-4xl mx-auto py-8">
    <h1 class="text-2xl font-bold mb-4">Editar Centro Educativo</h1>

    <?php if($error): ?>
        <div class="bg-red-100 text-red-700 p-3 mb-4 rounded"><?= $error ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" class="bg-white shadow p-6 rounded-lg grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block mb-1">Nombre *</label>
            <input type="text" name="nombre_institucion" required
                   value="<?= htmlspecialchars($institucion['nombre_institucion']) ?>"
                   class="w-full border px-3 py-2 rounded">
        </div>

        <div>
            <label class="block mb-1">Código *</label>
            <input type="text" name="codigo_de_infraestructura" required
                   value="<?= htmlspecialchars($institucion['codigo_de_infraestructura']) ?>"
                   class="w-full border px-3 py-2 rounded">
        </div>

        <div>
            <label class="block mb-1">Distrito *</label>
            <select name="id_distrito" required class="w-full border px-3 py-2 rounded">
                <option value="">Seleccione distrito</option>
                <?php foreach($distritos as $d): ?>
                    <option value="<?= $d['id_distrito'] ?>" <?= $d['id_distrito']==$institucion['id_distrito'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($d['nombre_distrito'].' ('.$d['nombre_municipio'].', '.$d['nombre_departamento'].')') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block mb-1">Sector</label>
            <select name="sector" class="w-full border px-3 py-2 rounded">
                <option value="">Seleccione sector</option>
                <option value="publico" <?= $institucion['sector']=='publico'?'selected':'' ?>>Público</option>
                <option value="privado" <?= $institucion['sector']=='privado'?'selected':'' ?>>Privado</option>
                <option value="mixto" <?= $institucion['sector']=='mixto'?'selected':'' ?>>Mixto</option>
            </select>
        </div>

        <div>
            <label class="block mb-1">Latitud</label>
            <input type="number" step="any" name="latitud" id="latitud"
                   value="<?= htmlspecialchars($institucion['latitud']) ?>" class="w-full border px-3 py-2 rounded">
        </div>

        <div>
            <label class="block mb-1">Longitud</label>
            <input type="number" step="any" name="longitud" id="longitud"
                   value="<?= htmlspecialchars($institucion['longitud']) ?>" class="w-full border px-3 py-2 rounded">
        </div>

        <div class="md:col-span-2">
            <label class="block mb-1">Ubicación en el mapa</label>
            <div id="map" class="w-full h-96 rounded border mb-2"></div>
            <p class="text-sm text-gray-500">Arrastra el marcador para actualizar latitud y longitud</p>
        </div>

        <div class="md:col-span-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Guardar Cambios</button>
        </div>
    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    let lat = <?= $institucion['latitud'] ?? 13.6929 ?>;
    let lng = <?= $institucion['longitud'] ?? -89.2182 ?>;
    let map = L.map('map').setView([lat, lng], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap contributors' }).addTo(map);
    let marker = L.marker([lat, lng], {draggable:true}).addTo(map);
    marker.on('dragend', function() {
        let pos = marker.getLatLng();
        document.getElementById("latitud").value = pos.lat.toFixed(6);
        document.getElementById("longitud").value = pos.lng.toFixed(6);
    });
});
</script>
