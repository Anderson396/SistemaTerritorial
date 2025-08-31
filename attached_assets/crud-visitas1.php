<?php

    # entradas
    # ----------------------------------------------------------------------------------------------------------#

    // Variables del formulario y la base de datos
    $accion                      = $_REQUEST[ 'accion'                      ] ?? "" ;
    $id_visita                   = $_REQUEST[ 'id_visita'                   ] ?? "" ;
    // el id_persona se obtiene cuando se hace el login en funciones : comprobarIngreso()
    $id_persona                  = $_SESSION[ 'idPersona'                   ] ?? "" ;
    $institucion                 = $_REQUEST[ 'institucion'                 ] ?? "" ;
    $turno_visita                = $_REQUEST[ 'turno_visita'                ] ?? "" ;
    $seccion_visita              = $_REQUEST[ 'seccion_visita'              ] ?? "" ;
    $cantidad_estudiantes_visita = $_REQUEST[ 'cantidad_estudiantes_visita' ] ?? 0  ;
    $observacion_visita          = $_REQUEST[ 'observacion_visita'          ] ?? "" ;
    $fecha_visita                = $_REQUEST[ 'fecha_visita'                ] ?? "" ;
    // bloque de variables extenso
    $pregunta0101                = $_REQUEST[ 'pregunta0101'                ] ?? "" ;
    $pregunta0101_comentario     = $_REQUEST[ 'pregunta0101_comentario'     ] ?? "" ;
    $pregunta0102                = $_REQUEST[ 'pregunta0102'                ] ?? "" ;
    $pregunta0102_comentario     = $_REQUEST[ 'pregunta0102_comentario'     ] ?? "" ;
    $pregunta0103                = $_REQUEST[ 'pregunta0103'                ] ?? "" ;
    $pregunta0103_comentario     = $_REQUEST[ 'pregunta0103_comentario'     ] ?? "" ;
    $pregunta0104                = $_REQUEST[ 'pregunta0104'                ] ?? "" ;
    $pregunta0104_comentario     = $_REQUEST[ 'pregunta0104_comentario'     ] ?? "" ;
    $pregunta0105                = $_REQUEST[ 'pregunta0105'                ] ?? "" ;
    $pregunta0105_comentario     = $_REQUEST[ 'pregunta0105_comentario'     ] ?? "" ;
    $pregunta0106                = $_REQUEST[ 'pregunta0106'                ] ?? "" ;
    $pregunta0106_comentario     = $_REQUEST[ 'pregunta0106_comentario'     ] ?? "" ;
    $pregunta0107                = $_REQUEST[ 'pregunta0107'                ] ?? "" ;
    $pregunta0107_comentario     = $_REQUEST[ 'pregunta0107_comentario'     ] ?? "" ;
    $pregunta0201                = $_REQUEST[ 'pregunta0201'                ] ?? "" ;
    $pregunta0201_comentario     = $_REQUEST[ 'pregunta0201_comentario'     ] ?? "" ;
    $pregunta0202                = $_REQUEST[ 'pregunta0202'                ] ?? "" ;
    $pregunta0202_comentario     = $_REQUEST[ 'pregunta0202_comentario'     ] ?? "" ;
    $pregunta0203                = $_REQUEST[ 'pregunta0203'                ] ?? "" ;
    $pregunta0203_comentario     = $_REQUEST[ 'pregunta0203_comentario'     ] ?? "" ;
    $pregunta0204                = $_REQUEST[ 'pregunta0204'                ] ?? "" ;
    $pregunta0204_comentario     = $_REQUEST[ 'pregunta0204_comentario'     ] ?? "" ;
    $pregunta0205                = $_REQUEST[ 'pregunta0205'                ] ?? "" ;
    $pregunta0205_comentario     = $_REQUEST[ 'pregunta0205_comentario'     ] ?? "" ;
    $pregunta0206                = $_REQUEST[ 'pregunta0206'                ] ?? "" ;
    $pregunta0206_comentario     = $_REQUEST[ 'pregunta0206_comentario'     ] ?? "" ;
    $pregunta0207                = $_REQUEST[ 'pregunta0207'                ] ?? "" ;
    $pregunta0207_comentario     = $_REQUEST[ 'pregunta0207_comentario'     ] ?? "" ;
    $pregunta0301                = $_REQUEST[ 'pregunta0301'                ] ?? "" ;
    $pregunta0301_comentario     = $_REQUEST[ 'pregunta0301_comentario'     ] ?? "" ;
    $pregunta0302                = $_REQUEST[ 'pregunta0302'                ] ?? "" ;
    $pregunta0302_comentario     = $_REQUEST[ 'pregunta0302_comentario'     ] ?? "" ;
    $pregunta0303                = $_REQUEST[ 'pregunta0303'                ] ?? "" ;
    $pregunta0303_comentario     = $_REQUEST[ 'pregunta0303_comentario'     ] ?? "" ;
    $pregunta0304                = $_REQUEST[ 'pregunta0304'                ] ?? "" ;
    $pregunta0304_comentario     = $_REQUEST[ 'pregunta0304_comentario'     ] ?? "" ;
    $pregunta0305                = $_REQUEST[ 'pregunta0305'                ] ?? "" ;
    $pregunta0305_comentario     = $_REQUEST[ 'pregunta0305_comentario'     ] ?? "" ;
    $pregunta0306                = $_REQUEST[ 'pregunta0306'                ] ?? "" ;
    $pregunta0306_comentario     = $_REQUEST[ 'pregunta0306_comentario'     ] ?? "" ;
    $pregunta0307                = $_REQUEST[ 'pregunta0307'                ] ?? "" ;
    $pregunta0307_comentario     = $_REQUEST[ 'pregunta0307_comentario'     ] ?? "" ;

    // convertir del formulario los grados a un arreglo
    if ( isset(  $_REQUEST[ 'grado_visita' ] ) ) {
        $grado_visita            = implode( "," , $_REQUEST[ 'grado_visita' ] ) ;
    } else {
        $grado_visita            = "" ;
    }

    // Variables para procesos
    $limpiar_variables        = false   ;
    $accion_del_formulario    = ""      ;
    $color_del_boton          = ""      ;
    $campo_deshabilitado      = ""      ;
    $lista_instituciones      = array() ;
    $institucion_seleccionada = ""      ;
    $turno_visita_seleccion   = [
        "matutino"   => "",
        "vespertino" => "",
        "nocturno"   => ""
    ];
    $lista_de_grados          = explode( ',' , "I0,I1,I2,I3,S4,S5,S6,1o,2o,3o,4o,5o,6o,7o,8o,9o,1B,2B,3B" ) ;
    $grado_seleccion          = array() ;
    $grados_encontrados       = array() ;
    $visitas                  = array() ;

    // Variables para el paginado de la lista de visitas en la parte inferior
    $pagina_de_lista  = $_REQUEST[ 'pagina_de_lista' ] ?? 0 ;
    $desfase          = 20 ;
    $pagina_anterior  = $pagina_de_lista - 1 ;
    $pagina_siguiente = $pagina_de_lista + 1 ;

    // Variables auxiliares para el modelo
    $parametros = [] ;

    // Conectar a la base
    $conexion  = conectar() ;

    # procesos
    # ----------------------------------------------------------------------------------------------------------#
    // procesar las acciones con la base de datos

    switch ( $accion ) {
        case "agregar":
            $codigo = substr( $institucion , 0 , 5 ) ;
            $sql = "
                insert into
                visita (
                    id_persona,
                    id_institucion,
                    turno_visita,
                    grado_visita,
                    seccion_visita,
                    cantidad_estudiantes_visita,
                    observacion_visita,
                    fecha_visita,
                    pregunta0101, pregunta0101_comentario,
                    pregunta0102, pregunta0102_comentario,
                    pregunta0103, pregunta0103_comentario,
                    pregunta0104, pregunta0104_comentario,
                    pregunta0105, pregunta0105_comentario,
                    pregunta0106, pregunta0106_comentario,
                    pregunta0107, pregunta0107_comentario,
                    pregunta0201, pregunta0201_comentario,
                    pregunta0202, pregunta0202_comentario,
                    pregunta0203, pregunta0203_comentario,
                    pregunta0204, pregunta0204_comentario,
                    pregunta0205, pregunta0205_comentario,
                    pregunta0206, pregunta0206_comentario,
                    pregunta0207, pregunta0207_comentario,
                    pregunta0301, pregunta0301_comentario,
                    pregunta0302, pregunta0302_comentario,
                    pregunta0303, pregunta0303_comentario,
                    pregunta0304, pregunta0304_comentario,
                    pregunta0305, pregunta0305_comentario,
                    pregunta0306, pregunta0306_comentario,
                    pregunta0307, pregunta0307_comentario
                )
                values (
                    ?,
                    (
                        select
                            id_institucion
                        from
                            institucion
                        where
                            codigo_de_infraestructura = ?
                    ),
                    ?, ?, ?, ?, ?, ?,
                    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
                    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
                    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
                )
            " ;
            $parametros = [
                $id_persona,
                $codigo,
                $turno_visita,
                $grado_visita,
                $seccion_visita,
                $cantidad_estudiantes_visita,
                $observacion_visita,
                $fecha_visita,
                $pregunta0101, $pregunta0101_comentario,
                $pregunta0102, $pregunta0102_comentario,
                $pregunta0103, $pregunta0103_comentario,
                $pregunta0104, $pregunta0104_comentario,
                $pregunta0105, $pregunta0105_comentario,
                $pregunta0106, $pregunta0106_comentario,
                $pregunta0107, $pregunta0107_comentario,
                $pregunta0201, $pregunta0201_comentario,
                $pregunta0202, $pregunta0202_comentario,
                $pregunta0203, $pregunta0203_comentario,
                $pregunta0204, $pregunta0204_comentario,
                $pregunta0205, $pregunta0205_comentario,
                $pregunta0206, $pregunta0206_comentario,
                $pregunta0207, $pregunta0207_comentario,
                $pregunta0301, $pregunta0301_comentario,
                $pregunta0302, $pregunta0302_comentario,
                $pregunta0303, $pregunta0303_comentario,
                $pregunta0304, $pregunta0304_comentario,
                $pregunta0305, $pregunta0305_comentario,
                $pregunta0306, $pregunta0306_comentario,
                $pregunta0307, $pregunta0307_comentario
            ] ;
            $resultado  = ejecutar( $conexion , $sql , $parametros ) ;
            $accion = "" ;
            if ( ! $resultado ) {
                $accion = "crear" ;
                //$institucion_seleccionada = $institucion ;
            } else {
                $sql = "
                    select
                        id_institucion
                    from
                        institucion
                    where
                        codigo_de_infraestructura = ?
                ";
                $parametros        = [ $codigo ];
                $busqueda          = consultar( $conexion , $sql , $parametros ) ;
                $id_institucion    = $busqueda[0]['id_institucion'] ;
                $limpiar_variables = true;
            }
            break;
        case "editar":
            $codigo = substr( $institucion , 0 , 5 ) ;
            $sql = "
                update
                    visita
                set
                    id_persona                  = ? ,
                    id_institucion              = (
                        select
                            id_institucion
                        from
                            institucion
                        where
                            codigo_de_infraestructura = ?
                    ) ,
                    turno_visita                = ? ,
                    grado_visita                = ? ,
                    seccion_visita              = ? ,
                    cantidad_estudiantes_visita = ? ,
                    observacion_visita          = ? ,
                    fecha_visita                = ? ,
                    pregunta0101 = ? , pregunta0101_comentario = ? ,
                    pregunta0102 = ? , pregunta0102_comentario = ? ,
                    pregunta0103 = ? , pregunta0103_comentario = ? ,
                    pregunta0104 = ? , pregunta0104_comentario = ? ,
                    pregunta0105 = ? , pregunta0105_comentario = ? ,
                    pregunta0106 = ? , pregunta0106_comentario = ? ,
                    pregunta0107 = ? , pregunta0107_comentario = ? ,
                    pregunta0201 = ? , pregunta0201_comentario = ? ,
                    pregunta0202 = ? , pregunta0202_comentario = ? ,
                    pregunta0203 = ? , pregunta0203_comentario = ? ,
                    pregunta0204 = ? , pregunta0204_comentario = ? ,
                    pregunta0205 = ? , pregunta0205_comentario = ? ,
                    pregunta0206 = ? , pregunta0206_comentario = ? ,
                    pregunta0207 = ? , pregunta0207_comentario = ? ,
                    pregunta0301 = ? , pregunta0301_comentario = ? ,
                    pregunta0302 = ? , pregunta0302_comentario = ? ,
                    pregunta0303 = ? , pregunta0303_comentario = ? ,
                    pregunta0304 = ? , pregunta0304_comentario = ? ,
                    pregunta0305 = ? , pregunta0305_comentario = ? ,
                    pregunta0306 = ? , pregunta0306_comentario = ? ,
                    pregunta0307 = ? , pregunta0307_comentario = ?
                where
                    id_visita = ?
            " ;
            $parametros = [
                $id_persona,
                $codigo,
                $turno_visita,
                $grado_visita,
                $seccion_visita,
                $cantidad_estudiantes_visita,
                $observacion_visita,
                $fecha_visita,
                $pregunta0101, $pregunta0101_comentario,
                $pregunta0102, $pregunta0102_comentario,
                $pregunta0103, $pregunta0103_comentario,
                $pregunta0104, $pregunta0104_comentario,
                $pregunta0105, $pregunta0105_comentario,
                $pregunta0106, $pregunta0106_comentario,
                $pregunta0107, $pregunta0107_comentario,
                $pregunta0201, $pregunta0201_comentario,
                $pregunta0202, $pregunta0202_comentario,
                $pregunta0203, $pregunta0203_comentario,
                $pregunta0204, $pregunta0204_comentario,
                $pregunta0205, $pregunta0205_comentario,
                $pregunta0206, $pregunta0206_comentario,
                $pregunta0207, $pregunta0207_comentario,
                $pregunta0301, $pregunta0301_comentario,
                $pregunta0302, $pregunta0302_comentario,
                $pregunta0303, $pregunta0303_comentario,
                $pregunta0304, $pregunta0304_comentario,
                $pregunta0305, $pregunta0305_comentario,
                $pregunta0306, $pregunta0306_comentario,
                $pregunta0307, $pregunta0307_comentario,
                $id_visita
            ] ;
            $resultado  = ejecutar( $conexion , $sql , $parametros ) ;
            $accion = "" ;
            if ( ! $resultado ) {
                $accion = "modificar" ;
            } else {
                $limpiar_variables = true;
            }
            break;
        case "borrar":
            $sql = "
                delete from
                    visita
                where
                    id_visita = ?
            " ;
            $parametros = [ $id_visita ] ;
            $resultado  = ejecutar( $conexion , $sql , $parametros ) ;
            $accion = "" ;
            if ( ! $resultado ) {
                $accion = "eliminar" ;
            } else {
                $limpiar_variables = true;
            }
            break;
    }

    if ( $limpiar_variables ) {
        $turno_visita                = ""      ;
        $grado_visita                = ""    ;
        $seccion_visita              = ""      ;
        $cantidad_estudiantes_visita = 0       ;
        $observacion_visita          = ""      ;
        $fecha_visita                = ""      ;
        $id_visita                   = ""      ;
        $pregunta0101 = "" ; $pregunta0101_comentario = "" ;
        $pregunta0102 = "" ; $pregunta0102_comentario = "" ;
        $pregunta0103 = "" ; $pregunta0103_comentario = "" ;
        $pregunta0104 = "" ; $pregunta0104_comentario = "" ;
        $pregunta0105 = "" ; $pregunta0105_comentario = "" ;
        $pregunta0106 = "" ; $pregunta0106_comentario = "" ;
        $pregunta0107 = "" ; $pregunta0107_comentario = "" ;
        $pregunta0201 = "" ; $pregunta0201_comentario = "" ;
        $pregunta0202 = "" ; $pregunta0202_comentario = "" ;
        $pregunta0203 = "" ; $pregunta0203_comentario = "" ;
        $pregunta0204 = "" ; $pregunta0204_comentario = "" ;
        $pregunta0205 = "" ; $pregunta0205_comentario = "" ;
        $pregunta0206 = "" ; $pregunta0206_comentario = "" ;
        $pregunta0207 = "" ; $pregunta0207_comentario = "" ;
        $pregunta0301 = "" ; $pregunta0301_comentario = "" ;
        $pregunta0302 = "" ; $pregunta0302_comentario = "" ;
        $pregunta0303 = "" ; $pregunta0303_comentario = "" ;
        $pregunta0304 = "" ; $pregunta0304_comentario = "" ;
        $pregunta0305 = "" ; $pregunta0305_comentario = "" ;
        $pregunta0306 = "" ; $pregunta0306_comentario = "" ;
        $pregunta0307 = "" ; $pregunta0307_comentario = "" ;
     }

    // obtener una li = "" ;ta de centros escolares del departamento donde labora la persona seg↓n si id_persona
    $sql = "
        select
            id_institucion,
            nombre_municipio,
            nombre_distrito,
            codigo_de_infraestructura,
            nombre_institucion
        from
            instituciones
        where
            id_departamento = (
                select
                    id_departamento_labora
                from
                    persona
                where
                    id_persona = ?
            )
        order by
            nombre_distrito,
            codigo_de_infraestructura
    ";
    $parametros = [ $id_persona ] ;
    $lista_instituciones = consultar( $conexion , $sql , $parametros ) ;

    // procesar las acciones del formulario
    switch ( $accion ) {
        case "crear":
            $accion_del_formulario = "agregar" ;
            $color_del_boton       = "success" ;
            $campo_deshabilitado   = ""        ;
            break;
        case "modificar":
            $accion_del_formulario = "editar" ;
            $color_del_boton       = "primary"   ;
            $campo_deshabilitado   = ""       ;
            break;
        case "eliminar":
            $accion_del_formulario = "borrar"  ;
            $color_del_boton       = "danger"   ;
            $campo_deshabilitado   = "disabled" ;
            break;
        default:
            $accion_del_formulario = "agregar" ;
            $color_del_boton       = "success" ;
            $campo_deshabilitado   = ""        ;
            break;
    }

    if ( $accion == "modificar" || $accion == "eliminar" ) {
        $sql = "
            select
                *
            from
                visitas
            where
                id_visita = ?
        " ;
        $parametros = [ $id_visita ] ;
        $resultado  = consultar( $conexion , $sql , $parametros ) ;

        $id_persona                  = $resultado[0]['id_persona_visita'           ] ;
        $id_institucion              = $resultado[0]['id_institucion_visita'       ] ;
        $turno_visita                = $resultado[0]['turno_visita'                ] ;
        $grado_visita                = $resultado[0]['grado_visita'                ] ;
        $seccion_visita              = $resultado[0]['seccion_visita'              ] ;
        $cantidad_estudiantes_visita = $resultado[0]['cantidad_estudiantes_visita' ] ;
        $observacion_visita          = $resultado[0]['observacion_visita'          ] ;
        $fecha_visita                = $resultado[0]['fecha_visita'                ] ;
        $pregunta0101                = $resultado[0]['pregunta0101'                ] ;
        $pregunta0101_comentario     = $resultado[0]['pregunta0101_comentario'     ] ;
        $pregunta0102                = $resultado[0]['pregunta0102'                ] ;
        $pregunta0102_comentario     = $resultado[0]['pregunta0102_comentario'     ] ;
        $pregunta0103                = $resultado[0]['pregunta0103'                ] ;
        $pregunta0103_comentario     = $resultado[0]['pregunta0103_comentario'     ] ;
        $pregunta0104                = $resultado[0]['pregunta0104'                ] ;
        $pregunta0104_comentario     = $resultado[0]['pregunta0104_comentario'     ] ;
        $pregunta0105                = $resultado[0]['pregunta0105'                ] ;
        $pregunta0105_comentario     = $resultado[0]['pregunta0105_comentario'     ] ;
        $pregunta0106                = $resultado[0]['pregunta0106'                ] ;
        $pregunta0106_comentario     = $resultado[0]['pregunta0106_comentario'     ] ;
        $pregunta0107                = $resultado[0]['pregunta0107'                ] ;
        $pregunta0107_comentario     = $resultado[0]['pregunta0107_comentario'     ] ;
        $pregunta0201                = $resultado[0]['pregunta0201'                ] ;
        $pregunta0201_comentario     = $resultado[0]['pregunta0201_comentario'     ] ;
        $pregunta0202                = $resultado[0]['pregunta0202'                ] ;
        $pregunta0202_comentario     = $resultado[0]['pregunta0202_comentario'     ] ;
        $pregunta0203                = $resultado[0]['pregunta0203'                ] ;
        $pregunta0203_comentario     = $resultado[0]['pregunta0203_comentario'     ] ;
        $pregunta0204                = $resultado[0]['pregunta0204'                ] ;
        $pregunta0204_comentario     = $resultado[0]['pregunta0204_comentario'     ] ;
        $pregunta0205                = $resultado[0]['pregunta0205'                ] ;
        $pregunta0205_comentario     = $resultado[0]['pregunta0205_comentario'     ] ;
        $pregunta0206                = $resultado[0]['pregunta0206'                ] ;
        $pregunta0206_comentario     = $resultado[0]['pregunta0206_comentario'     ] ;
        $pregunta0207                = $resultado[0]['pregunta0207'                ] ;
        $pregunta0207_comentario     = $resultado[0]['pregunta0207_comentario'     ] ;
        $pregunta0301                = $resultado[0]['pregunta0301'                ] ;
        $pregunta0301_comentario     = $resultado[0]['pregunta0301_comentario'     ] ;
        $pregunta0302                = $resultado[0]['pregunta0302'                ] ;
        $pregunta0302_comentario     = $resultado[0]['pregunta0302_comentario'     ] ;
        $pregunta0303                = $resultado[0]['pregunta0303'                ] ;
        $pregunta0303_comentario     = $resultado[0]['pregunta0303_comentario'     ] ;
        $pregunta0304                = $resultado[0]['pregunta0304'                ] ;
        $pregunta0304_comentario     = $resultado[0]['pregunta0304_comentario'     ] ;
        $pregunta0305                = $resultado[0]['pregunta0305'                ] ;
        $pregunta0305_comentario     = $resultado[0]['pregunta0305_comentario'     ] ;
        $pregunta0306                = $resultado[0]['pregunta0306'                ] ;
        $pregunta0306_comentario     = $resultado[0]['pregunta0306_comentario'     ] ;
        $pregunta0307                = $resultado[0]['pregunta0307'                ] ;
        $pregunta0307_comentario     = $resultado[0]['pregunta0307_comentario'     ] ;
    }

        // verificar los turnos seleccionados en el formulario
    if ( $turno_visita ) {
        $turno_visita_seleccion[ $turno_visita ] = "selected" ;
    }

    // llenar el arreglo de seleccion de grados
    $grado_seleccion    = array_fill( 0, count( $lista_de_grados ) , "" ) ;
    $grados_encontrados = explode( "," , $grado_visita ) ;

    // marcar los grados encontrados
    foreach( $grados_encontrados as $grado ) {
        if ( array_search( $grado , $lista_de_grados ) !== false ) {
            $grado_seleccion[ array_search( $grado , $lista_de_grados ) ] = "checked";
        }
    }


    // listar todas las visitas
    $sql = "
        select
            row_number() over(
                order by
                    fecha_visita desc,
                    codigo_de_infraestructura_visita
            ) as visita_numero,
            *
        from
            visitas
        where
            id_persona_visita = ?
        order by
            visita_numero
        limit ?
        offset ?
    " ;

    if ( $pagina_de_lista <= 0 ) {
        $pagina_de_lista = 0 ;
        $pagina_anterior = 0 ;
    }

    $parametros = [ $id_persona , $desfase , $pagina_de_lista * $desfase ] ;

    $visitas = consultar( $conexion , $sql  , $parametros ) ;
    if ( count( $visitas ) < $desfase ) {
        $pagina_siguiente = 0 ;
    }


    # salidas

    # ----------------------------------------------------------------------------------------------------------#
