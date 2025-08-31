<?php
/**
 * Utility functions for the application
 */

function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function formatDate($date, $format = 'd/m/Y') {
    if (!$date) return '';
    return date($format, strtotime($date));
}

function formatDateTime($datetime, $format = 'd/m/Y H:i') {
    if (!$datetime) return '';
    return date($format, strtotime($datetime));
}

function getPaginationInfo($total, $per_page, $current_page) {
    $total_pages = ceil($total / $per_page);
    $start = ($current_page - 1) * $per_page;
    
    return [
        'total' => $total,
        'per_page' => $per_page,
        'current_page' => $current_page,
        'total_pages' => $total_pages,
        'start' => $start,
        'has_prev' => $current_page > 1,
        'has_next' => $current_page < $total_pages,
        'prev_page' => max(1, $current_page - 1),
        'next_page' => min($total_pages, $current_page + 1)
    ];
}

function renderPagination($pagination, $base_url) {
    if ($pagination['total_pages'] <= 1) return '';
    
    $html = '<nav class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6">';
    $html .= '<div class="flex flex-1 justify-between sm:hidden">';
    
    if ($pagination['has_prev']) {
        $html .= '<a href="' . $base_url . '&page=' . $pagination['prev_page'] . '" class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Anterior</a>';
    }
    
    if ($pagination['has_next']) {
        $html .= '<a href="' . $base_url . '&page=' . $pagination['next_page'] . '" class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Siguiente</a>';
    }
    
    $html .= '</div>';
    $html .= '<div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">';
    $html .= '<div><p class="text-sm text-gray-700">Mostrando <span class="font-medium">' . ($pagination['start'] + 1) . '</span> a <span class="font-medium">' . min($pagination['start'] + $pagination['per_page'], $pagination['total']) . '</span> de <span class="font-medium">' . $pagination['total'] . '</span> resultados</p></div>';
    $html .= '<div><nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">';
    
    // Previous button
    if ($pagination['has_prev']) {
        $html .= '<a href="' . $base_url . '&page=' . $pagination['prev_page'] . '" class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">Anterior</a>';
    }
    
    // Page numbers
    $start_page = max(1, $pagination['current_page'] - 2);
    $end_page = min($pagination['total_pages'], $pagination['current_page'] + 2);
    
    for ($i = $start_page; $i <= $end_page; $i++) {
        $active_class = ($i == $pagination['current_page']) ? 'bg-indigo-600 text-white' : 'text-gray-900 ring-gray-300 hover:bg-gray-50';
        $html .= '<a href="' . $base_url . '&page=' . $i . '" class="relative inline-flex items-center px-4 py-2 text-sm font-semibold ' . $active_class . ' ring-1 ring-inset focus:z-20 focus:outline-offset-0">' . $i . '</a>';
    }
    
    // Next button
    if ($pagination['has_next']) {
        $html .= '<a href="' . $base_url . '&page=' . $pagination['next_page'] . '" class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">Siguiente</a>';
    }
    
    $html .= '</nav></div></div></nav>';
    
    return $html;
}

function showAlert($message, $type = 'info') {
    $colors = [
        'success' => 'bg-green-50 text-green-800 border-green-200',
        'error' => 'bg-red-50 text-red-800 border-red-200',
        'warning' => 'bg-yellow-50 text-yellow-800 border-yellow-200',
        'info' => 'bg-blue-50 text-blue-800 border-blue-200'
    ];
    
    $color = $colors[$type] ?? $colors['info'];
    
    return '<div class="rounded-md border p-4 ' . $color . ' mb-4">' . htmlspecialchars($message) . '</div>';
}

function exportToPDF($data, $filename) {
    // Placeholder for PDF export functionality
    // Would implement with TCPDF or FPDF
    return false;
}

function exportToExcel($data, $filename) {
    // Placeholder for Excel export functionality  
    // Would implement with PhpSpreadsheet
    return false;
}
?>
