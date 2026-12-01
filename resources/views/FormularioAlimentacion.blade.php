
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Apoyo de Alimentación | Bienestar al Aprendiz - SENA</title>

    <!-- Conexión con los estilos CSS -->
@vite(['resources/css/FormularioAlimentacion.css', 'resources/js/FormularioAlimentacion.js'])
</head>

<body>

    <header class="encabezado">
        <div class="logo">
            <h1>SENA</h1>
            <span>Servicio Nacional de Aprendizaje</span>
        </div>

        <div class="titulo-header">
            <h2>Bienestar al Aprendiz</h2>
            <p>Programa de acompañamiento y apoyo al aprendiz</p>
        </div>
    </header>

    <main class="contenedor">

        <section class="introduccion introduccion-alimentacion">
            <div class="intro-contenido">
                <span class="etiqueta-apoyo">APOYO SOCIOECONÓMICO</span>
                <h2>Solicitud de apoyo de alimentación</h2>
                <p>
                    Este formulario permite recopilar información personal,
                    académica y socioeconómica de los aprendices interesados
                    en postularse al apoyo de alimentación del SENA.
                </p>

                <div class="aviso">
                    <strong>Importante:</strong>
                    El registro de la solicitud no garantiza la asignación del apoyo.
                    La selección depende de la verificación de requisitos
                </div>
            </div>

            <figure class="imagen-alimentacion">
                <img
                    src="https://www.arise-app.com/images/dishes/pt/prato-misto-com-arroz-frango-e-legumes-13yfk1.webp"
                    alt="Plato de comida con arroz, pollo y vegetales"
                    loading="lazy">
                <figcaption></figcaption>
            </figure>
        </section>

        <section class="seccion criterios">
            <h3>Antes de postularte</h3>
            <p class="descripcion">
                De acuerdo con los criterios de referencia para esta postulación,
                ten en cuenta las siguientes condiciones. El Centro de Formación
                realizará la verificación correspondiente.
            </p>

            <ul class="lista-criterios">
                <li>Encontrarte en estado de inducción o en formación en etapa lectiva.</li>
                <li>No tener condicionamiento de matrícula vigente.</li>
                <li>No ser beneficiario de otro apoyo de sostenimiento regular o FIC.</li>
                <li>Diligenciar el formato de registro socioeconómico que facilita el centro de formación.</li>
                <div class="aviso">
                    <strong>Importante:</strong>
                    Para este apoyo es necesario tener una cuenta bancaria vigente a nombre del aprendiz.
                </div>
            </ul>
        </section>

        <form id="formularioBienestar"  action="{{ route('formulario.alimentacion.store') }}" method="POST" novalidate>

            <!-- SECCIÓN 1: INFORMACIÓN PERSONAL -->

            <section class="seccion">

                <h3>1. Información personal</h3>

                <div class="grupo-campos">

                    <div class="campo">
                        <label for="nombre">Nombres completos</label>
                        <input type="text" id="nombre" name="nombre"
                               placeholder="Ingrese sus nombres"
                               maxlength="100" required>
                    </div>

                    <div class="campo">
                        <label for="documento">Número de documento</label>
                        <input type="text" id="documento" name="documento"
                               placeholder="Ingrese su documento"
                               maxlength="20" required>
                    </div>

                    <div class="campo">
                        <label for="correo">Correo electrónico</label>
                        <input type="email" id="correo" name="correo"
                               placeholder="ejemplo@correo.com"
                               maxlength="120" required>
                    </div>

                    <div class="campo">
                        <label for="telefono">Número de contacto</label>
                        <input type="tel" id="telefono" name="telefono"
                               placeholder="Ingrese su teléfono"
                               maxlength="20" required>
                    </div>

                </div>
            </section>


            <!-- SECCIÓN 2: INFORMACIÓN ACADÉMICA -->

            <section class="seccion">

                <h3>2. Información académica</h3>

                <div class="grupo-campos">

                    <div class="campo">
                        <label for="programa">Programa de formación</label>
                        <input type="text" id="programa" name="programa"
                               placeholder="Ej. Análisis y Desarrollo de Software"
                               maxlength="120" required>
                    </div>

                    <div class="campo">
                        <label for="ficha">Número de ficha</label>
                        <input type="text" id="ficha" name="ficha"
                               placeholder="Número de ficha"
                               maxlength="30" required>
                    </div>

                    <div class="campo">
                        <label for="jornada">Jornada de formación</label>
                        <select id="jornada" name="jornada" required>
                            <option value="">Seleccione una jornada</option>
                            <option value="Mañana">Mañana</option>
                            <option value="Tarde">Tarde</option>
                            <option value="Noche">Noche</option>
                            <option value="Mixta">Mixta</option>
                        </select>
                    </div>

                    <div class="campo">
                        <label for="centro">Centro de formación</label>
                        <input type="text" id="centro" name="centro"
                               placeholder="Nombre del centro"
                               maxlength="120" required>
                    </div>

                </div>
            </section>


            <!-- SECCIÓN 3: INFORMACIÓN SOBRE EL APOYO DE ALIMENTACIÓN -->

            <section class="seccion">

                <h3>3. Información sobre el apoyo de alimentación</h3>

                <p class="descripcion">
                    Responde estas preguntas para que el centro pueda revisar
                    las condiciones relacionadas con tu postulación.
                </p>

                <div class="grupo-campos">

                    <div class="campo">
                        <label for="estado_formacion">¿En qué estado de formación te encuentras?</label>
                        <select id="estado_formacion" name="estado_formacion" required>
                            <option value="">Seleccione una opción</option>
                            <option value="Inducción">Inducción</option>
                            <option value="Etapa lectiva">Formación en etapa lectiva</option>
                            <option value="Etapa productiva">Etapa productiva</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>

                    <div class="campo">
                        <label for="condicionamiento">¿Tienes condicionamiento de matrícula vigente?</label>
                        <select id="condicionamiento" name="condicionamiento" required>
                            <option value="">Seleccione una opción</option>
                            <option value="No">No</option>
                            <option value="Sí">Sí</option>
                            <option value="No sé">No sé</option>
                        </select>
                    </div>

                    <div class="campo">
                        <label for="apoyo_sostenimiento">¿Eres beneficiario de apoyo de sostenimiento regular o FIC?</label>
                        <select id="apoyo_sostenimiento" name="apoyo_sostenimiento" required>
                            <option value="">Seleccione una opción</option>
                            <option value="No">No</option>
                            <option value="Sí">Sí</option>
                            <option value="No sé">No sé</option>
                        </select>
                    </div>

                    <div class="campo">
                        <label for="registro_socioeconomico">¿Ya diligenciaste el formato de registro socioeconómico del centro?</label>
                        <select id="registro_socioeconomico" name="registro_socioeconomico" required>
                            <option value="">Seleccione una opción</option>
                            <option value="Sí">Sí</option>
                            <option value="No">No</option>
                            <option value="No lo conozco">No lo conozco</option>
                        </select>
                    </div>

                </div>

            </section>


            <!-- SECCIÓN 4: SITUACIÓN SOCIOECONÓMICA -->

            <section class="seccion">

                <h3>4. Información socioeconómica</h3>

                <div class="grupo-campos">

                    <div class="campo">
                        <label for="situacion">
                            ¿Cuál es su situación laboral actual?
                        </label>

                        <select id="situacion" name="situacion" required>
                            <option value="">Seleccione una opción</option>
                            <option value="Desempleado">
                                No cuento con empleo
                            </option>
                            <option value="Empleado">
                                Tengo empleo
                            </option>
                            <option value="Trabajo independiente">
                                Trabajo independiente
                            </option>
                        </select>
                    </div>

                    <div class="campo">
                        <label for="personas">
                            ¿Cuántas personas dependen económicamente
                            de usted?
                        </label>

                        <select id="personas" name="personas" required>
                            <option value="">Seleccione una opción</option>
                            <option value="Ninguna">Ninguna</option>
                            <option value="1 a 2">De 1 a 2</option>
                            <option value="3 a 4">De 3 a 4</option>
                            <option value="5 o más">5 o más</option>
                        </select>
                    </div>

                    <div class="campo">
                        <label for="ingresos">
                            ¿Cómo describe los ingresos de su hogar?
                        </label>

                        <select id="ingresos" name="ingresos" required>
                            <option value="">Seleccione una opción</option>
                            <option value="Sin ingresos fijos">
                                No contamos con ingresos fijos
                            </option>
                            <option value="Ingresos bajos">
                                Son limitados
                            </option>
                            <option value="Ingresos estables">
                                Son estables
                            </option>
                            <option value="Prefiero no responder">
                                Prefiero no responder
                            </option>
                        </select>
                    </div>

                    <div class="campo">
                        <label for="estrato">
                            Estrato socioeconómico (opcional)
                        </label>

                        <select id="estrato" name="estrato">
                            <option value="">Prefiero no indicarlo</option>
                            <option value="1">Estrato 1</option>
                            <option value="2">Estrato 2</option>
                            <option value="3">Estrato 3</option>
                            <option value="4">Estrato 4</option>
                            <option value="5">Estrato 5</option>
                            <option value="6">Estrato 6</option>
                        </select>
                    </div>

                </div>

            </section>


            <!-- SECCIÓN 5: JUSTIFICACIÓN -->

            <section class="seccion">

                <h3>5. Justificación de la solicitud</h3>

                <div class="campo">
                    <label for="justificacion">
                        Explique brevemente por qué necesita el apoyo de alimentación
                    </label>

                    <textarea id="justificacion" name="justificacion"
                              rows="5" maxlength="1500"
                              placeholder="Describa su situación y explique por qué considera importante recibir el apoyo de alimentación durante su proceso de formación..."
                              required></textarea>
                </div>

            </section>


            <!-- SECCIÓN 6: AUTORIZACIÓN -->

            <section class="seccion autorizacion">

                <h3>6. Declaración del aprendiz</h3>

                <label class="check">
                    <input type="checkbox" id="declaracion" name="declaracion" value="1" required>

                    <span>
                        Declaro que la información suministrada es
                        verdadera y autorizo su revisión para los
                        fines relacionados con la evaluación de esta
                        solicitud, conforme a las políticas de
                        tratamiento de datos aplicables.
                    </span>
                </label>

            </section>


            <!-- BOTÓN DE ENVÍO -->

            <div class="botones">
                <button type="reset" class="btn-limpiar">
                    Limpiar formulario
                </button>

                <button type="submit" class="btn-enviar">
                    Enviar solicitud
                </button>
            </div>

        </form>

        <section class="seccion contacto-bienestar">
            <h3>¿Necesitas orientación?</h3>
            <p>
                Para confirmar requisitos, fechas de convocatoria y el formato
                de registro socioeconómico, comunícate con el área de
                <strong>Bienestar al Aprendiz del Centro de Servicios Financieros</strong>.
            </p>
            <div class="datos-contacto">
                <p><strong>Centro:</strong> Centro de Servicios Financieros - SENA</p>
                <p><strong>Dirección:</strong> Carrera 13 No. 65-10, Bogotá D. C.</p>
                <p><strong>PBX del centro:</strong> (601) 546 1500</p>
                <p class="nota-contacto">
                    Al comunicarte, solicita que te orienten con Bienestar al Aprendiz
                    o con el equipo de apoyo socioeconómico.
                </p>
            </div>
            <a class="enlace-contacto" href="https://www.sena.edu.co/es-co/ciudadano/Paginas/contactenos.aspx" target="_blank" rel="noopener">
                Consultar canales oficiales de atención del SENA
            </a>
        </section>

        <footer>
            <p>Bienestar al Aprendiz - SENA</p>
            <small>Prototipo académico de solicitud de apoyos.</small>
        </footer>
    </main>

</body>
</html>

