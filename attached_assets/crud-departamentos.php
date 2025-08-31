<?php
    #entradas
    $accion             = $_REQUEST[ 'accion'     ] ?? "crear" ;
    ## campos de la base y el formulario
    $id_departamento        = $_REQUEST[ 'id_departamento'     ] ?? ""      ;
    $codigo_departamento    = $_REQUEST[ 'codigo_departamento'     ] ?? ""      ;
    $nombre_departamento    = $_REQUEST[ 'nombre_departamento' ] ?? ""      ;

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

    #### agregado, editado o borrado de departamentos ####
    switch ( $accion ) {
        case "agregar":
            $sql = "
                insert into
                departamento (
                    codigo_departamento,
                    nombre_departamento         
                )
                values (
                    ?, ?
                )
            " ;
            $parametros = [
              
                $codigo_departamento,
                $nombre_departamento
            ];
            $accesoBase = true ;
        break ;

        case "editar":
            $sql = "
                update
                    departamento
                set
                  
                    nombre_departamento = ?
                where
                    id_departamento = ?
            " ;
            $parametros = [
                $nombre_departamento,
                $id_departamento
            ];
            $accesoBase = true ;
            break ;
        case "borrar":
            $sql = "
                delete from
                    departamento
                where
                    id_departamento = ?
            " ;
            $parametros = [
                $id_departamento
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
            $id_departamento    = "" ;
            $codigo_departamento = "" ;
            $nombre_departamento = "" ;
            $accion     = "crear" ;
        }
    }

    #### consulta de un solo rol por id_departamento ####
    if ( $id_departamento )  {
        $sql = "
            select
                *
            from
                departamento
            where
                id_departamento = ?
        " ;
        $parametros = [ $id_departamento ] ;
        $rolConsulta = consultar( $base, $sql, $parametros ) ;
        if ($rolConsulta && count($rolConsulta) > 0) {
            $id_departamento = $rolConsulta[0]['id_departamento'];
            $codigo_departamento = $rolConsulta[0]['codigo_departamento'];
            $nombre_departamento = $rolConsulta[0]['nombre_departamento'];
        }
    }

    #### Listado de todos los departamentos existentes ####
    $sql = "
        select
            row_number() over(
                order by
                    codigo_departamento
            ) as departamento_numero,
            *
        from
            departamento
    ";
    $departamentos = consultar( $base, $sql ) ;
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
    CRUD Departamentos
</h1>
<!-- fomrulario -->
<form action='./' method='post'>
    <input type='hidden' name='contenido' value='departamentos'   />
    <input type='hidden' name='accion'    value='<?= $accionFormulario ?>' />
    <input type='hidden' name='id_departamento'    value='<?= $id_departamento ?>' />
    
    <!-- Acción relevante -->
    <div class='row justify-content-center'>
        <div class='col-12 col-md-6'>
            <div class='card'>
                <div class='card-header'>
                    <h1>
                        <?= $tituloFormulario ?> DEPARTAMENTO
                    </h1>
                </div>
                <div class='card-body'>
                    <div class='row g-3'>
                        <div class='col-2'>
                            <div class='form-floating'>
                                <input type='text' name='codigo_departamento' id='codigo_departamento' class='form-control' placeholder='Código' value='<?= $codigo_departamento ?>' required <?= $editableFormulario ?>/>
                                <label for='codigo_departamento'>
                                    Código
                                </label>
                            </div>
                        </div>
                        <div class='col-10'>
                            <div class='form-floating'>
                                <input type='text' name='nombre_departamento' id='nombre_departamento' class='form-control' placeholder='Nombre de departamento' value='<?= $nombre_departamento ?>' required <?= $editableFormulario ?>/>
                                <label for='nombre_departamento'>
                                    Nombre de departamento
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class='card-footer'>
                    <div class='row g-3'>
                        <div class='col-6'>
                            <a class='btn btn-warning w-100' href='./?contenido=departamentos'>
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
            Departamento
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
    foreach ( $departamentos as $departamento) {
?>

<!-- fila de la tabla -->
<div class='row'>
    <div class='col-2 border'>
        <p>
            <?= $departamento["departamento_numero"] ?>
        </p>
    </div>
    
    <div class='col-6 border'>
        <p>
            <?= $departamento["codigo_departamento"] ?> <?= $departamento["nombre_departamento"] ?>
        </p>
    </div>
    <div class='col-4 border'>
        <h4>
            <a class='btn btn-primary' href='./?contenido=departamentos&accion=modificar&id_departamento=<?= $departamento["id_departamento"] ?>'>
                &#9998;
                <span class='d-none d-md-inline'>
                    Editar
                </span>

            </a>
            <a class='btn btn-danger' href='./?contenido=departamentos&accion=eliminar&id_departamento=<?= $departamento["id_departamento"] ?>'>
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