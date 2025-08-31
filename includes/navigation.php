<?php
$currentUser = getCurrentUser();
$isAdmin = $currentUser['es_admin'] ?? false;
$isUser = $currentUser['es_usuario'] ?? false;
?>

<nav class="bg-primary-600 shadow-lg relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="./" class="flex items-center space-x-2 text-white">
                    <i class="fas fa-school text-xl"></i>
                    <span class="text-lg font-semibold hidden sm:block">Sistema GT</span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-6">
                    <a href="./" class="text-white hover:bg-primary-700 px-4 py-3 rounded-lg text-base font-medium">
                        <i class="fas fa-home mr-1"></i> Inicio
                    </a>

                    <?php if ($isAdmin): ?>
                        <!-- Admin dropdown -->
                        <div class="relative">
                            <button id="btn-aplicaciones" 
                                class="text-white hover:bg-primary-700 px-4 py-3 rounded-lg text-base font-medium flex items-center focus:outline-none">
                                <i class="fas fa-cogs mr-1"></i> Aplicaciones
                                <i class="fas fa-chevron-down ml-2 text-sm"></i>
                            </button>
                            <div id="menu-aplicaciones" 
                                class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg hidden z-50">
                                <a href="./?contenido=roles" class="block px-5 py-3 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-users-cog mr-2"></i> Roles
                                </a>
                                <a href="./?contenido=personas" class="block px-5 py-3 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-users mr-2"></i> Personas
                                </a>
                                <hr class="my-1">
                                <a href="./?contenido=departamentos" class="block px-5 py-3 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-map-marked-alt mr-2"></i> Departamentos
                                </a>
                                <a href="./?contenido=municipios" class="block px-5 py-3 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-city mr-2"></i> Municipios
                                </a>
                                <a href="./?contenido=distritos" class="block px-5 py-3 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-map-pin mr-2"></i> Distritos
                                </a>
                                <hr class="my-1">
                                <a href="./?contenido=centros" class="block px-5 py-3 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-school mr-2"></i> Centros
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($isUser): ?>
                        <a href="./?contenido=visitas" class="text-white hover:bg-primary-700 px-4 py-3 rounded-lg text-base font-medium">
                            <i class="fas fa-clipboard-check mr-1"></i> Visitas
                        </a>
                    <?php endif; ?>

                    <a href="./?contenido=contact" class="text-white hover:bg-primary-700 px-4 py-3 rounded-lg text-base font-medium">
                        <i class="fas fa-envelope mr-1"></i> Contacto
                    </a>
                    <a href="./?contenido=about" class="text-white hover:bg-primary-700 px-4 py-3 rounded-lg text-base font-medium">
                        <i class="fas fa-info-circle mr-1"></i> Sobre Nosotros
                    </a>
                </div>
            </div>

            <!-- User dropdown -->
            <div class="hidden md:block">
                <div class="ml-4 flex items-center md:ml-6">
                    <div class="relative">
                        <button id="btn-usuario" 
                            class="flex items-center text-white hover:bg-primary-700 px-4 py-3 rounded-lg text-base font-medium focus:outline-none">
                            <i class="fas fa-user-circle mr-2"></i>
                            <span><?= htmlspecialchars($currentUser['nombre']) ?></span>
                            <i class="fas fa-chevron-down ml-2 text-sm"></i>
                        </button>
                        <div id="menu-usuario" 
                            class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg hidden z-50">
                            <div class="px-5 py-3 text-sm text-gray-700 border-b">
                                <p class="font-medium"><?= htmlspecialchars($currentUser['nombre']) ?></p>
                                <p class="text-xs text-gray-500"><?= htmlspecialchars($currentUser['usuario']) ?></p>
                            </div>
                            <a href="./?contenido=logout" class="block px-5 py-3 text-sm text-red-700 hover:bg-red-50">
                                <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile button -->
            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-white hover:bg-primary-700 p-3 rounded-md">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div id="mobile-menu" class="md:hidden hidden bg-primary-700">
        <div class="px-3 pt-3 pb-4 space-y-2">
            <a href="./" class="text-white hover:bg-primary-800 block px-4 py-3 rounded-md text-lg font-medium">
                <i class="fas fa-home mr-2"></i> Inicio
            </a>
            <?php if ($isAdmin): ?>
                <a href="./?contenido=roles" class="text-white hover:bg-primary-800 block px-4 py-3 rounded-md text-lg font-medium">
                    <i class="fas fa-users-cog mr-2"></i> Roles
                </a>
                <a href="./?contenido=personas" class="text-white hover:bg-primary-800 block px-4 py-3 rounded-md text-lg font-medium">
                    <i class="fas fa-users mr-2"></i> Personas
                </a>
            <?php endif; ?>
            <a href="./?contenido=contact" class="text-white hover:bg-primary-800 block px-4 py-3 rounded-md text-lg font-medium">
                <i class="fas fa-envelope mr-2"></i> Contacto
            </a>
            <a href="./?contenido=logout" class="text-red-200 hover:bg-red-600 block px-4 py-3 rounded-md text-lg font-medium">
                <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
            </a>
        </div>
    </div>
</nav>

<!-- Script para abrir/cerrar menús con click -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    const btnAplicaciones = document.getElementById("btn-aplicaciones");
    const menuAplicaciones = document.getElementById("menu-aplicaciones");

    const btnUsuario = document.getElementById("btn-usuario");
    const menuUsuario = document.getElementById("menu-usuario");

    function toggleMenu(button, menu) {
        button.addEventListener("click", () => {
            menu.classList.toggle("hidden");
        });
    }

    if (btnAplicaciones && menuAplicaciones) {
        toggleMenu(btnAplicaciones, menuAplicaciones);
    }
    if (btnUsuario && menuUsuario) {
        toggleMenu(btnUsuario, menuUsuario);
    }

    // Cerrar menú si clic fuera
    document.addEventListener("click", (e) => {
        if (menuAplicaciones && !btnAplicaciones.contains(e.target) && !menuAplicaciones.contains(e.target)) {
            menuAplicaciones.classList.add("hidden");
        }
        if (menuUsuario && !btnUsuario.contains(e.target) && !menuUsuario.contains(e.target)) {
            menuUsuario.classList.add("hidden");
        }
    });

    // Mobile toggle
    const mobileBtn = document.getElementById("mobile-menu-button");
    const mobileMenu = document.getElementById("mobile-menu");
    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener("click", () => {
            mobileMenu.classList.toggle("hidden");
        });
    }
});
</script>
