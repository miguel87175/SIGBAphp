<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apoyo de Transporte | Bienestar al Aprendiz - SENA</title>
@vite(['resources/css/FormularioTransporte.css', 'resources/js/FormularioTransporte.js'])
</head>
<body>

    <!-- ENCABEZADO INSTITUCIONAL: se conserva el diseño original -->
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

        <!-- PRESENTACIÓN PROPIA DEL APOYO DE TRANSPORTE -->
        <section class="introduccion introduccion-transporte">
            <div class="intro-contenido">
                <span class="etiqueta-apoyo">APOYO SOCIOECONÓMICO</span>
                <h2>Solicitud de apoyo de transporte</h2>
                <p>
                    Este formulario recopila información personal, académica,
                    socioeconómica y de desplazamiento de los aprendices que
                    desean solicitar orientación o postularse al apoyo de transporte.
                </p>

                <div class="aviso">
                    <strong>Importante:</strong>
                    Diligenciar este formulario no garantiza la asignación del apoyo.
                    La evaluación, los requisitos, los documentos y los cupos disponibles
                    son definidos y verificados por el Centro de Formación en cada convocatoria.
                </div>
            </div>

            <figure class="imagen-transporte" aria-label="Ilustración de transporte público">
                <svg viewBox="0 0 420 260" role="img" aria-labelledby="tituloBus descripcionBus">
                    <title id="tituloBus">Ilustración de un bus de transporte público</title>
                    <desc id="descripcionBus">Un bus verde circula por una vía urbana con edificios al fondo.</desc>
                    <rect x="0" y="0" width="420" height="260" rx="14" fill="#edf6ef"/>
                    <circle cx="335" cy="55" r="25" fill="#d7eadb"/>
                    <rect x="25" y="85" width="58" height="90" rx="5" fill="#d5e5d8"/>
                    <rect x="94" y="58" width="68" height="117" rx="5" fill="#c4dccb"/>
                    <rect x="174" y="98" width="48" height="77" rx="5" fill="#d5e5d8"/>
                    <g fill="#f7fbf7">
                        <rect x="36" y="98" width="12" height="15" rx="2"/>
                        <rect x="57" y="98" width="12" height="15" rx="2"/>
                        <rect x="106" y="72" width="14" height="17" rx="2"/>
                        <rect x="132" y="72" width="14" height="17" rx="2"/>
                        <rect x="106" y="101" width="14" height="17" rx="2"/>
                        <rect x="132" y="101" width="14" height="17" rx="2"/>
                        <rect x="186" y="111" width="12" height="15" rx="2"/>
                        <rect x="204" y="111" width="10" height="15" rx="2"/>
                    </g>
                    <path d="M0 184 H420 V260 H0Z" fill="#dfe9e1"/>
                    <path d="M0 220 H420" stroke="#ffffff" stroke-width="5" stroke-dasharray="24 18"/>
                    <g transform="translate(72 112)">
                        <rect x="0" y="20" width="275" height="92" rx="15" fill="#00843d"/>
                        <path d="M15 32 Q15 25 25 25 H232 Q245 25 252 38 L263 60 H15Z" fill="#f6fbf7"/>
                        <rect x="27" y="36" width="48" height="30" rx="4" fill="#c8e0d0"/>
                        <rect x="83" y="36" width="48" height="30" rx="4" fill="#c8e0d0"/>
                        <rect x="139" y="36" width="48" height="30" rx="4" fill="#c8e0d0"/>
                        <rect x="195" y="36" width="45" height="30" rx="4" fill="#c8e0d0"/>
                        <rect x="18" y="76" width="238" height="8" rx="4" fill="#006b31"/>
                        <rect x="235" y="76" width="22" height="15" rx="3" fill="#f3d36a"/>
                        <circle cx="62" cy="112" r="19" fill="#3e4b43"/>
                        <circle cx="62" cy="112" r="8" fill="#e7eee9"/>
                        <circle cx="218" cy="112" r="19" fill="#3e4b43"/>
                        <circle cx="218" cy="112" r="8" fill="#e7eee9"/>
                        <rect x="22" y="88" width="13" height="5" rx="2" fill="#f7f7f7"/>
                    </g>
                    <path d="M25 242 H395" stroke="#b8c9bc" stroke-width="3" stroke-linecap="round"/>
                </svg>
                
            </figure>
        </section>

        <!-- CRITERIOS DE REFERENCIA -->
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
                Para este apoyo se es necesario de una tarjeta SITP personalizada.
                </div>
            </ul>
            
            
        </section>

        <form id="formularioTransporte" action="{{ route('formulario.transporte.store') }}" method="POST" novalidate>
    @csrf
    <!-- ... resto del formulario ... -->

            <section class="seccion">
                <h3>1. Información personal</h3>
                <div class="grupo-campos">
                    <div class="campo">
                        <label for="nombre">Nombres y apellidos</label>
                        <input type="text" id="nombre" name="nombre" maxlength="100"
                               placeholder="Ingrese sus nombres completos" required>
                    </div>
                    <div class="campo">
                        <label for="documento">Número de documento</label>
                        <input type="text" id="documento" name="documento" maxlength="20"
                               inputmode="numeric" placeholder="Ingrese su documento" required>
                    </div>
                    <div class="campo">
                        <label for="correo">Correo electrónico</label>
                        <input type="email" id="correo" name="correo" maxlength="120"
                               placeholder="ejemplo@correo.com" required>
                    </div>
                    <div class="campo">
                        <label for="telefono">Número de contacto</label>
                        <input type="tel" id="telefono" name="telefono" maxlength="20"
                               placeholder="Ingrese su teléfono" required>
                    </div>
                </div>
            </section>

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

            <section class="seccion">
                <h3>3. Información sobre tu desplazamiento</h3>
                <p class="descripcion">
                    Responde según tu recorrido habitual hacia el Centro de Servicios Financieros.
                    No es necesario escribir tu dirección exacta: indica únicamente datos generales
                    del sector donde resides.
                </p>
                <div class="grupo-campos">
                    <div class="campo">
                        <label for="localidad">Localidad o municipio de residencia</label>
                        <input type="text" id="localidad" name="localidad" maxlength="80"
                               placeholder="Ej. Chapinero, Kennedy, Soacha" required>
                    </div>
                    <div class="campo">
                        <label for="barrio">Barrio o sector (opcional)</label>
                        <input type="text" id="barrio" name="barrio" maxlength="80"
                               placeholder="Nombre del barrio o sector">
                    </div>
                    <div class="campo">
                        <label for="medio_transporte">¿Qué medio utilizas normalmente?</label>
                        <select id="medio_transporte" name="medio_transporte" required>
                            <option value="">Seleccione una opción</option>
                            <option>Transporte público (SITP / TransMilenio)</option>
                            <option>Bus intermunicipal</option>
                            <option>Bicicleta</option>
                            <option>Caminando</option>
                            <option>Transporte compartido o familiar</option>
                            <option>Combinación de varios medios</option>
                            <option>Otro</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="transbordos">¿Cuántos transbordos realizas por trayecto?</label>
                        <select id="transbordos" name="transbordos" required>
                            <option value="">Seleccione una opción</option>
                            <option>Ninguno</option>
                            <option>1</option>
                            <option>2</option>
                            <option>3 o más</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="tiempo">¿Cuánto tardas aproximadamente en llegar?</label>
                        <select id="tiempo" name="tiempo" required>
                            <option value="">Seleccione una opción</option>
                            <option>Menos de 30 minutos</option>
                            <option>Entre 30 y 60 minutos</option>
                            <option>Entre 1 y 2 horas</option>
                            <option>Más de 2 horas</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="costo_diario">¿Cuánto gastas aproximadamente al día en transporte?</label>
                        <select id="costo_diario" name="costo_diario" required>
                            <option value="">Seleccione un rango</option>
                            <option>Menos de $5.000</option>
                            <option>Entre $5.000 y $10.000</option>
                            <option>Entre $10.001 y $15.000</option>
                            <option>Más de $15.000</option>
                            <option>No tengo un gasto diario fijo</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="frecuencia">¿Con qué frecuencia asistes al centro?</label>
                        <select id="frecuencia" name="frecuencia" required>
                            <option value="">Seleccione una opción</option>
                            <option>Todos los días de formación</option>
                            <option>De 3 a 4 días por semana</option>
                            <option>De 1 a 2 días por semana</option>
                            <option>Según programación</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="dificultad_rutas">¿Tienes dificultades con las rutas u horarios del transporte?</label>
                        <select id="dificultad_rutas" name="dificultad_rutas" required>
                            <option value="">Seleccione una opción</option>
                            <option>No</option>
                            <option>Sí, por poca frecuencia de rutas</option>
                            <option>Sí, por los horarios de entrada o salida</option>
                            <option>Sí, por la distancia o conexiones</option>
                            <option>Por varias de las anteriores</option>
                        </select>
                    </div>
                </div>
            </section>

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


            

            <section class="seccion">
                <h3>5. Justificación de la solicitud</h3>
                <div class="campo">
                    <label for="justificacion">
                        Cuéntanos por qué necesitas el apoyo de transporte y cómo influye tu desplazamiento
                        en la asistencia o continuidad de tu formación.
                    </label>
                    <textarea id="justificacion" name="justificacion" rows="5" maxlength="1500"
                              placeholder="Describe tu recorrido, las dificultades que encuentras y de qué manera el apoyo podría contribuir a tu permanencia en el SENA..."
                              required></textarea>
                </div>
            </section>

            <section class="seccion autorizacion">
                <h3>6. Declaración del aprendiz</h3>
                <label class="check">
                    <input type="checkbox" id="declaracion" name="declaracion" value="1" required>
                    <span>
                        Declaro que la información suministrada es verdadera y autorizo su revisión
                        para los fines relacionados con la orientación y evaluación de esta solicitud,
                        de acuerdo con las políticas de tratamiento de datos aplicables.
                    </span>
                </label>
                
                
            </section>

            <div class="botones">
                <button type="reset" class="btn-limpiar">Limpiar formulario</button>
                <button type="submit" class="btn-enviar">Enviar solicitud</button>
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
            <small>Prototipo académico de solicitud de apoyo de transporte.</small>
        </footer>
    </main>


</body>
</html>
