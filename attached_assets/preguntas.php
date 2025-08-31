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
                                <input class='form-check-input' type='radio' name='pregunta0101' id='pregunta0101si' value='si' <?= ( $pregunta0101 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0101si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0101' id='pregunta0101no' value='no' <?= ( $pregunta0101 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0101no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0101_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0101_comentario' id='pregunta0101_comentario' rows='4' requierd ><?= $pregunta0101_comentario ?></textarea>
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
                                <input class='form-check-input' type='radio' name='pregunta0102' id='pregunta0102si' value='si' <?= ( $pregunta0102 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0102si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0102' id='pregunta0102no' value='no' <?= ( $pregunta0102 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0102no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0102_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0102_comentario' id='pregunta0102_comentario' rows='4' requierd ><?= $pregunta0102_comentario ?></textarea>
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
                                <input class='form-check-input' type='radio' name='pregunta0103' id='pregunta0103si' value='si' <?= ( $pregunta0103 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0103si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0103' id='pregunta0103no' value='no' <?= ( $pregunta0103 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0103no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0103_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0103_comentario' id='pregunta0103_comentario' rows='4' requierd ><?= $pregunta0103_comentario ?></textarea>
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
                                <input class='form-check-input' type='radio' name='pregunta0104' id='pregunta0104si' value='si' <?= ( $pregunta0104 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0104si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0104' id='pregunta0104no' value='no' <?= ( $pregunta0104 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0104no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0104_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0104_comentario' id='pregunta0104_comentario' rows='4' requierd ><?= $pregunta0104_comentario ?></textarea>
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
                                <input class='form-check-input' type='radio' name='pregunta0105' id='pregunta0105si' value='si' <?= ( $pregunta0105 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0105si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0105' id='pregunta0105no' value='no' <?= ( $pregunta0105 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0105no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0105_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0105_comentario' id='pregunta0105_comentario' rows='4' requierd ><?= $pregunta0105_comentario ?></textarea>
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
                                <input class='form-check-input' type='radio' name='pregunta0106' id='pregunta0106si' value='si' <?= ( $pregunta0106 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0106si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0106' id='pregunta0106no' value='no' <?= ( $pregunta0106 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0106no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0106_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0106_comentario' id='pregunta0106_comentario' rows='4' requierd ><?= $pregunta0106_comentario ?></textarea>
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
                                <input class='form-check-input' type='radio' name='pregunta0107' id='pregunta0107si' value='si' <?= ( $pregunta0107 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0107si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0107' id='pregunta0107no' value='no' <?= ( $pregunta0107 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0107no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0107_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0107_comentario' id='pregunta0107_comentario' rows='4' requierd ><?= $pregunta0107_comentario ?></textarea>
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
                                <input class='form-check-input' type='radio' name='pregunta0201' id='pregunta0201si' value='si' <?= ( $pregunta0201 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0201si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0201' id='pregunta0201no' value='no' <?= ( $pregunta0201 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0201no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0201_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0201_comentario' id='pregunta0201_comentario' rows='4' requierd ><?= $pregunta0201_comentario ?></textarea>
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
                                <input class='form-check-input' type='radio' name='pregunta0202' id='pregunta0202si' value='si' <?= ( $pregunta0202 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0202si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0202' id='pregunta0202no' value='no' <?= ( $pregunta0202 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0202no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0202_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0202_comentario' id='pregunta0202_comentario' rows='4' requierd ><?= $pregunta0202_comentario ?></textarea>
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
                                <input class='form-check-input' type='radio' name='pregunta0203' id='pregunta0203si' value='si' <?= ( $pregunta0203 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0203si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0203' id='pregunta0203no' value='no' <?= ( $pregunta0203 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0203no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0203_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0203_comentario' id='pregunta0203_comentario' rows='4' requierd ><?= $pregunta0203_comentario ?></textarea>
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
                                <input class='form-check-input' type='radio' name='pregunta0204' id='pregunta0204si' value='si' <?= ( $pregunta0204 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0204si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0204' id='pregunta0204no' value='no' <?= ( $pregunta0204 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0204no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0204_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0204_comentario' id='pregunta0204_comentario' rows='4' requierd ><?= $pregunta0204_comentario ?></textarea>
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
                                <input class='form-check-input' type='radio' name='pregunta0205' id='pregunta0205si' value='si' <?= ( $pregunta0205 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0205si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0205' id='pregunta0205no' value='no' <?= ( $pregunta0205 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0205no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0205_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0205_comentario' id='pregunta0205_comentario' rows='4' requierd ><?= $pregunta0205_comentario ?></textarea>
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
                                <input class='form-check-input' type='radio' name='pregunta0206' id='pregunta0206si' value='si' <?= ( $pregunta0206 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0206si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0206' id='pregunta0206no' value='no' <?= ( $pregunta0206 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0206no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0206_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0206_comentario' id='pregunta0206_comentario' rows='4' requierd ><?= $pregunta0206_comentario ?></textarea>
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
                                <input class='form-check-input' type='radio' name='pregunta0207' id='pregunta0207si' value='si' <?= ( $pregunta0207 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0207si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0207' id='pregunta0207no' value='no' <?= ( $pregunta0207 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0207no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0207_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0207_comentario' id='pregunta0207_comentario' rows='4' requierd ><?= $pregunta0207_comentario ?></textarea>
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
                                <input class='form-check-input' type='radio' name='pregunta0301' id='pregunta0301si' value='si' <?= ( $pregunta0301 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0301si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0301' id='pregunta0301no' value='no' <?= ( $pregunta0301 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0301no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0301_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0301_comentario' id='pregunta0301_comentario' rows='4' requierd ><?= $pregunta0301_comentario ?></textarea>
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
                                <input class='form-check-input' type='radio' name='pregunta0302' id='pregunta0302si' value='si' <?= ( $pregunta0302 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0302si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0302' id='pregunta0302no' value='no' <?= ( $pregunta0302 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0302no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0302_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0302_comentario' id='pregunta0302_comentario' rows='4' requierd ><?= $pregunta0302_comentario ?></textarea>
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
                                <input class='form-check-input' type='radio' name='pregunta0303' id='pregunta0303si' value='si' <?= ( $pregunta0303 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0303si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0303' id='pregunta0303no' value='no' <?= ( $pregunta0303 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0303no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0303_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0303_comentario' id='pregunta0303_comentario' rows='4' requierd ><?= $pregunta0303_comentario ?></textarea>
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
                                <input class='form-check-input' type='radio' name='pregunta0304' id='pregunta0304si' value='si' <?= ( $pregunta0304 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0304si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0304' id='pregunta0304no' value='no' <?= ( $pregunta0304 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0304no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0304_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0304_comentario' id='pregunta0304_comentario' rows='4' requierd ><?= $pregunta0304_comentario ?></textarea>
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
                                <input class='form-check-input' type='radio' name='pregunta0305' id='pregunta0305si' value='si' <?= ( $pregunta0305 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0305si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0305' id='pregunta0305no' value='no' <?= ( $pregunta0305 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0305no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0305_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0305_comentario' id='pregunta0305_comentario' rows='4' requierd ><?= $pregunta0305_comentario ?></textarea>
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
                                <input class='form-check-input' type='radio' name='pregunta0306' id='pregunta0306si' value='si' <?= ( $pregunta0306 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0306si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0306' id='pregunta0306no' value='no' <?= ( $pregunta0306 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0306no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0306_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0306_comentario' id='pregunta0306_comentario' rows='4' requierd ><?= $pregunta0306_comentario ?></textarea>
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
                                <input class='form-check-input' type='radio' name='pregunta0307' id='pregunta0307si' value='si' <?= ( $pregunta0307 == 'si' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0307si'>
                                    Si
                                </label>
                            </div>
                        </div>
                        <div class='col-2'>
                            <div class='form-check'>
                                <input class='form-check-input' type='radio' name='pregunta0307' id='pregunta0307no' value='no' <?= ( $pregunta0307 == 'no' ) ? 'checked' : '' ?> requierd >
                                <label class='form-check-label' for='pregunta0307no'>
                                    No
                                </label>
                            </div>
                        </div>
                        <div class='col-4'>
                            <label for='pregunta0307_comentario'>
                                Comentario
                            </label>
                            <textarea class='form-control' name='pregunta0307_comentario' id='pregunta0307_comentario' rows='4' requierd ><?= $pregunta0307_comentario ?></textarea>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- termina seccion 03 -->

    </div>
</div>
<!-- termina bloque de preguntas -->