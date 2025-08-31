<?php
    function mostrarValor( $variable ) {
        echo "
            <pre class='bg-warning'>
            " . print_r( $variable, true ) . "
            </pre>
        ";
    }


    function paginas() {
        # entradas
        $contenido = $_REQUEST['contenido'] ?? "home" ;
    //Añade esta linea
        $pagina    = "" ;

        // Verifica si el usuario tiene privilegios de administrador 
        $esAdmin = $_SESSION['esAdmin'] ?? false ;

        #proceso
        switch ( $contenido ) {
            case "contact":
                $pagina = "../pages/contact.php" ;
                break ;

            case "about":    
                $pagina = "../pages/about.php" ;
                break ;

            case "home":
                $pagina = "../pages/home.php" ;
                break ;

            case "login":  
                $pagina = "../pages/login.php" ;
                
            /**
             * Maneja el caso "salir" (logout) en la declaración switch.
             */
            break ;
            case "salir":
                $pagina = "../pages/logout.php" ;
                break ;

            default:
                $pagina = "../pages/404.php" ;
                break ;

        }

        // Si el usuario es administrador, verifica si se ha solicitado una página del CRUD
        if ($esAdmin) {
            switch ( $contenido ) {
                case "roles":
                    $pagina = "../includes/admin/crud-roles.php" ;
                    break;

                case "personas":
                    $pagina = "../includes/admin/crud-personas.php" ;
                    break;

                case "departamentos":
                    $pagina = "../includes/admin/crud-departamentos.php" ;
                    break;

                case "municipios":
                    $pagina = "../includes/admin/crud-municipios.php" ;
                    break;

                case "distritos":
                    $pagina = "../includes/admin/crud-distritos.php" ;
                    break;

                case "centros":
                    $pagina = "../includes/admin/crud-centros.php" ;
                    break;
                }  
                
        }
        // Si el usuario es GT
        if ($esUsuario){
            switch($contenido) {
                case "visitas";
                    $pagina = "../includes/usuario/crud-visitas.php";
                break;
            }
        }
        #salidas
        return $pagina ;
    }

    // Función para comprobar si el usuario ha iniciado sesión y comprueba cuando ingresa
    function comprobarIngreso() {
        include "../config/config.php";

        #Entradas
        $cuenta = $_REQUEST['cuenta'] ?? "" ;
        $clave  = $_REQUEST['clave'] ?? "" ;
        $resultado = false ;

        #Proceso
        if ($cuenta && $clave) {
            if ($cuenta == $USUARIO_APP && $clave == $CLAVE_APP) {
                 $resultado= true;
                 $_SESSION['esAdmin'] = true; 
            }
        #Consulta SQL para comprobar cuenta de usuario
             $sql = "
                select
                    id_persona,
                    correo_persona,
                    clave_persona
                from
                    persona
                where
                    correo_persona = ? and
                    clave_persona = ?
            ";
            $parametros = [
                $cuenta,
                $clave
            ];
            $consulta = consultar($base,  $sql);
           
        }
        #Salidas
        return $resultado ;     
    }
?>