?>

<h1>
    Registro de visitas
</h1>

<form action='./' method='post'>
    <input type='hidden' name='contenido'  value='visitas'                       />
    <input type='hidden' name='accion'     value='<?= $accion_del_formulario ?>' />
    <input type='hidden' name='id_persona' value='<?= $id_persona ?>'            />
    <input type='hidden' name='id_visita'  value='<?= $id_visita ?>'            />
    <div class='row justify-content-center'>
        <div class='col-12 col-md-6'>
            <div class='card'>
                <div class='card-header'>
                    <h1>
                        Registrar Visita
                    </h1>
                </div>
                <div class='card-body'>
                    <div class='row g-3'>
                        <div class='col-12'>
                            <datalist id='instituciones'>
                                <?php
                                    // listado de cødigos de instituciones y sus nombres
                                    $institucion_seleccionada = "" ;
                                    foreach( $lista_instituciones as $opcion_institucion ) {
                                        if ( $id_institucion == $opcion_institucion[ 'id_institucion' ] ) {
                                            $institucion_seleccionada = "$opcion_institucion[codigo_de_infraestructura]-$opcion_institucion[nombre_institucion]" ;
                                        }
                                ?>
                                        <option value='<?= $opcion_institucion[ 'codigo_de_infraestructura' ] ?>-<?= $opcion_institucion[ 'nombre_institucion' ] ?>'>
                                            <?= $opcion_institucion[ 'codigo_de_infraestructura' ] ?>-<?= $opcion_institucion[ 'nombre_institucion' ] ?>
                                        </option>
                                <?php
                                    }
                                ?>
                            </datalist>
                            <div class='form-floating'>
                                <input type='text' name='institucion' id='institucion' class='form-control' placeholder='Código de infraestructura'  value='<?= $institucion_seleccionada ?>' list= 'instituciones' required <?= $campo_deshabilitado ?> />
                                <label for='institucion'>
                                    Código de infraestructura
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class='row g-3'>
                        <div class='col-12 col-md-4'>
                            <label for='turno_visita' class='form-label'>
                                Turno
                            </label>
                            <select name='turno_visita' id='turno_visita' class='form-select' size='3' required <?= $campo_deshabilitado ?> >
                                <option value='matutino' <?= $turno_visita_seleccion['matutino'] ?> >
                                    matutino
                                </option>
                                <option value='vespertino' <?= $turno_visita_seleccion['vespertino'] ?> >
                                    vespertino
                                </option>
                                <option value='nocturno' <?= $turno_visita_seleccion['nocturno'] ?> >
                                    nocturno
                                </option>
                            </select>
                        </div>
                        <div class='col-12 col-md-8'>
                            <label for='turno_visita' class='form-label'>
                                Grado
                            </label>
                            <!-- Educación inicial y parvularia -->
                            <div class='row'>
                                <div class='col-12 col-md-6'>
                                    <!-- Educación inicial -->
                                    <div class='row border'>
                                        <div class='col-12 col-md-3'>
                                            <div class='form-check'>
                                                <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoI0' value='I0'  <?= $grado_seleccion[0] ?> <?= $campo_deshabilitado ?>>
                                                <label class='form-check-label' for='gradoI0'>
                                                    I0
                                                </label>
                                            </div>
                                        </div>
                                        <div class='col-12 col-md-3'>
                                            <div class='form-check'>
                                                <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoI1' value='I1' <?= $grado_seleccion[1] ?> <?= $campo_deshabilitado ?>>
                                                <label class='form-check-label' for='gradoI1' >
                                                    I1
                                                </label>
                                            </div>
                                        </div>
                                        <div class='col-12 col-md-3'>
                                            <div class='form-check'>
                                                <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoI2' value='I2' <?= $grado_seleccion[2] ?> <?= $campo_deshabilitado ?>>
                                                <label class='form-check-label' for='gradoI2'>
                                                    I2
                                                </label>
                                            </div>
                                        </div>
                                        <div class='col-12 col-md-3'>
                                            <div class='form-check'>
                                                <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoI3' value='I3' <?= $grado_seleccion[3] ?> <?= $campo_deshabilitado ?>>
                                                <label class='form-check-label' for='gradoI3'>
                                                    I3
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class='col-12 col-md-6'>
                                    <!-- educacion parvularia -->
                                    <div class='row border'>
                                        <div class='col-12 col-md-4'>
                                            <div class='form-check'>
                                                <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoS4' value='S4' <?= $grado_seleccion[4] ?> <?= $campo_deshabilitado ?>>
                                                <label class='form-check-label' for='gradoS4'>
                                                    S4
                                                </label>
                                            </div>
                                        </div>
                                        <div class='col-12 col-md-4'>
                                            <div class='form-check'>
                                                <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoS5' value='S5' <?= $grado_seleccion[5] ?> <?= $campo_deshabilitado ?>>
                                                <label class='form-check-label' for='gradoS5'>
                                                    S5
                                                </label>
                                            </div>
                                        </div>
                                        <div class='col-12 col-md-4'>
                                            <div class='form-check'>
                                                <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoS6' value='S6' <?= $grado_seleccion[6] ?> <?= $campo_deshabilitado ?>>
                                                <label class='form-check-label' for='gradoS6'>
                                                    S6
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Educación primaria -->
                            <div class='row border'>
                                <div class='col-12 col-md-2'>
                                    <div class='form-check'>
                                        <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado1o' value='1o' <?= $grado_seleccion[7] ?> <?= $campo_deshabilitado ?>>
                                        <label class='form-check-label' for='grado1o'>
                                            1o
                                        </label>
                                    </div>
                                </div>
                                <div class='col-12 col-md-2'>
                                    <div class='form-check'>
                                        <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado2o' value='2o' <?= $grado_seleccion[8] ?> <?= $campo_deshabilitado ?>>
                                        <label class='form-check-label' for='grado2o' >
                                            2o
                                        </label>
                                    </div>
                                </div>
                                <div class='col-12 col-md-2'>
                                    <div class='form-check'>
                                        <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado3o' value='3o' <?= $grado_seleccion[9] ?> <?= $campo_deshabilitado ?>>
                                        <label class='form-check-label' for='grado3o'>
                                            3o
                                        </label>
                                    </div>
                                </div>
                                <div class='col-12 col-md-2'>
                                    <div class='form-check'>
                                        <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado4o' value='4o' <?= $grado_seleccion[10] ?> <?= $campo_deshabilitado ?>>
                                        <label class='form-check-label' for='grado4o'>
                                            4o
                                        </label>
                                    </div>
                                </div>
                                <div class='col-12 col-md-2'>
                                    <div class='form-check'>
                                        <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado5o' value='5o' <?= $grado_seleccion[11] ?> <?= $campo_deshabilitado ?>>
                                        <label class='form-check-label' for='grado5o'>
                                            5o
                                        </label>
                                    </div>
                                </div>
                                <div class='col-12 col-md-2'>
                                    <div class='form-check'>
                                        <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado6o' value='6o' <?= $grado_seleccion[12] ?> <?= $campo_deshabilitado ?>>
                                        <label class='form-check-label' for='grado6o'>
                                            6o
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <!-- Educación secundaria -->
                            <div class='row border'>
                                <div class='col-12 col-md-2'>
                                    <div class='form-check'>
                                        <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado7o' value='7o' <?= $grado_seleccion[13] ?> <?= $campo_deshabilitado ?>>
                                        <label class='form-check-label' for='grado1o'>
                                            7o
                                        </label>
                                    </div>
                                </div>
                                <div class='col-12 col-md-2'>
                                    <div class='form-check'>
                                        <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado8o' value='8o' <?= $grado_seleccion[14] ?> <?= $campo_deshabilitado ?>>
                                        <label class='form-check-label' for='grado2o'>
                                            8o
                                        </label>
                                    </div>
                                </div>
                                <div class='col-12 col-md-2'>
                                    <div class='form-check'>
                                        <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado9o' value='9o' <?= $grado_seleccion[15] ?> <?= $campo_deshabilitado ?>>
                                        <label class='form-check-label' for='grado3o'>
                                            9o
                                        </label>
                                    </div>
                                </div>
                                <div class='col-12 col-md-2'>
                                    <div class='form-check'>
                                        <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado1b' value='1B' <?= $grado_seleccion[16] ?> <?= $campo_deshabilitado ?>>
                                        <label class='form-check-label' for='grado4o'>
                                            1B
                                        </label>
                                    </div>
                                </div>
                                <div class='col-12 col-md-2'>
                                    <div class='form-check'>
                                        <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado2b' value='2B' <?= $grado_seleccion[17] ?> <?= $campo_deshabilitado ?>>
                                        <label class='form-check-label' for='grado5o'>
                                            2B
                                        </label>
                                    </div>
                                </div>
                                <div class='col-12 col-md-2'>
                                    <div class='form-check'>
                                        <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado3b' value='3B' <?= $grado_seleccion[18] ?> <?= $campo_deshabilitado ?>>
                                        <label class='form-check-label' for='grado6o'>
                                            3B
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class='col-12 col-md-4'>
                            <div class='form-floating'>
                                <input type='text' name='seccion_visita' id='seccion_visita' class='form-control' placeholder='Sección'  value='<?= $seccion_visita ?>' style='text-transform:uppercase' <?= $campo_deshabilitado ?> />
                                <label for='seccion_visita'>
                                    Sección
                                </label>
                            </div>
                        </div>
                        <div class='col-12 col-md-4'>
                            <div class='form-floating'>
                                <input type='number' name='cantidad_estudiantes_visita' id='cantidad_estudiantes_visita' class='form-control' placeholder='Cantidad de estudiantes' min='0' value='<?= $cantidad_estudiantes_visita ?>' required <?= $campo_deshabilitado ?> />
                                <label for='cantidad_estudiantes_visita'>
                                    Cantidad de estudiantes
                                </label>
                            </div>
                        </div>
                        <div class='col-12 col-md-4'>
                            <div class='form-floating'>
                                <input type='date' name='fecha_visita' id='fecha_visita' class='form-control' placeholder='Fecha'  value='<?= $fecha_visita ?>' required <?= $campo_deshabilitado ?> />
                                <label for='fecha_visita'>
                                    Fecha
                                </label>
                            </div>
                        </div>
                        <div class='col-12'>
                            <label for='observacion_visita' class='form-label'>
                                Observación de la visita
                            </label>
                            <textarea class='form-control' name='observacion_visita' id='observacion_visita' rows='4' <?= $campo_deshabilitado ?>><?= $observacion_visita ?></textarea>
                        </div>

                        <!-- inicia bloque de preguntas -->
                        <div class='col-12'>
                            <div class='accordion accordion-flush' id='preguntas'>

                                <!-- inicia seccion 01 -->
                                <div class='accordion-item'>
                                    <h2 class='accordion-header'>
                                        <button class='accordion-button collapsed' type='button' data-bs-toggle='collapse' data-bs-target='#flush-seccion01' aria-expanded='false' aria-controls='seccion01'>
                                            01 - Ambiente de aula
                                        </button>
                                    </h2>
                                    <div id='flush-seccion01' class='acordion-collapse collapse' data-bs-parent='preguntas'>
                                        <div class='accordion-body'>
                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label class='form-label'>
                                                        1 - Genera un estado de orde y atención mediante el saludo, expicando la secuencia de la rutina o expreriencia y desarrolla los momentos de la rutina con fluidez
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0101' id='pregunta0101si' value='si' <?= ( $pregunta0101 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0101si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0101' id='pregunta0101no' value='no' <?= ( $pregunta0101 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0101no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0101_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0101_comentario' id='pregunta0101_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0101_comentario ?></textarea>
                                                </div>
                                            </div>

                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label class='form-label'>
                                                        2 - Desarrolla de manera ordenada, clara y precisa las instrucciones para participar en las experiencias de desarrollo y aprendizaje
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0102' id='pregunta0102si' value='si' <?= ( $pregunta0102 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0102si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0102' id='pregunta0102no' value='no' <?= ( $pregunta0102 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0102no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0102_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0102_comentario' id='pregunta0102_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0102_comentario ?></textarea>
                                                </div>
                                            </div>

                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label class='form-label'>
                                                        3 - Propicia espacios para que los estudiantes expresen sus dudas o comentarios
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0103' id='pregunta0103si' value='si' <?= ( $pregunta0103 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0103si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0103' id='pregunta0103no' value='no' <?= ( $pregunta0103 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0103no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0103_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0103_comentario' id='pregunta0103_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0103_comentario ?></textarea>
                                                </div>
                                            </div>

                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label class='form-label'>
                                                        4 - Responde a las dudas y brinda oportunidades de mejora con comentarios constructivos que retroalimentan a los estudiantes para el fortalecimiento de las habilidades de sus estudiantes
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0104' id='pregunta0104si' value='si' <?= ( $pregunta0104 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0104si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0104' id='pregunta0104no' value='no' <?= ( $pregunta0104 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0104no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0104_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0104_comentario' id='pregunta0104_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0104_comentario ?></textarea>
                                                </div>
                                            </div>

                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label  class='form-label'>
                                                        5 - Promueve el respeto mutuo de os estudiantes, fortaleciendo la comunicación y mediando demanera efectiva en las diferentes participaciones
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0105' id='pregunta0105si' value='si' <?= ( $pregunta0105 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0105si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0105' id='pregunta0105no' value='no' <?= ( $pregunta0105 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0105no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0105_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0105_comentario' id='pregunta0105_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0105_comentario ?></textarea>
                                                </div>
                                            </div>

                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label class='form-label'>
                                                        6 - Genera espacios para que los estudiantes expresen sus dudas o comentarios
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0106' id='pregunta0106si' value='si' <?= ( $pregunta0106 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0106si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0106' id='pregunta0106no' value='no' <?= ( $pregunta0106 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0106no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0106_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0106_comentario' id='pregunta0106_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0106_comentario ?></textarea>
                                                </div>
                                            </div>

                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label class='form-label'>
                                                        7 - Responde con acciones adecuadas para orientar a los estudiantes en las diferentes didficultades que se presentan
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0107' id='pregunta0107si' value='si' <?= ( $pregunta0107 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0107si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0107' id='pregunta0107no' value='no' <?= ( $pregunta0107 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0107no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0107_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0107_comentario' id='pregunta0107_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0107_comentario ?></textarea>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <!-- termina seccion 01 -->

                                <!-- inicia seccion 02 -->
                                <div class='accordion-item'>
                                    <h2 class='accordion-header'>
                                        <button class='accordion-button collapsed' type='button' data-bs-toggle='collapse' data-bs-target='#flush-seccion02' aria-expanded='false' aria-controls='seccion01'>
                                            02 - Organización de aula
                                        </button>
                                    </h2>
                                    <div id='flush-seccion02' class='acordion-collapse collapse' data-bs-parent='preguntas'>
                                        <div class='accordion-body'>
                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label class='form-label'>
                                                        1 - Declara as habilidades que desarrollan en la clase
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0201' id='pregunta0201si' value='si' <?= ( $pregunta0201 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0201si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0201' id='pregunta0201no' value='no' <?= ( $pregunta0201 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0201no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0201_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0201_comentario' id='pregunta0201_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0201_comentario ?></textarea>
                                                </div>
                                            </div>

                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label class='form-label'>
                                                        2 - Implementa experiencias de desarrollo y aprendizaje en las zonas de desarrollo y aprendizaje respecto a los momentos que la componen
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0202' id='pregunta0202si' value='si' <?= ( $pregunta0202 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0202si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0202' id='pregunta0202no' value='no' <?= ( $pregunta0202 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0202no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0202_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0202_comentario' id='pregunta0202_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0202_comentario ?></textarea>
                                                </div>
                                            </div>

                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label class='form-label'>
                                                        3 - Dispone las zonas de desarrollo y aprendizaje de manera estructurada para motivar la participación de los estudiantes de manera individual y grupal en un lugar limpio y agradable
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0203' id='pregunta0203si' value='si' <?= ( $pregunta0203 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0203si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0203' id='pregunta0203no' value='no' <?= ( $pregunta0203 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0203no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0203_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0203_comentario' id='pregunta0203_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0203_comentario ?></textarea>
                                                </div>
                                            </div>

                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label class='form-label'>
                                                        4 - Plantea recursos en las diferentes zonas de desarrollo y aprendizaje para fortalecer las habilidades declaradas al principio de la clase de manera adecuada
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0204' id='pregunta0204si' value='si' <?= ( $pregunta0204 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0204si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0204' id='pregunta0204no' value='no' <?= ( $pregunta0204 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0204no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0204_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0204_comentario' id='pregunta0204_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0204_comentario ?></textarea>
                                                </div>
                                            </div>

                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label  class='form-label'>
                                                        5 - Las zonas de desarrollo y aprendizaje son propicias para que todos los estudiantes, sin importar sus características, puedan hacer uso de estos espacios de forma efectiva
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0205' id='pregunta0205si' value='si' <?= ( $pregunta0205 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0205si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0205' id='pregunta0205no' value='no' <?= ( $pregunta0205 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0205no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0205_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0205_comentario' id='pregunta0205_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0205_comentario ?></textarea>
                                                </div>
                                            </div>

                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label class='form-label'>
                                                        6 - Las zonas de desarrollo y aprendizaje están muy bien delimitadas unas de otras y presentan propósitos propios de cada una
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0206' id='pregunta0206si' value='si' <?= ( $pregunta0206 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0206si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0206' id='pregunta0206no' value='no' <?= ( $pregunta0206 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0206no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0206_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0206_comentario' id='pregunta0206_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0206_comentario ?></textarea>
                                                </div>
                                            </div>

                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label class='form-label'>
                                                        7 - LAs zonas de desarrollo y aprendizaje están organizadas para promover el desarrollo de actividades de manera autónoma
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0207' id='pregunta0207si' value='si' <?= ( $pregunta0207 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0207si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0207' id='pregunta0207no' value='no' <?= ( $pregunta0207 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0207no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0207_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0207_comentario' id='pregunta0207_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0207_comentario ?></textarea>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <!-- termina seccion 02 -->

                                <!-- inicia seccion 03 -->
                                <div class='accordion-item'>
                                    <h2 class='accordion-header'>
                                        <button class='accordion-button collapsed' type='button' data-bs-toggle='collapse' data-bs-target='#flush-seccion03' aria-expanded='false' aria-controls='seccion01'>
                                            03 - Mediación pedagógica
                                        </button>
                                    </h2>
                                    <div id='flush-seccion03' class='acordion-collapse collapse' data-bs-parent='preguntas'>
                                        <div class='accordion-body'>
                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label class='form-label'>
                                                        1 - Realiza preguntas generadoras para identificar saberes previos en línea con las experiencias de desarrollo y aprendizaje que implementará
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0301' id='pregunta0301si' value='si' <?= ( $pregunta0301 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0301si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0301' id='pregunta0301no' value='no' <?= ( $pregunta0301 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0301no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0301_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0301_comentario' id='pregunta0301_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0301_comentario ?></textarea>
                                                </div>
                                            </div>

                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label class='form-label'>
                                                        2 - Desarrolla un seguimiento adecuado generando orientaciones claras y específicas para cada momento de las experiencias de desarrollo y aprendizaje
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0302' id='pregunta0302si' value='si' <?= ( $pregunta0302 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0302si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0302' id='pregunta0302no' value='no' <?= ( $pregunta0302 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0302no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0302_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0302_comentario' id='pregunta0302_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0302_comentario ?></textarea>
                                                </div>
                                            </div>

                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label class='form-label'>
                                                        3 - Promueve la comunicación y el trabajo colaborativo de sus estudiantes
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0303' id='pregunta0303si' value='si' <?= ( $pregunta0303 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0303si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0303' id='pregunta0303no' value='no' <?= ( $pregunta0303 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0303no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0303_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0303_comentario' id='pregunta0303_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0303_comentario ?></textarea>
                                                </div>
                                            </div>

                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label class='form-label'>
                                                        4 - Plantea comentarios y preguntas que orientan la participación de los estudiantes en las diferentes actividades según las habilidades que se esperan generar o fortalecer
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0304' id='pregunta0304si' value='si' <?= ( $pregunta0304 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0304si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0304' id='pregunta0304no' value='no' <?= ( $pregunta0304 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0304no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0304_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0304_comentario' id='pregunta0304_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0304_comentario ?></textarea>
                                                </div>
                                            </div>

                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label  class='form-label'>
                                                        5 - Retroalimenta en forma oral a los estudiantes, para lograr el aprendizaje
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0305' id='pregunta0305si' value='si' <?= ( $pregunta0305 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0305si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0305' id='pregunta0305no' value='no' <?= ( $pregunta0305 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0305no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0305_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0305_comentario' id='pregunta0305_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0305_comentario ?></textarea>
                                                </div>
                                            </div>

                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label class='form-label'>
                                                        6 - Retroalimenta a los estudiantes para hacer conexiones entre cada una de las actividades que componen la experiencia de desarrollo y aprendizaje con sistuaciones de vida reales
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0306' id='pregunta0306si' value='si' <?= ( $pregunta0306 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0306si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0306' id='pregunta0306no' value='no' <?= ( $pregunta0306 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0306no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0306_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0306_comentario' id='pregunta0306_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0306_comentario ?></textarea>
                                                </div>
                                            </div>

                                            <div class='row border'>
                                                <div class='col-4'>
                                                    <label class='form-label'>
                                                        7 - Promueve los diferentes tipos de evaluación para generar metareflexiones que ayuden a alcanzar concluisones orientadas a consolidar los aprendizajes
                                                    </label>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0307' id='pregunta0307si' value='si' <?= ( $pregunta0307 == 'si' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0307si'>
                                                            Si
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-2'>
                                                    <div class='form-check'>
                                                        <input class='form-check-input' type='radio' name='pregunta0307' id='pregunta0307no' value='no' <?= ( $pregunta0307 == 'no' ) ? 'checked' : '' ?> requierd <?= $campo_deshabilitado ?> >
                                                        <label class='form-check-label' for='pregunta0307no'>
                                                            No
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class='col-4'>
                                                    <label for='pregunta0307_comentario'>
                                                        Comentario
                                                    </label>
                                                    <textarea class='form-control' name='pregunta0307_comentario' id='pregunta0307_comentario' rows='4' requierd <?= $campo_deshabilitado ?> ><?= $pregunta0307_comentario ?></textarea>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <!-- termina seccion 03 -->

                            </div>
                        </div>
                        <!-- termina bloque de preguntas -->

                    </div>
                </div>
                <div class='card-footer'>
                    <div class='row g-3'>
                        <div class='col-6'>
                            <a class='btn btn-warning w-100' href='./?contenido=visitas'>
                                Cancelar
                            </a>
                        </div>
                        <div class='col-6'>
                            <button class='btn btn-<?= $color_del_boton ?> w-100 text-capitalize' type='submit'>
                                <?= $accion_del_formulario ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<hr>
<div class='row bg-dark text-white'>
    <div class='col-2 border'>
        <h4>
            No
        </h4>
    </div>
    <div class='col-6 border'>
        <h4>
            Visita
        </h4>
    </div>
    <div class='col-4 border'>
        <h4>
            Acciones
        </h4>
    </div>
</div>

<?php
    // si hay visitas de la persona en labase de datos la variable visitas va tener varios registros
    if ( is_array( $visitas ) && count( $visitas ) > 0 ) {
        // se buscan todos los registros y se muestran
        foreach ( $visitas as $visita ) {
?>
            <div class='row'>
                <div class='col-2 border'>
                    <?php
                        echo $visita[ 'visita_numero' ] ;
                    ?>
                </div>
                <div class='col-6 border'>
                    <div class='row'>
                        <div class='col-12 col-md-2 text-truncate'>
                            <?php
                                echo date( "d-m-Y" , strtotime( $visita[ 'fecha_visita' ] ) ) ;
                            ?>
                        </div>
                        <div class='col-12 col-md-8 text-truncate'>
                            <?php
                                echo "$visita[codigo_de_infraestructura_visita]-$visita[nombre_institucion_visita]" ;
                            ?>
                        </div>
                        <div class='col-12 col-md-2 text-truncate'>
                            <?php
                                echo $visita[ 'turno_visita' ] ;
                            ?>
                        </div>
                    </div>
                </div>
                <div class='col-4 border'>
                    <a class='btn btn-primary' href='./?contenido=visitas&accion=modificar&id_visita=<?php echo $visita[ 'id_visita' ] ?>'>
                        &#9998;
                        <span class='d-none d-md-inline'>
                            Editar
                        </span>
                    </a>
                    <a class='btn btn-danger' href='./?contenido=visitas&accion=eliminar&id_visita=<?php echo $visita[ 'id_visita' ] ?>'>
                        &#128465;
                        <span class='d-none d-md-inline'>
                            Borrar
                        </span>
                    </a>
                </div>
            </div>
<?php
        }
    } else {
        // si esta vacío no va mostrar nada
?>
        <div class='row'>
            <div class='col border text-center p-4'>
                <div class='alert alert-warning' role='alert'>
                    <h5>
                        No hay registros de visitas (aún &#128521; )
                    </h5>
                </div>
            </div>
        </div>
<?php
    }
?>
<nav aria-label='...'>
    <ul class='pagination'>
        <li class='page-item active'>
            <a class='page-link' href='./?contenido=visitas&pagina_de_lista=<?= $pagina_anterior ?>'>
                &laquo; Anterior
            </a>
        </li>
        <li class='page-item disabled' aria-current='page'>
            <span class='page-link'>
                <?= $pagina_de_lista + 1 ?>
            </span>
        </li>
        <li class='page-item active'>
            <a class='page-link' href='./?contenido=visitas&pagina_de_lista=<?= $pagina_siguiente ?>'>
                Siguiente &raquo;
            </a>
        </li>
    </ul>
</nav>