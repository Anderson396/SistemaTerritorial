<?php

    $accion     = $_REQUEST[ 'accion'     ] ?? "" ;
?>
    <h1>
        Registro de visitas
    </h1>
<?php

    // Todos los campos
    $id_visita                   = $_REQUEST[ 'id_visita'                   ] ?? "" ;
    $id_persona                  = $_SESSION[ 'idPersona'                   ] ?? "" ;
    $institucion                 = $_REQUEST[ 'institucion'                 ] ?? "" ;
    $turno_visita                = $_REQUEST[ 'turno_visita'                ] ?? "" ;
    $seccion_visita              = $_REQUEST[ 'seccion_visita'              ] ?? "" ;
    // Asegurar que cantidad_estudiantes_visita nunca sea null
    $cantidad_estudiantes_visita = isset($_REQUEST['cantidad_estudiantes_visita']) && $_REQUEST['cantidad_estudiantes_visita'] !== '' ? (int)$_REQUEST['cantidad_estudiantes_visita'] : 0;
// Inicializar todas las preguntas y comentarios para evitar valores nulos en la BD
for ($i = 1; $i <= 3; $i++) {
    for ($j = 1; $j <= 7; $j++) {
        $var = "pregunta0{$i}0{$j}";
        $var_com = $var . "_comentario";
        // Usar POST si existe, luego REQUEST, si no, asignar 'no' o cadena vacía
        if (isset($_POST[$var])) {
            $$var = $_POST[$var];
        } elseif (isset($_REQUEST[$var])) {
            $$var = $_REQUEST[$var];
        } else {
            $$var = 'no';
        }
        if (isset($_POST[$var_com])) {
            $$var_com = $_POST[$var_com];
        } elseif (isset($_REQUEST[$var_com])) {
            $$var_com = $_REQUEST[$var_com];
        } else {
            $$var_com = '';
        }
    }
}
    $observacion_visita          = $_REQUEST[ 'observacion_visita'          ] ?? "" ;
    $fecha_visita                = $_REQUEST[ 'fecha_visita'                ] ?? "" ;

    if ( isset(  $_REQUEST[ 'grado_visita' ] ) ) {
        $grado_visita            = implode( "," , $_REQUEST[ 'grado_visita' ] ) ;
    }

    $pagina_de_lista  = $_REQUEST[ 'pagina_de_lista' ] ?? 0 ;
    $desfase          = 20 ;
    $pagina_anterior  = $pagina_de_lista - 1 ;
    $pagina_siguiente = $pagina_de_lista + 1 ;

    // Variables auxiliares para el modelo
    $parametros = [] ;

    // Conectar a la base
    $conexion  = conectar() ;

    // Acciones comunes después de un formulario
    switch ( $accion ) {
        case "agregar":
            $codigo = substr( $institucion , 0 , 5 ) ;
            // Construir dinámicamente los campos y valores de preguntas
            $campos_preguntas = [];
            $valores_preguntas = [];
            for ($i = 1; $i <= 3; $i++) {
                for ($j = 1; $j <= 7; $j++) {
                    $var = "pregunta0{$i}0{$j}";
                    $var_com = $var . "_comentario";
                    $campos_preguntas[] = $var;
                    $campos_preguntas[] = $var_com;
                    $valores_preguntas[] = $$var;
                    $valores_preguntas[] = $$var_com;
                }
            }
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
                    " . implode(",\n                    ", $campos_preguntas) . "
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
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    ?,
                    " . rtrim(str_repeat("?, ", count($campos_preguntas)), ", ") . "
                )
            ";
            $parametros = [
                $id_persona,
                $codigo,
                $turno_visita,
                $grado_visita,
                $seccion_visita,
                $cantidad_estudiantes_visita,
                $observacion_visita,
                $fecha_visita
            ];
            $parametros = array_merge($parametros, $valores_preguntas);
            $resultado  = ejecutar( $conexion , $sql , $parametros ) ;
            $accion = "" ;
            if ( ! $resultado ) {
                $accion = "crear" ;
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
                    fecha_visita                = ?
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
                $id_visita
            ] ;
            $resultado  = ejecutar( $conexion , $sql , $parametros ) ;
            $accion = "" ;
            if ( ! $resultado ) {
                $accion = "modificar" ;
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
            }
            break;
    }

    switch ( $accion ) {
        case "crear":
            if ( !$fecha_visita ) {
                $fecha_visita = date( "Y-m-d" ) ;
            }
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

            $turno_visita_seleccion = [
                "matutino"   => "",
                "vespertino" => "",
                "nocturno"   => ""
            ];

            if ( $turno_visita ) {
                $turno_visita_seleccion[ $turno_visita ] = "selected" ;
            }

            $lista_de_grados    = explode( ',' , "I0,I1,I2,I3,S4,S5,S6,1o,2o,3o,4o,5o,6o,7o,8o,9o,1B,2B,3B" ) ;
            $grado_seleccion    = array_fill( 0, count( $lista_de_grados ) , "" ) ;
            @ $grados_encontrados = explode( "," , $grado_visita );

            foreach( $grados_encontrados as $grado ) {
                if ( array_search( $grado , $lista_de_grados ) !== false ) {
                    $grado_seleccion[ array_search( $grado , $lista_de_grados ) ] = "checked";
                }
            }
            
?>
            <form action='./' method='post'>
                <input type='hidden' name='contenido'  value='visitas'            />
                <input type='hidden' name='accion'     value='agregar'            />
                <input type='hidden' name='id_persona' value='<?= $id_persona ?>' />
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
                                            <input type='text' name='institucion' id='institucion' class='form-control' placeholder='Código de infraestructura'  value='<?= $institucion_seleccionada ?>' list= 'instituciones' required />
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
                                        <select name='turno_visita' id='turno_visita' class='form-select' size='3' required>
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
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoI0' value='I0'  <?= $grado_seleccion[0] ?>>
                                                            <label class='form-check-label' for='gradoI0'>
                                                                I0
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class='col-12 col-md-3'>
                                                        <div class='form-check'>
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoI1' value='I1' <?= $grado_seleccion[1] ?>>
                                                            <label class='form-check-label' for='gradoI1' >
                                                                I1
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class='col-12 col-md-3'>
                                                        <div class='form-check'>
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoI2' value='I2' <?= $grado_seleccion[2] ?>>
                                                            <label class='form-check-label' for='gradoI2'>
                                                                I2
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class='col-12 col-md-3'>
                                                        <div class='form-check'>
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoI3' value='I3' <?= $grado_seleccion[3] ?> >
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
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoS4' value='S4' <?= $grado_seleccion[4] ?>>
                                                            <label class='form-check-label' for='gradoS4'>
                                                                S4
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class='col-12 col-md-4'>
                                                        <div class='form-check'>
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoS5' value='S5' <?= $grado_seleccion[5] ?>>
                                                            <label class='form-check-label' for='gradoS5'>
                                                                S5
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class='col-12 col-md-4'>
                                                        <div class='form-check'>
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoS6' value='S6' <?= $grado_seleccion[6] ?>>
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
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado1o' value='1o' <?= $grado_seleccion[7] ?>>
                                                    <label class='form-check-label' for='grado1o'>
                                                        1o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado2o' value='2o' <?= $grado_seleccion[8] ?>>
                                                    <label class='form-check-label' for='grado2o' >
                                                        2o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado3o' value='3o' <?= $grado_seleccion[9] ?>>
                                                    <label class='form-check-label' for='grado3o'>
                                                        3o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado4o' value='4o' <?= $grado_seleccion[10] ?>>
                                                    <label class='form-check-label' for='grado4o'>
                                                        4o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado5o' value='5o' <?= $grado_seleccion[11] ?>>
                                                    <label class='form-check-label' for='grado5o'>
                                                        5o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado6o' value='6o' <?= $grado_seleccion[12] ?>>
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
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado7o' value='7o' <?= $grado_seleccion[13] ?>>
                                                    <label class='form-check-label' for='grado1o'>
                                                        7o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado8o' value='8o' <?= $grado_seleccion[14] ?>>
                                                    <label class='form-check-label' for='grado2o'>
                                                        8o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado9o' value='9o' <?= $grado_seleccion[15] ?>>
                                                    <label class='form-check-label' for='grado3o'>
                                                        9o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado1b' value='1B' <?= $grado_seleccion[16] ?>>
                                                    <label class='form-check-label' for='grado4o'>
                                                        1B
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado2b' value='2B' <?= $grado_seleccion[17] ?>>
                                                    <label class='form-check-label' for='grado5o'>
                                                        2B
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado3b' value='3B' <?= $grado_seleccion[18] ?>>
                                                    <label class='form-check-label' for='grado6o'>
                                                        3B
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class='col-12 col-md-4'>
                                        <div class='form-floating'>
                                            <input type='text' name='seccion_visita' id='seccion_visita' class='form-control' placeholder='Sección'  value='<?= $seccion_visita ?>' style='text-transform:uppercase' />
                                            <label for='seccion_visita'>
                                                Sección
                                            </label>
                                        </div>
                                    </div>
                                    <div class='col-12 col-md-4'>
                                        <div class='form-floating'>
                                            <input type='number' name='cantidad_estudiantes_visita' id='cantidad_estudiantes_visita' class='form-control' placeholder='Cantidad de estudiantes' min='0' value='<?= $cantidad_estudiantes_visita ?>' required />
                                            <label for='cantidad_estudiantes_visita'>
                                                Cantidad de estudiantes
                                            </label>
                                        </div>
                                    </div>
                                    <div class='col-12 col-md-4'>
                                        <div class='form-floating'>
                                            <input type='date' name='fecha_visita' id='fecha_visita' class='form-control' placeholder='Fecha'  value='<?= $fecha_visita ?>' required />
                                            <label for='fecha_visita'>
                                                Fecha
                                            </label>
                                        </div>
                                    </div>
                                    <div class='col-12'>
                                        <label for='observacion_visita' class='form-label'>
                                            Observación de la visita
                                        </label>
                                        <textarea class='form-control' name='observacion_visita' id='observacion_visita' rows='4'><?= $observacion_visita ?></textarea>

                                    </div>
                                </div>

                                <?php
                                    include "../includes/usuario/preguntas.php";
                                ?>
                            </div>
                            <div class='card-footer'>
                                <div class='row g-3'>
                                    <div class='col-6'>
                                        <a class='btn btn-warning w-100' href='./?contenido=visitas'>
                                            Cancelar
                                        </a>
                                    </div>
                                    <div class='col-6'>
                                        <button class='btn btn-success w-100' type='submit'>
                                            Agregar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
<?php
            break;
        case "modificar":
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

            $turno_visita_seleccion = [
                "matutino"   => "",
                "vespertino" => "",
                "nocturno"   => ""
            ];

            $turno_visita_seleccion[ $turno_visita ] = "selected" ;

            $lista_de_grados    = explode( ',' , "I0,I1,I2,I3,S4,S5,S6,1o,2o,3o,4o,5o,6o,7o,8o,9o,1B,2B,3B" ) ;
            $grado_seleccion    = array_fill( 0, count( $lista_de_grados ) , "" ) ;
            $grados_encontrados = explode( "," , $grado_visita ) ;

            foreach( $grados_encontrados as $grado ) {
                $grado_seleccion[ array_search( $grado , $lista_de_grados ) ] = "checked";
            }
?>
            <form action='./' method='post'>
                <input type='hidden' name='contenido'  value='visitas'            />
                <input type='hidden' name='accion'     value='editar'             />
                <input type='hidden' name='id_visita'  value='<?= $id_visita ?>'  />
                <input type='hidden' name='id_persona' value='<?= $id_persona ?>' />
                <div class='row justify-content-center'>
                    <div class='col-12 col-md-6'>
                        <div class='card'>
                            <div class='card-header'>
                                <h1>
                                    Modificar Visita
                                </h1>
                            </div>
                            <div class='card-body'>
                                <div class='row g-3'>
                                    <div class='col-12'>
                                        <datalist id='instituciones'>
                                        <?php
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
                                            <input type='text' name='institucion' id='institucion' class='form-control' placeholder='Código de infraestructura'  value='<?= $institucion_seleccionada ?>' list= 'instituciones' required />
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
                                        <select name='turno_visita' id='turno_visita' class='form-select' size='3' required>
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
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoI0' value='I0'  <?= $grado_seleccion[0] ?>>
                                                            <label class='form-check-label' for='gradoI0'>
                                                                I0
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class='col-12 col-md-3'>
                                                        <div class='form-check'>
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoI1' value='I1' <?= $grado_seleccion[1] ?>>
                                                            <label class='form-check-label' for='gradoI1' >
                                                                I1
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class='col-12 col-md-3'>
                                                        <div class='form-check'>
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoI2' value='I2' <?= $grado_seleccion[2] ?>>
                                                            <label class='form-check-label' for='gradoI2'>
                                                                I2
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class='col-12 col-md-3'>
                                                        <div class='form-check'>
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoI3' value='I3' <?= $grado_seleccion[3] ?> >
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
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoS4' value='S4' <?= $grado_seleccion[4] ?>>
                                                            <label class='form-check-label' for='gradoS4'>
                                                                S4
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class='col-12 col-md-4'>
                                                        <div class='form-check'>
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoS5' value='S5' <?= $grado_seleccion[5] ?>>
                                                            <label class='form-check-label' for='gradoS5'>
                                                                S5
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class='col-12 col-md-4'>
                                                        <div class='form-check'>
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoS6' value='S6' <?= $grado_seleccion[6] ?>>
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
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado1o' value='1o' <?= $grado_seleccion[7] ?>>
                                                    <label class='form-check-label' for='grado1o'>
                                                        1o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado2o' value='2o' <?= $grado_seleccion[8] ?>>
                                                    <label class='form-check-label' for='grado2o' >
                                                        2o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado3o' value='3o' <?= $grado_seleccion[9] ?>>
                                                    <label class='form-check-label' for='grado3o'>
                                                        3o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado4o' value='4o' <?= $grado_seleccion[10] ?>>
                                                    <label class='form-check-label' for='grado4o'>
                                                        4o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado5o' value='5o' <?= $grado_seleccion[11] ?>>
                                                    <label class='form-check-label' for='grado5o'>
                                                        5o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado6o' value='6o' <?= $grado_seleccion[12] ?>>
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
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado7o' value='7o' <?= $grado_seleccion[13] ?>>
                                                    <label class='form-check-label' for='grado1o'>
                                                        7o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado8o' value='8o' <?= $grado_seleccion[14] ?>>
                                                    <label class='form-check-label' for='grado2o'>
                                                        8o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado9o' value='9o' <?= $grado_seleccion[15] ?>>
                                                    <label class='form-check-label' for='grado3o'>
                                                        9o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado1b' value='1B' <?= $grado_seleccion[16] ?>>
                                                    <label class='form-check-label' for='grado4o'>
                                                        1B
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado2b' value='2B' <?= $grado_seleccion[17] ?>>
                                                    <label class='form-check-label' for='grado5o'>
                                                        2B
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado3b' value='3B' <?= $grado_seleccion[18] ?>>
                                                    <label class='form-check-label' for='grado6o'>
                                                        3B
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class='col-12 col-md-4'>
                                        <div class='form-floating'>
                                            <input type='text' name='seccion_visita' id='seccion_visita' class='form-control' placeholder='Sección'  value='<?= $seccion_visita ?>' style='text-transform:uppercase' />
                                            <label for='seccion_visita'>
                                                Sección
                                            </label>
                                        </div>
                                    </div>
                                    <div class='col-12 col-md-4'>
                                        <div class='form-floating'>
                                            <input type='number' name='cantidad_estudiantes_visita' id='cantidad_estudiantes_visita' class='form-control' placeholder='Cantidad de estudiantes' min='0' value='<?= $cantidad_estudiantes_visita ?>' required />
                                            <label for='cantidad_estudiantes_visita'>
                                                Cantidad de estudiantes
                                            </label>
                                        </div>
                                    </div>
                                    <div class='col-12 col-md-4'>
                                        <div class='form-floating'>
                                            <input type='date' name='fecha_visita' id='fecha_visita' class='form-control' placeholder='Fecha'  value='<?= $fecha_visita ?>' required />
                                            <label for='fecha_visita'>
                                                Fecha
                                            </label>
                                        </div>
                                    </div>
                                    <div class='col-12'>
                                        <label for='observacion_visita' class='form-label'>
                                            Observación de la visita
                                        </label>
                                        <textarea class='form-control' name='observacion_visita' id='observacion_visita' rows='4'><?= $observacion_visita ?></textarea>

                                    </div>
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
                                        <button class='btn btn-primary w-100' type='submit'>
                                            Editar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
<?php
            break;
        case "eliminar":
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

            $id_persona                       = $resultado[0]['id_persona_visita'                ] ;
            $id_institucion                   = $resultado[0]['id_institucion_visita'            ] ;
            $codigo_de_infraestructura_visita = $resultado[0]['codigo_de_infraestructura_visita' ] ;
            $nombre_institucion_visita        = $resultado[0]['nombre_institucion_visita'        ] ;
            $turno_visita                     = $resultado[0]['turno_visita'                     ] ;
            $grado_visita                     = $resultado[0]['grado_visita'                     ] ;
            $seccion_visita                   = $resultado[0]['seccion_visita'                   ] ;
            $cantidad_estudiantes_visita      = $resultado[0]['cantidad_estudiantes_visita'      ] ;
            $observacion_visita               = $resultado[0]['observacion_visita'               ] ;
            $fecha_visita                     = $resultado[0]['fecha_visita'                     ] ;

            $institucion_seleccionada = "$codigo_de_infraestructura_visita-$nombre_institucion_visita";

            $turno_visita_seleccion = [
                "matutino"   => "",
                "vespertino" => "",
                "nocturno"   => ""
            ];

            $turno_visita_seleccion[ $turno_visita ] = "selected" ;

            $lista_de_grados    = explode( ',' , "I0,I1,I2,I3,S4,S5,S6,1o,2o,3o,4o,5o,6o,7o,8o,9o,1B,2B,3B" ) ;
            $grado_seleccion    = array_fill( 0, count( $lista_de_grados ) , "disabled" ) ;
            $grados_encontrados = explode( "," , $grado_visita ) ;

            foreach( $grados_encontrados as $grado ) {
                $grado_seleccion[ array_search( $grado , $lista_de_grados ) ] = "checked disabled";
            }
?>
            <form action='./' method='post'>
                <input type='hidden' name='contenido'  value='visitas'            />
                <input type='hidden' name='accion'     value='borrar'             />
                <input type='hidden' name='id_visita'  value='<?= $id_visita ?>'  />
                <input type='hidden' name='id_persona' value='<?= $id_persona ?>' />
                <div class='row justify-content-center'>
                    <div class='col-12 col-md-6'>
                        <div class='card'>
                            <div class='card-header'>
                                <h1>
                                    Eliminar Visita
                                </h1>
                            </div>
                            <div class='card-body'>
                                <div class='row g-3'>
                                    <div class='col-12'>
                                        <div class='form-floating'>
                                            <input type='text' name='institucion' id='institucion' class='form-control' placeholder='Código de infraestructura'  value='<?= $institucion_seleccionada ?>' disabled />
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
                                        <select name='turno_visita' id='turno_visita' class='form-select' size='3' disabled>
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
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoI0' value='I0'  <?= $grado_seleccion[0] ?>>
                                                            <label class='form-check-label' for='gradoI0'>
                                                                I0
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class='col-12 col-md-3'>
                                                        <div class='form-check'>
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoI1' value='I1' <?= $grado_seleccion[1] ?>>
                                                            <label class='form-check-label' for='gradoI1' >
                                                                I1
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class='col-12 col-md-3'>
                                                        <div class='form-check'>
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoI2' value='I2' <?= $grado_seleccion[2] ?>>
                                                            <label class='form-check-label' for='gradoI2'>
                                                                I2
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class='col-12 col-md-3'>
                                                        <div class='form-check'>
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoI3' value='I3' <?= $grado_seleccion[3] ?> >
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
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoS4' value='S4' <?= $grado_seleccion[4] ?>>
                                                            <label class='form-check-label' for='gradoS4'>
                                                                S4
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class='col-12 col-md-4'>
                                                        <div class='form-check'>
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoS5' value='S5' <?= $grado_seleccion[5] ?>>
                                                            <label class='form-check-label' for='gradoS5'>
                                                                S5
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class='col-12 col-md-4'>
                                                        <div class='form-check'>
                                                            <input class='form-check-input' type='checkbox' name='grado_visita[]' id='gradoS6' value='S6' <?= $grado_seleccion[6] ?>>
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
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado1o' value='1o' <?= $grado_seleccion[7] ?>>
                                                    <label class='form-check-label' for='grado1o'>
                                                        1o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado2o' value='2o' <?= $grado_seleccion[8] ?>>
                                                    <label class='form-check-label' for='grado2o' >
                                                        2o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado3o' value='3o' <?= $grado_seleccion[9] ?>>
                                                    <label class='form-check-label' for='grado3o'>
                                                        3o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado4o' value='4o' <?= $grado_seleccion[10] ?>>
                                                    <label class='form-check-label' for='grado4o'>
                                                        4o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado5o' value='5o' <?= $grado_seleccion[11] ?>>
                                                    <label class='form-check-label' for='grado5o'>
                                                        5o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado6o' value='6o' <?= $grado_seleccion[12] ?>>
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
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado7o' value='7o' <?= $grado_seleccion[13] ?>>
                                                    <label class='form-check-label' for='grado1o'>
                                                        7o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado8o' value='8o' <?= $grado_seleccion[14] ?>>
                                                    <label class='form-check-label' for='grado2o'>
                                                        8o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado9o' value='9o' <?= $grado_seleccion[15] ?>>
                                                    <label class='form-check-label' for='grado3o'>
                                                        9o
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado1b' value='1B' <?= $grado_seleccion[16] ?>>
                                                    <label class='form-check-label' for='grado4o'>
                                                        1B
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado2b' value='2B' <?= $grado_seleccion[17] ?>>
                                                    <label class='form-check-label' for='grado5o'>
                                                        2B
                                                    </label>
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-2'>
                                                <div class='form-check'>
                                                    <input class='form-check-input' type='checkbox' name='grado_visita[]' id='grado3b' value='3B' <?= $grado_seleccion[18] ?>>
                                                    <label class='form-check-label' for='grado6o'>
                                                        3B
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class='col-12 col-md-4'>
                                        <div class='form-floating'>
                                            <input type='text' name='seccion_visita' id='seccion_visita' class='form-control' placeholder='Sección' value='<?= $seccion_visita ?>' style='text-transform:uppercase' disabled />
                                            <label for='seccion_visita'>
                                                Sección
                                            </label>
                                        </div>
                                    </div>
                                    <div class='col-12 col-md-4'>
                                        <div class='form-floating'>
                                            <input type='number' name='cantidad_estudiantes_visita' id='cantidad_estudiantes_visita' class='form-control' placeholder='Cantidad de estudiantes' min='0' value='<?= $cantidad_estudiantes_visita ?>' disabled />
                                            <label for='cantidad_estudiantes_visita'>
                                                Cantidad de estudiantes
                                            </label>
                                        </div>
                                    </div>
                                    <div class='col-12 col-md-4'>
                                        <div class='form-floating'>
                                            <input type='date' name='fecha_visita' id='fecha_visita' class='form-control' placeholder='Fecha'  value='<?= $fecha_visita ?>' disabled />
                                            <label for='fecha_visita'>
                                                Fecha
                                            </label>
                                        </div>
                                    </div>
                                    <div class='col-12'>
                                        <label for='observacion_visita' class='form-label'>
                                            Observación de la visita
                                        </label>
                                        <textarea class='form-control' name='observacion_visita' id='observacion_visita' rows='4' disabled><?= $observacion_visita ?></textarea>

                                    </div>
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
                                        <button class='btn btn-danger w-100' type='submit'>
                                            Borrar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
<?php
            break;
        default:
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
?>
            <div class='row'>
                <div class='col-12'>
                    <a class='btn btn-success' href='index.php?contenido=visitas&accion=crear'>
                        Agregar nueva visita
                    </a>
                </div>
            </div>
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
            if ( is_array( $visitas ) && count( $visitas ) > 0 ) {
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
<?php
            break;
    }

?>