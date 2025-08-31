<?php
session_start();
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

// Initialize database connection
$db = conectar();

// Handle routing
$contenido = $_REQUEST['contenido'] ?? 'dashboard';
$action = $_REQUEST['action'] ?? '';

// Check authentication for protected pages
$protected_pages = ['dashboard', 'roles', 'personas', 'visitas', 'departamentos', 'municipios', 'distritos', 'centros'];

if (in_array($contenido, $protected_pages) && !isLoggedIn()) {
    $contenido = 'login';
}

// Handle logout
if ($contenido === 'logout') {
    logout();
    header('Location: ./');
    exit;
}


// Include header
include 'includes/header.php';
?>

<body class="bg-gray-50 min-h-screen">
    <div class="min-h-screen flex flex-col">
        <?php if (isLoggedIn()): ?>
            <?php include 'includes/navigation.php'; ?>
        <?php endif; ?>
        
        <main class="flex-1">
            <?php
            // Route to appropriate view
            $view_file = "views/{$contenido}.php";
            if (file_exists($view_file)) {
                include $view_file;
            } else {
                include 'views/dashboard.php';
            }
            ?>
        </main>
        
        <?php include 'includes/footer.php'; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/maps.js"></script>
    <script src="assets/js/charts.js"></script>
</body>
</html>
