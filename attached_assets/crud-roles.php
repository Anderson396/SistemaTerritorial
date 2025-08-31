<?php
    #entradas
    $accion             = $_REQUEST[ 'accion'     ] ?? "crear" ;
    ## campos de la base y el formulario
    $nombre_rol         = $_REQUEST[ 'nombre_rol' ] ?? ""      ;
    $id_rol             = $_REQUEST[ 'id_rol'     ] ?? ""      ;
    ## controles del formulario
    $botonFormulario    = "" ;
    $accionFormulario   = "" ;
    $colorFormulario    = "" ;
    $editableFormulario = "" ;
    ## control de la base
    $base               = conectar() ;
    $accesoBase         = false ;

    #proceso

    #### modelo ####

    #### agregado, editado o borrado de roles ####
    switch ( $accion ) {
        case "agregar":
            $sql = "
                insert into
                rol (
                    nombre_rol
                )
                values (
                    ?
                )

            " ;
            $parametros = [
                $nombre_rol
            ];
            $accesoBase = true ;
            break ;
        case "editar":
            $sql = "
                update
                    rol
                set
                    nombre_rol = ?
                where
                    id_rol = ?
            " ;
            $parametros = [
                $nombre_rol,
                $id_rol
            ];
            $accesoBase = true ;
            break ;
        case "borrar":
            $sql = "
                delete from
                    rol
                where
                    id_rol = ?
            " ;
            $parametros = [
                $id_rol
            ] ;
            $accesoBase = true ;
            break ;
    }

    if ( $accesoBase ) {
        $ejectuar = ejecutar( $base, $sql, $parametros ) ;
        if ( ! $ejectuar ) {
            if ( $accion == "agregar" ) {
                $accion = "crear" ;
            }
            if ( $accion == "editar" ) {
                $accion = "modificar" ;
            }
            if ( $accion == "borrar" ) {
                $accion = "eliminar" ;
            }
        } else {
            #limpieza de formulario
            $nombre_rol = "" ;
            $id_rol     = "" ;
            $accion     = "crear" ;
        }
    }

    #### consulta de un solo rol por id_rol ####
    if ( $id_rol )  {
        $sql = "
            select
                *
            from
                rol
            where
                id_rol = ?
        " ;
        $parametros = [ $id_rol ] ;
        $rolConsulta = consultar( $base, $sql, $parametros ) ;
        $nombre_rol = $rolConsulta[ 0 ][ 'nombre_rol' ] ;
    }

    #### Listado de todos los roles existentes ####
    $sql = "
        select
            row_number() over(
                order by
                    nombre_rol
            ) as rol_numero,
            *
        from
            rol
    ";
    $roles = consultar( $base, $sql ) ;
    ################

    $tituloFormulario = strtoupper( $accion ) ;
    switch ( $accion ) {
        case "crear":
            $botonFormulario  = "Agregar" ;
            $accionFormulario = "agregar" ;
            $colorFormulario  = "success" ;
            break ;
        case "modificar":
            $botonFormulario  = "Editar"  ;
            $accionFormulario = "editar"  ;
            $colorFormulario  = "primary" ;
            break ;
        case "eliminar":
            $botonFormulario    = "Borrar"   ;
            $accionFormulario   = "borrar"   ;
            $colorFormulario    = "danger"   ;
            $editableFormulario = "disabled" ;
            break ;
    }



    #salidas
?>
<!-- cabecera -->
<h1>
    CRUD de Roles
</h1>
<!-- fomrulario -->
<form action='./' method='post'>
    <input type='hidden' name='contenido' value='roles'   />
    <input type='hidden' name='accion'    value='<?= $accionFormulario ?>' />
    <input type='hidden' name='id_rol'    value='<?= $id_rol ?>' />
    <!-- AcciÃ³n relevante -->
    <div class='row justify-content-center'>
        <div class='col-12 col-md-6'>
            <div class='card'>
                <div class='card-header'>
                    <h1>
                        <?= $tituloFormulario ?> ROL
                    </h1>
                </div>
                <div class='card-body'>
                    <div class='row g-3'>
                        <div class='col-12'>
                            <div class='form-floating'>
                                <input type='text' name='nombre_rol' id='nombre_rol' class='form-control' placeholder='Nombre de Rol'  value='<?= $nombre_rol ?>' required <?= $editableFormulario ?> />
                                <label for='nombre_rol'>
                                    Nombre de Rol
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class='card-footer'>
                    <div class='row g-3'>
                        <div class='col-6'>
                            <a class='btn btn-warning w-100' href='./?contenido=roles'>
                                Cancelar
                            </a>
                        </div>
                        <div class='col-6'>
                            <button class='btn btn-<?= $colorFormulario ?> w-100' type='submit'>
                                <?= $botonFormulario ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Lista de roles -->
<hr>
<div class='row bg-dark text-white'>
    <div class='col-2 border'>
        <h4>
            No
        </h4>
    </div>
    <div class='col-6 border'>
        <h4>
            Rol
        </h4>
    </div>
    <div class='col-4 border'>
        <h4>
            Acciones
        </h4>
    </div>
</div>

<?php
    # inicio del for
    foreach ( $roles as $rol ) {
?>

<!-- fila de la tabla -->
<div class='row'>
    <div class='col-2 border'>
        <h4>
            <?= $rol["rol_numero"] ?>
        </h4>
    </div>
    <div class='col-6 border'>
        <h4>
            <?= $rol["nombre_rol"] ?>
        </h4>
    </div>
    <div class='col-4 border'>
        <h4>
            <a class='btn btn-primary' href='./?contenido=roles&accion=modificar&id_rol=<?= $rol["id_rol"] ?>'>
                &#9998;
                <span class='d-none d-md-inline'>
                    Editar
                </span>

            </a>
            <a class='btn btn-danger' href='./?contenido=roles&accion=eliminar&id_rol=<?= $rol["id_rol"] ?>'>
                &#128465;
                <span class='d-none d-md-inline'>
                    Borrar
                </span>
            </a>
        </h4>
    </div>
</div>

<?php
        # fin del for
    }
?>