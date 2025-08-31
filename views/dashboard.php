<?php
requireLogin();

$user = getCurrentUser();
$db = conectar();

// Get dashboard statistics
$stats = [];

if (isAdmin()) {
    // Admin dashboard statistics
    $stats['total_usuarios'] = obtenerUno($db, "SELECT COUNT(*) as count FROM persona")['count'] ?? 0;
    $stats['total_roles'] = obtenerUno($db, "SELECT COUNT(*) as count FROM rol")['count'] ?? 0;
    $stats['visitas_mes'] = obtenerUno($db, "SELECT COUNT(*) as count FROM visita WHERE DATE_PART('month', fecha_visita) = DATE_PART('month', CURRENT_DATE)")['count'] ?? 0;
    $stats['centros_activos'] = obtenerUno($db, "SELECT COUNT(*) as count FROM centro_educativo")['count'] ?? 0;
    
    // Recent activities
    $recent_visits = consultar($db, "
        SELECT v.*, p.nombre_persona, p.apellido_persona, ce.nombre_centro 
        FROM visita v 
        LEFT JOIN persona p ON v.id_persona = p.id_persona 
        LEFT JOIN centro_educativo ce ON v.id_centro = ce.id_centro 
        ORDER BY v.fecha_visita DESC 
        LIMIT 5
    ");
} else {
    // User dashboard statistics
    $stats['mis_visitas'] = obtenerUno($db, "SELECT COUNT(*) as count FROM visita WHERE id_persona = ?", [$user['id']])['count'] ?? 0;
    $stats['visitas_mes'] = obtenerUno($db, "SELECT COUNT(*) as count FROM visita WHERE id_persona = ? AND DATE_PART('month', fecha_visita) = DATE_PART('month', CURRENT_DATE)", [$user['id']])['count'] ?? 0;
    
    // My recent visits
    $recent_visits = consultar($db, "
        SELECT v.*, ce.nombre_centro, ce.codigo_centro
        FROM visita v 
        LEFT JOIN centro_educativo ce ON v.id_centro = ce.id_centro 
        WHERE v.id_persona = ?
        ORDER BY v.fecha_visita DESC 
        LIMIT 5
    ", [$user['id']]);
}
?>

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Welcome Section -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">
                ¡Bienvenido, <?= htmlspecialchars($user['nombre']) ?>!
            </h1>
            <p class="mt-2 text-gray-600">
                <?php if (isAdmin()): ?>
                    Panel de administración del sistema de gestión territorial educativa
                <?php else: ?>
                    Panel de usuario para registro y seguimiento de visitas educativas
                <?php endif; ?>
            </p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <?php if (isAdmin()): ?>
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-users text-2xl text-blue-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">
                                        Total Usuarios
                                    </dt>
                                    <dd class="text-3xl font-bold text-gray-900">
                                        <?= number_format($stats['total_usuarios']) ?>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-user-tag text-2xl text-green-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">
                                        Roles del Sistema
                                    </dt>
                                    <dd class="text-3xl font-bold text-gray-900">
                                        <?= number_format($stats['total_roles']) ?>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-clipboard-check text-2xl text-yellow-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">
                                        Visitas este Mes
                                    </dt>
                                    <dd class="text-3xl font-bold text-gray-900">
                                        <?= number_format($stats['visitas_mes']) ?>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-school text-2xl text-red-500"></i>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-clipboard-check text-2xl text-blue-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">
                                        Mis Visitas Totales
                                    </dt>
                                    <dd class="text-3xl font-bold text-gray-900">
                                        <?= number_format($stats['mis_visitas']) ?>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-calendar-check text-2xl text-green-500"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">
                                        Visitas este Mes
                                    </dt>
                                    <dd class="text-3xl font-bold text-gray-900">
                                        <?= number_format($stats['visitas_mes']) ?>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Acciones Rápidas</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 gap-4">
                        <?php if (isAdmin()): ?>
                            <a href="./?contenido=personas&accion=crear" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                                <i class="fas fa-user-plus text-blue-500 text-xl mr-4"></i>
                                <div>
                                    <h4 class="font-medium text-gray-900">Registrar Usuario</h4>
                                    <p class="text-sm text-gray-600">Agregar nuevo usuario al sistema</p>
                                </div>
                            </a>
                            <a href="./?contenido=centros&accion=crear" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                                <i class="fas fa-school text-green-500 text-xl mr-4"></i>
                                <div>
                                    <h4 class="font-medium text-gray-900">Nuevo Centro Educativo</h4>
                                    <p class="text-sm text-gray-600">Registrar centro educativo</p>
                                </div>
                            </a>
                        <?php else: ?>
                            <a href="./?contenido=visitas&accion=crear" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                                <i class="fas fa-plus-circle text-blue-500 text-xl mr-4"></i>
                                <div>
                                    <h4 class="font-medium text-gray-900">Nueva Visita</h4>
                                    <p class="text-sm text-gray-600">Registrar una nueva visita educativa</p>
                                </div>
                            </a>
                            <a href="./?contenido=visitas" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                                <i class="fas fa-list text-green-500 text-xl mr-4"></i>
                                <div>
                                    <h4 class="font-medium text-gray-900">Mis Visitas</h4>
                                    <p class="text-sm text-gray-600">Ver historial de visitas realizadas</p>
                                </div>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">
                        <?= isAdmin() ? 'Visitas Recientes' : 'Mis Visitas Recientes' ?>
                    </h3>
                </div>
                <div class="p-6">
                    <?php if (!empty($recent_visits)): ?>
                        <div class="space-y-4">
                            <?php foreach ($recent_visits as $visita): ?>
                                <div class="flex items-center space-x-4">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-clipboard-check text-blue-500"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">
                                            <?= htmlspecialchars($visita['nombre_centro'] ?? 'Centro no especificado') ?>
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            <?php if (isAdmin() && !empty($visita['nombre_persona'])): ?>
                                                Por: <?= htmlspecialchars($visita['nombre_persona'] . ' ' . $visita['apellido_persona']) ?>
                                            <?php endif; ?>
                                            <?= formatDate($visita['fecha_visita']) ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-clipboard text-gray-400 text-3xl mb-2"></i>
                            <p class="text-gray-500">No hay visitas registradas</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if (isAdmin()): ?>
        // Initialize charts for admin dashboard
        initializeCharts();
    <?php endif; ?>
});
</script>
