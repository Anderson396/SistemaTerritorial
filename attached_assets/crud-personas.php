<?php
    // =================== INICIO CRUD PERSONAS ===================

    // ----------- SECCIÓN: LEER (Read) -----------
    ## Variables de paginación
    $pagina_de_lista      = isset($_REQUEST['pagina_de_lista']) ? intval($_REQUEST['pagina_de_lista']) : 0;
    $registros_por_pagina = 15;
    $offset               = $pagina_de_lista * $registros_por_pagina;
    
    ## Variables de formulario y base de datos
    $accion                      = $_REQUEST['accion'                     ] ?? 'crear';
    $id_persona                  = $_REQUEST['id_persona'                 ] ?? "";
    $id_rol                      = $_REQUEST['id_rol'                     ] ?? "";
    $codigo_persona              = $_REQUEST['codigo_persona'             ] ?? "";
    $correo_persona              = $_REQUEST['correo_persona'             ] ?? "";
    $clave_persona               = $_REQUEST['clave_persona'              ] ?? "";
    $nombre_persona              = $_REQUEST['nombre_persona'             ] ?? "";
    $apellido_persona            = $_REQUEST['apellido_persona'           ] ?? "";
    $documento_de_identificacion = $_REQUEST['documento_de_identificacion'] ?? "";
    $id_distrito_reside          = $_REQUEST['id_distrito_reside'         ] ?? "";
    $id_departamento_labora      = $_REQUEST['id_departamento_labora'     ] ?? "";

    $base       = conectar();
    $accesoBase = false;

    
    // ----------- SECCIÓN: CREAR, ACTUALIZAR Y ELIMINAR -----------
    switch ($accion) {
        case "agregar": // CREAR (Create)
            $sql = "
                insert into 
                persona (
                    id_rol                     , 
                    codigo_persona             , 
                    correo_persona             , 
                    clave_persona              , 
                    nombre_persona             , 
                    apellido_persona           , 
                    documento_de_identificacion, 
                    id_distrito_reside         , 
                    id_departamento_labora
                )
                values (
                    ?,
                    ?, 
                    ?, 
                    ?, 
                    ?, 
                    ?, 
                    ?, 
                    ?, 
                    ?
                )
            ";
            $parametros = [
                $id_rol                     ,
                $codigo_persona             ,
                $correo_persona             , 
                $clave_persona              ,
                $nombre_persona             , 
                $apellido_persona           , 
                $documento_de_identificacion, 
                $id_distrito_reside         , 
                $id_departamento_labora
            ];

            $accesoBase = true;
            break;
        case "editar": // ACTUALIZAR (Update)
            $sql = "
                update
                    persona
                set
                    codigo_persona              = ?,
                    correo_persona              = ?,
                    clave_persona               = ?,
                    nombre_persona              = ?, 
                    apellido_persona            = ?, 
                    documento_de_identificacion = ?, 
                    id_rol                      = ?, 
                    id_distrito_reside          = ?, 
                    id_departamento_labora      = ? 
                where 
                    id_persona = ?
            ";
            $parametros = [
                $codigo_persona             , 
                $correo_persona             , 
                $clave_persona              , 
                $nombre_persona             , 
                $apellido_persona           , 
                $documento_de_identificacion, 
                $id_rol                     , 
                $id_distrito_reside         , 
                $id_departamento_labora     , 
                $id_persona
            ];
            $accesoBase = true;
            break;
        case "borrar": // ELIMINAR (Delete)
            $sql = "delete from persona where id_persona = ?";
            $parametros = [ $id_persona ];
            $accesoBase = true;
        break;
    }


    // ----------- SECCIÓN: EJECUCIÓN DE ACCIONES (Create, Update, Delete) -----------
    if ($accesoBase) {
        $ejectuar = ejecutar($base, $sql, $parametros);
        if (!$ejectuar) {
            if ($accion == "agregar") $accion = "crear";
            if ($accion == "editar")  $accion = "modificar";
            if ($accion == "borrar")  $accion = "eliminar";
        } else {
            $id_persona = $id_rol = $codigo_persona = $correo_persona = $clave_persona = $nombre_persona = $apellido_persona = $documento_de_identificacion = $id_distrito_reside = $id_departamento_labora = "";
            $accion = "crear";
        }
    }


    // ----------- SECCIÓN: LEER INDIVIDUAL (Read) -----------
    if ((in_array($accion, ['modificar', 'editar', 'eliminar', 'borrar']) && $id_persona)) {
        $sql             = "select * from persona where id_persona = ?";
        $parametros      = [ $id_persona ];
        $personaConsulta = consultar($base, $sql, $parametros);
        if ($personaConsulta && count($personaConsulta) > 0) {
            $id_persona                  = $personaConsulta[0]['id_persona'                 ];
            $id_rol                      = $personaConsulta[0]['id_rol'                     ];
            $codigo_persona              = $personaConsulta[0]['codigo_persona'             ];
            $correo_persona              = $personaConsulta[0]['correo_persona'             ];
            $clave_persona               = $personaConsulta[0]['clave_persona'              ];
            $nombre_persona              = $personaConsulta[0]['nombre_persona'             ];
            $apellido_persona            = $personaConsulta[0]['apellido_persona'           ];
            $documento_de_identificacion = $personaConsulta[0]['documento_de_identificacion'];
            $id_distrito_reside          = $personaConsulta[0]['id_distrito_reside'         ];
            $id_departamento_labora      = $personaConsulta[0]['id_departamento_labora'     ];
        }
    }

    // Consulta para obtener la lista de personas (READ)
    $sql = "SELECT id_persona, nombre_persona FROM persona ORDER BY nombre_persona";
    $lista_persona = consultar($base, $sql);


    // ----------- SECCIÓN: LEER LISTADO (Read) -----------
    $sql = "
        select
            row_number() over(
                order by nombre_persona
            ) as persona_numero,
            id_persona,
            codigo_persona, 
            correo_persona,
            nombre_persona, 
            apellido_persona
        from 
            persona
        order by
            nombre_persona
        limit  $registros_por_pagina 
        offset $offset
    ";
    $personas = consultar($base, $sql);


    // ----------- SECCIÓN: PAGINACIÓN -----------
    $pagina_anterior = ($pagina_de_lista > 0) ? $pagina_de_lista - 1 : 0;
    $pagina_siguiente = (count($personas) < $registros_por_pagina) ? 0 : $pagina_de_lista + 1;

    // ----------- SECCIÓN: CONFIGURACIÓN DE FORMULARIO -----------
    $tituloFormulario = strtoupper($accion);
    if ($accion == "crear") {
        $botonFormulario  = "Agregar";
        $accionFormulario = "agregar";
        $colorFormulario  = "success";
        $editableFormulario = "";
    } elseif ($accion == "modificar") {
        $botonFormulario  = "Editar";
        $accionFormulario = "editar";
        $colorFormulario  = "primary";
        $editableFormulario = "";
    } elseif ($accion == "eliminar") {
        $botonFormulario    = "Borrar";
        $accionFormulario   = "borrar";
        $colorFormulario    = "danger";
        $editableFormulario = "disabled";
    } else {
        $botonFormulario  = "Agregar";
        $accionFormulario = "agregar";
        $colorFormulario  = "success";
        $editableFormulario = "";
    }
    // =================== FIN CRUD PERSONAS ===================
