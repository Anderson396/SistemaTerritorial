<?php
#Entradas
    $esAdmin = $_SESSION['esAdmin'] ?? false ;
    $esUsuario = $_SESSION['esUsuario'] ?? false ;
    $botonES = "login" ;
    /* Agrega esta linea */
    $menuAdmin = "" ;
#Proceso
    if ($esAdmin || $esUsuario) {
        $botonES = "logout" ;
        /* Agrega el If */
        if ($esAdmin) {
            $menuAdmin = "../includes/header-admin.php" ;
            $botonES = "logout" ;
        }
        if ($esUsuario) {
            $menuUsuario = "../includes/header-usuario.php" ;
            $botonES = "logout" ;
        }
    }
?>
<!--Salidas-->
<nav class='navbar navbar-expand-lg navbar-dark bg-primary'>
    <div class='container-fluid'>
        <a class='navbar-brand' href='./'>
            Sistema
        </a>
        <button class='navbar-toggler' type='button' data-bs-toggle='collapse' data-bs-target='#menuSuperior' aria-controls='navbarSupportedContent' aria-expanded='false' aria-label='Toggle navigation'>
            <span class='navbar-toggler-icon'></span>
        </button>
        <div class='collapse navbar-collapse' id='menuSuperior'>
            <ul class='navbar-nav me-auto mb-2 mb-lg-0'>
                <li class='nav-item'>
                    <a class='nav-link' href='./'>Inicio</a>
                </li>
                <li class='nav-item'>
                    <a class='nav-link' href='./?contenido=contact'>Contactos</a>
                </li>
                <li class='nav-item'>
                    <a class='nav-link' href='./?contenido=about'>SOBRE NOSOTROS</a>
                </li>

         <!--Agrega la condicional-->
                <?php
                    if ($esAdmin) {
                        include $menuAdmin;
                    }
                ?>

            </ul>
            <span class="navbar-text"> <!-- crear el boton navegación para que salga un boton al final de la barra --></span>
                <?php
                    include "../includes/header-$botonES.php";
                ?>
            </span>
        </div>
    </div>
</nav>

 