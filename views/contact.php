<?php
$success = '';
$error = '';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = sanitizeInput($_POST['nombre'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $asunto = sanitizeInput($_POST['asunto'] ?? '');
    $mensaje = sanitizeInput($_POST['mensaje'] ?? '');
    $tipo_consulta = sanitizeInput($_POST['tipo_consulta'] ?? '');
    
    // Validate form
    if (empty($nombre) || empty($email) || empty($asunto) || empty($mensaje)) {
        $error = 'Todos los campos son requeridos';
    } elseif (!validateEmail($email)) {
        $error = 'El formato del correo electrónico no es válido';
    } else {
        // In a real application, you would send an email or save to database
        // For now, we'll just show a success message
        $success = 'Tu mensaje ha sido enviado exitosamente. Te responderemos pronto.';
        
        // Clear form
        $nombre = $email = $asunto = $mensaje = $tipo_consulta = '';
    }
}
?>

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Contáctanos</h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Estamos aquí para ayudarte. Si tienes preguntas, sugerencias o necesitas soporte técnico, 
                no dudes en ponerte en contacto con nosotros.
            </p>
        </div>

        <!-- Messages -->
        <?php if ($error): ?>
            <div class="mb-6 rounded-md bg-red-50 p-4 max-w-2xl mx-auto">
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
            <div class="mb-6 rounded-md bg-green-50 p-4 max-w-2xl mx-auto">
                <div class="flex">
                    <i class="fas fa-check-circle text-green-400 mt-0.5"></i>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-green-800">Mensaje Enviado</h3>
                        <p class="mt-1 text-sm text-green-700"><?= htmlspecialchars($success) ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Contact Information -->
            <div class="lg:col-span-1 space-y-8">
                <!-- Contact Cards -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">Información de Contacto</h3>
                    
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-envelope text-blue-600"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-sm font-medium text-gray-900">Correo Electrónico</h4>
                                <p class="text-sm text-gray-600">soporte@sistemagte.edu.sv</p>
                                <p class="text-xs text-gray-500 mt-1">Respuesta en 24-48 horas</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-phone text-green-600"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-sm font-medium text-gray-900">Teléfono</h4>
                                <p class="text-sm text-gray-600">+503 2234-5678</p>
                                <p class="text-xs text-gray-500 mt-1">Lun-Vie 8:00 AM - 5:00 PM</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-map-marker-alt text-purple-600"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-sm font-medium text-gray-900">Dirección</h4>
                                <p class="text-sm text-gray-600">
                                    Ministerio de Educación<br>
                                    San Salvador, El Salvador
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-clock text-yellow-600"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-sm font-medium text-gray-900">Horario de Atención</h4>
                                <p class="text-sm text-gray-600">
                                    Lunes a Viernes<br>
                                    8:00 AM - 5:00 PM
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ Quick Links -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Preguntas Frecuentes</h3>
                    <div class="space-y-3">
                        <div>
                            <h4 class="text-sm font-medium text-gray-900">¿Cómo recupero mi contraseña?</h4>
                            <p class="text-xs text-gray-600 mt-1">Contacta al administrador del sistema para restablecer tu contraseña.</p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-900">¿Cómo registro una nueva visita?</h4>
                            <p class="text-xs text-gray-600 mt-1">Desde el menú principal, selecciona "Visitas" y luego "Nueva Visita".</p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-900">¿Cómo genero reportes?</h4>
                            <p class="text-xs text-gray-600 mt-1">Los administradores pueden acceder a "Reportes" desde el menú de aplicaciones.</p>
                        </div>
                    </div>
                </div>

                <!-- System Status -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Estado del Sistema</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Servidor Principal</span>
                            <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                <div class="w-2 h-2 bg-green-400 rounded-full mr-1"></div>
                                Operativo
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Base de Datos</span>
                            <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                <div class="w-2 h-2 bg-green-400 rounded-full mr-1"></div>
                                Operativo
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Mapas Interactivos</span>
                            <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                <div class="w-2 h-2 bg-green-400 rounded-full mr-1"></div>
                                Operativo
                            </span>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <p class="text-xs text-gray-500">
                            Última actualización: <?= date('d/m/Y H:i') ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Envíanos un Mensaje</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            Completa el formulario y nos pondremos en contacto contigo lo antes posible.
                        </p>
                    </div>
                    
                    <form method="POST" class="p-6 space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="nombre" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nombre Completo *
                                </label>
                                <input type="text" 
                                       name="nombre" 
                                       id="nombre" 
                                       value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>"
                                       required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Correo Electrónico *
                                </label>
                                <input type="email" 
                                       name="email" 
                                       id="email" 
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                       required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <div>
                            <label for="tipo_consulta" class="block text-sm font-medium text-gray-700 mb-2">
                                Tipo de Consulta
                            </label>
                            <select name="tipo_consulta" 
                                    id="tipo_consulta"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Seleccionar tipo de consulta</option>
                                <option value="soporte_tecnico" <?= ($_POST['tipo_consulta'] ?? '') === 'soporte_tecnico' ? 'selected' : '' ?>>Soporte Técnico</option>
                                <option value="problema_acceso" <?= ($_POST['tipo_consulta'] ?? '') === 'problema_acceso' ? 'selected' : '' ?>>Problema de Acceso</option>
                                <option value="sugerencia" <?= ($_POST['tipo_consulta'] ?? '') === 'sugerencia' ? 'selected' : '' ?>>Sugerencia</option>
                                <option value="reporte_error" <?= ($_POST['tipo_consulta'] ?? '') === 'reporte_error' ? 'selected' : '' ?>>Reporte de Error</option>
                                <option value="capacitacion" <?= ($_POST['tipo_consulta'] ?? '') === 'capacitacion' ? 'selected' : '' ?>>Solicitud de Capacitación</option>
                                <option value="otro" <?= ($_POST['tipo_consulta'] ?? '') === 'otro' ? 'selected' : '' ?>>Otro</option>
                            </select>
                        </div>

                        <div>
                            <label for="asunto" class="block text-sm font-medium text-gray-700 mb-2">
                                Asunto *
                            </label>
                            <input type="text" 
                                   name="asunto" 
                                   id="asunto" 
                                   value="<?= htmlspecialchars($_POST['asunto'] ?? '') ?>"
                                   required
                                   placeholder="Breve descripción del tema"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label for="mensaje" class="block text-sm font-medium text-gray-700 mb-2">
                                Mensaje *
                            </label>
                            <textarea name="mensaje" 
                                      id="mensaje" 
                                      rows="6"
                                      required
                                      placeholder="Describe tu consulta o problema con el mayor detalle posible..."
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"><?= htmlspecialchars($_POST['mensaje'] ?? '') ?></textarea>
                        </div>

                        <div class="bg-gray-50 rounded-md p-4">
                            <div class="flex items-start">
                                <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                                <div class="text-sm text-gray-600">
                                    <p class="font-medium text-gray-700 mb-1">Información importante:</p>
                                    <ul class="list-disc list-inside space-y-1">
                                        <li>Los campos marcados con (*) son obligatorios</li>
                                        <li>Te responderemos en un plazo máximo de 48 horas</li>
                                        <li>Para reportes de errores, incluye pasos para reproducir el problema</li>
                                        <li>Si es urgente, puedes llamar al número telefónico indicado</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" 
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-8 rounded-md transition-colors">
                                <i class="fas fa-paper-plane mr-2"></i>
                                Enviar Mensaje
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

       