?>

<!-- cabecera -->
<h1>
CRUD de Personas (cuentas)
</h1>
<!-- Formulario para agregar o editar municipio -->
<form action='./' method='post'>
    <input type='hidden' name='contenido' value='personas' />
    <input type='hidden' name='accion'    value='<?= $accionFormulario ?>'  />
    <?php if (in_array($accionFormulario, ['editar', 'modificar', 'borrar', 'eliminar'])) { ?>
        <input type='hidden' name='id_persona' value='<?= $id_persona ?>' />
    <?php } ?>
    <div class='row justify-content-center'>
        <div class='col-12 col-md-6'>
            <div class='card'>
                <div class='card-header'>
                    <h1>
                        Crear Persona
                    </h1>
                </div>
                <div class='card-body'>
                    <div class='row g-3'>
                        <div class='col-12 col-md-4'>
                            <div class='form-floating'>
                                <input type='text' name='codigo_persona' id='codigo_persona' class='form-control' placeholder='Código de persona'  value='<?= $codigo_persona ?>' required <?= $editableFormulario ?> />
                                <label for='codigo_persona'>
                                    Código de persona
                                </label>
                            </div>
                        </div>
                        <div class='col-12 col-md-4'>
                            <div class='form-floating'>
                                <input type='email' name='correo_persona' id='correo_persona' class='form-control' placeholder='Correo de persona'  value='<?= $correo_persona ?>' required <?= $editableFormulario ?>/>
                                <label for='correo_persona'>
                                    Correo de persona
                                </label>
                            </div>
                        </div>
                        <div class='col-12 col-md-4'>
                            <div class='form-floating'>
                                <input type='password' name='clave_persona' id='clave_persona' class='form-control' placeholder='Clave de persona'  value='<?= $clave_persona ?>' required <?= $editableFormulario ?>/>
                                <label for='clave_persona'>
                                    Clave de persona
                                </label>
                            </div>
                        </div>
                        <div class='col-12 col-md-4'>
                            <div class='form-floating'>
                                <input type='text' name='documento_de_identificacion' id='documento_de_identificacion' class='form-control' placeholder='Documento de identificacion'  value='<?= $documento_de_identificacion ?>' required <?= $editableFormulario ?>/>
                                <label for='documento_de_identificacion'>
                                    Documento de identificacion
                                </label>
                            </div>
                        </div>
                        <div class='col-12 col-md-4'>
                            <div class='form-floating'>
                                <input type='text' name='nombre_persona' id='nombre_persona' class='form-control' placeholder='Nombre de persona'  value='<?= $nombre_persona ?>' required <?= $editableFormulario ?>/>
                                <label for='nombre_persona'>
                                    Nombre de persona
                                </label>
                            </div>
                        </div>
                        <div class='col-12 col-md-4'>
                            <div class='form-floating'>
                                <input type='text' name='apellido_persona' id='apellido_persona' class='form-control' placeholder='Apellido de persona'  value='<?= $apellido_persona ?>' required <?= $editableFormulario ?>/>
                                <label for='apellido_persona'>
                                    Apellido de persona
                                </label>
                            </div>
                        </div>
                        <div class='col-12 col-md-2'>
                            <select name='id_rol' id='id_rol' class='form-select' required <?= $editableFormulario ?>>
                                <option value=''>Seleccionar</option>
                                <?php
                                // Consulta de roles
                                $roles = consultar(
                                    $base, 
                                    "
                                        SELECT
                                            id_rol,
                                            nombre_rol 
                                        FROM
                                            rol 
                                        ORDER BY 
                                            nombre_rol
                                    "
                                );
                                foreach ($roles as $rol) {
                                    //$selected = ($rol['id_rol'] == $id_rol) ? 'selected' : '';
                                    if ( $id_rol == $rol['id_rol'] ) {
                                        $selected = 'selected';
                                    } else {
                                        $selected = '';
                                    }
                                    echo "
                                        <option value='{$rol['id_rol']}' $selected>
                                            {$rol['nombre_rol']}
                                        </option>
                                    ";
                                }
                                ?>
                            </select>
                        </div>
                        <div class='col-12 col-md-6'>
                            <select name='id_distrito_reside' id='id_distrito_reside' class='form-select' required <?= $editableFormulario ?>>
                                <option value=''>Seleccione un distrito</option>
                                <?php
                                // Consulta de distritos y municipios
                                $distritos = consultar(
                                    $base,
                                    "
                                        SELECT
                                            d.id_distrito, 
                                            d.nombre_distrito, 
                                            m.nombre_municipio 
                                        FROM 
                                            distrito d 
                                        JOIN 
                                            municipio m 
                                        ON
                                            d.id_municipio = m.id_municipio
                                        ORDER BY
                                            m.nombre_municipio,
                                            d.nombre_distrito
                                    "
                                );
                                foreach ($distritos as $distrito) {
                                    $selected = ($distrito['id_distrito'] == $id_distrito_reside) ? 'selected' : '';
                                    $texto = '(' . $distrito['nombre_municipio'] . ') - ' . $distrito['nombre_distrito'];
                                    echo "<option value='{$distrito['id_distrito']}' $selected>{$texto}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class='col-12 col-md-4'>
                            <select name='id_departamento_labora' id='id_departamento_labora' class='form-select' required <?= $editableFormulario ?>>
                                <option value=''>Seleccione un Departamento</option>
                                <?php
                                // Consulta de departamentos
                                $departamentos = consultar($base, "SELECT id_departamento, nombre_departamento FROM departamento ORDER BY nombre_departamento");
                                foreach ($departamentos as $departamento) {
                                    $selected = ($departamento['id_departamento'] == $id_departamento_labora) ? 'selected' : '';
                                    echo "<option value='{$departamento['id_departamento']}' $selected>{$departamento['nombre_departamento']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class='card-footer'>
                    <div class='row g-3'>
                        <div class='col-6'>
                            <a class='btn btn-warning w-100' href='./?contenido=personas'>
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

<!-- Lista de municipios -->
<hr>
<div class='row bg-dark text-white'>
    <div class='col-2 border'>
        <h4>
            No
        </h4>
    </div>
    <div class='col-6 border'>
        <h4>
            Persona
        </h4>
    </div>
    <div class='col-4 border'>
        <h4>
            Acciones
        </h4>
    </div>
</div>

<?php
    foreach ($personas as $persona) {
?>
<div class='row'>
    <div class='col-2 border'>
        <p><?= $persona["persona_numero"] ?></p>
    </div>
    <div class='col-6 border'>
        <p><?= $persona["codigo_persona"] ?> - <?= $persona["nombre_persona"] ?> <?= $persona["apellido_persona"] ?> (<?= $persona["correo_persona"] ?>)</p>
    </div>
    <div class='col-4 border'>
        <h4>
            <a class='btn btn-primary' href='./?contenido=personas&accion=modificar&id_persona=<?= $persona["id_persona"] ?>'>&#9998;<span class='d-none d-md-inline'>Editar</span></a>
            <a class='btn btn-danger' href='./?contenido=personas&accion=eliminar&id_persona=<?= $persona["id_persona"] ?>'>&#128465;<span class='d-none d-md-inline'>Borrar</span></a>
        </h4>
    </div>
</div>
<?php } ?>
<br>
<nav aria-label='...'>
    <ul class='pagination'>
        <li class='page-item active'>
            <a class='page-link' href='./?contenido=personas&pagina_de_lista=<?= $pagina_anterior ?>'>
                &laquo; Anterior
            </a>
        </li>
        <li class='page-item disabled' aria-current='page'>
            <span class='page-link'>
                <?= $pagina_de_lista + 1 ?>
            </span>
        </li>
        <li class='page-item active'>
            <a class='page-link' href='./?contenido=personas&pagina_de_lista=<?= $pagina_siguiente ?>'>
                Siguiente &raquo;
            </a>
        </li>
    </ul>
</nav>