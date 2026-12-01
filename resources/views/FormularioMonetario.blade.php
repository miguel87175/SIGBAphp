<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Apoyo de Sostenimiento | Bienestar al Aprendiz - SENA</title>
@vite(['resources/css/FormularioMonetario.css', 'resources/js/FormularioMonetario.js'])
</head>
<body>

    <!-- HEADER INSTITUCIONAL: se conserva la estructura original -->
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

        <!-- INTRODUCCIÓN PROPIA DEL APOYO DE SOSTENIMIENTO -->
        <section class="introduccion introduccion-sostenimiento">
            <div class="intro-contenido">
                <span class="etiqueta-apoyo">APOYO SOCIOECONÓMICO</span>
                <h2>Solicitud de apoyo de sostenimiento</h2>
                <p>
                    Este formulario recopila información personal, académica y socioeconómica
                    para orientar la postulación de los aprendices interesados en el apoyo
                    de sostenimiento regular del SENA.
                </p>
                <div class="aviso">
                    <strong>Importante:</strong>
                    El registro de la solicitud no garantiza la asignación del apoyo.
                    La selección depende de la verificación de requisitos
                </div>
            </div>

            <figure class="imagen-sostenimiento">
                <img
                    src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=900&q=85"
                    alt="Aprendices trabajando y estudiando en equipo"
                    loading="lazy">
            
            </figure>
        </section>

        <!-- REQUISITOS DE REFERENCIA -->
        <section class="seccion criterios">
            <h3>Antes de postularte</h3>
            <p class="descripcion">
                Revisa estas condiciones de referencia antes de diligenciar la solicitud.
                Los requisitos exactos, las excepciones y los documentos válidos dependen
                de la resolución aplicable y de los términos de cada convocatoria.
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

        <form id="formularioBienestar" action="{{ route('formulario.monetario.store') }}" method="POST" novalidate>
    @csrf

            <!-- SECCIÓN 1 -->
            <section class="seccion">
                <h3>1. Información personal</h3>
                <div class="grupo-campos">
                    <div class="campo">
                        <label for="nombre">Nombres y apellidos completos</label>
                        <input type="text" id="nombre" name="nombre" placeholder="Ingrese sus nombres completos" maxlength="100" required>
                    </div>
                    <div class="campo">
                        <label for="documento">Número de documento</label>
                        <input type="text" id="documento" name="documento" placeholder="Ingrese su documento" maxlength="20" required>
                    </div>
                    <div class="campo">
                        <label for="correo">Correo electrónico</label>
                        <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" maxlength="120" required>
                    </div>
                    <div class="campo">
                        <label for="telefono">Número de contacto</label>
                        <input type="tel" id="telefono" name="telefono" placeholder="Ingrese su teléfono" maxlength="20" required>
                    </div>
                </div>
            </section>

            <!-- SECCIÓN 2 -->
            <section class="seccion">
                <h3>2. Información académica</h3>
                <div class="grupo-campos">
                    <div class="campo">
                        <label for="programa">Programa de formación</label>
                        <input type="text" id="programa" name="programa" placeholder="Ej. Análisis y Desarrollo de Software" maxlength="120" required>
                    </div>
                    <div class="campo">
                        <label for="ficha">Número de ficha</label>
                        <input type="text" id="ficha" name="ficha" placeholder="Ingrese el número de ficha" maxlength="30" required>
                    </div>
                    <div class="campo">
                        <label for="jornada">Jornada de formación</label>
                        <select id="jornada" name="jornada" required>
                            <option value="">Seleccione una jornada</option>
                            <option>Mañana</option><option>Tarde</option><option>Noche</option><option>Mixta</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="centro">Centro de formación</label>
                        <input type="text" id="centro" name="centro"
                               placeholder="Nombre del centro"
                               maxlength="120" required>
                    </div>
                    <div class="campo">
                        <label for="estado_formacion">Estado actual de formación</label>
                        <select id="estado_formacion" name="estado_formacion" required>
                            <option value="">Seleccione una opción</option>
                            <option value="Inducción">Inducción</option>
                            <option value="Etapa lectiva">Etapa lectiva</option>
                            <option value="Etapa productiva">Etapa productiva</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="tipo_oferta">Tipo de oferta o modalidad</label>
                        <select id="tipo_oferta" name="tipo_oferta" required>
                            <option value="">Seleccione una opción</option>
                            <option value="Oferta abierta">Oferta abierta</option>
                            <option value="Especial social">Especial social</option>
                            <option value="Articulación con la media">Articulación con la media</option>
                            <option value="Ampliación de cobertura">Ampliación de cobertura</option>
                            <option value="No estoy seguro">No estoy seguro</option>
                        </select>
                    </div>
                </div>
            </section>

            <!-- SECCIÓN 3 -->
            <section class="seccion">
                <h3>3. Verificación de requisitos obligatorios</h3>
                <p class="descripcion">
                    Estas preguntas permiten identificar condiciones que normalmente se revisan
                    antes de estudiar los criterios de priorización. Responde de acuerdo con tu situación actual.
                </p>
                <div class="grupo-campos">
                    <div class="campo">
                        <label for="matricula">¿Tu matrícula se encuentra activa?</label>
                        <select id="matricula" name="matricula" required>
                            <option value="">Seleccione una opción</option><option value="Sí">Sí</option><option value="No">No</option><option value="No sé">No sé</option>
                        </select>
                    </div>
                    
                    <div class="campo">
                        <label for="estrato">Estrato socioeconómico de tu vivienda</label>
                        <select id="estrato" name="estrato" required>
                            <option value="">Seleccione una opción</option>
                            <option value="1">Estrato 1</option><option value="2">Estrato 2</option>
                            <option value="3">Estrato 3</option><option value="4">Estrato 4</option>
                            <option value="5">Estrato 5</option><option value="6">Estrato 6</option>
                            <option value="Sin estratificación">Sin estratificación / zona rural</option>
                            <option value="Prefiero no responder">Prefiero no responder</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="salud">¿A qué régimen de salud perteneces?</label>
                        <select id="salud" name="salud" required>
                            <option value="">Seleccione una opción</option>
                            <option value="Subsidiado">Régimen subsidiado</option>
                            <option value="Contributivo beneficiario">Contributivo como beneficiario</option>
                            <option value="Contributivo cotizante">Contributivo como cotizante</option>
                            <option value="No afiliado">No estoy afiliado</option>
                            <option value="No sé">No sé</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="contrato">¿Tienes actualmente contrato de aprendizaje o patrocinio?</label>
                        <select id="contrato" name="contrato" required>
                            <option value="">Seleccione una opción</option><option value="No">No</option><option value="Sí">Sí</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="laboral">¿Tienes vínculo laboral o prácticas remuneradas?</label>
                        <select id="laboral" name="laboral" required>
                            <option value="">Seleccione una opción</option><option value="No">No</option><option value="Sí">Sí</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="beneficiario_previo">¿Has recibido anteriormente apoyo de sostenimiento regular o FIC?</label>
                        <select id="beneficiario_previo" name="beneficiario_previo" required>
                            <option value="">Seleccione una opción</option><option value="No">No</option><option value="Sí">Sí</option><option value="No sé">No sé</option>
                        </select>
                    </div>
                    
                    <div class="campo">
                        <label for="condicionamiento">¿Tienes condicionamiento de matrícula vigente?</label>
                        <select id="condicionamiento" name="condicionamiento" required>
                            <option value="">Seleccione una opción</option><option value="No">No</option><option value="Sí">Sí</option><option value="No sé">No sé</option>
                        </select>
                    </div>
                    
                </div>
                
            </section>

            <!-- SECCIÓN 4 -->
            <section class="seccion">
                <h3>4. Información socioeconómica y factores de priorización</h3>
                <p class="descripcion">
                    Esta información ayuda a describir tu contexto familiar y socioeconómico.
                    Los factores aquí registrados no asignan puntos automáticamente.
                </p>
                <div class="grupo-campos">
                    <div class="campo">
                        <label for="situacion">¿Cuál es tu situación laboral actual?</label>
                        <select id="situacion" name="situacion" required>
                            <option value="">Seleccione una opción</option>
                            <option value="Desempleado">No cuento con empleo</option>
                            <option value="Empleado">Tengo empleo</option>
                            <option value="Independiente">Trabajo independiente</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="ingresos">¿Cómo describirías los ingresos de tu hogar?</label>
                        <select id="ingresos" name="ingresos" required>
                            <option value="">Seleccione una opción</option>
                            <option value="Sin ingresos fijos">No contamos con ingresos fijos</option>
                            <option value="Bajos">Son limitados</option>
                            <option value="Estables">Son estables</option>
                            <option value="Prefiero no responder">Prefiero no responder</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="dependientes">¿Cuántas personas dependen económicamente de ti?</label>
                        <select id="dependientes" name="dependientes" required>
                            <option value="">Seleccione una opción</option>
                            <option>Ninguna</option><option>1 a 2</option><option>3 a 4</option><option>5 o más</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="cabeza_hogar">¿Eres cabeza de familia?</label>
                        <select id="cabeza_hogar" name="cabeza_hogar" required>
                            <option value="">Seleccione una opción</option><option value="Sí">Sí</option><option value="No">No</option><option value="Prefiero no responder">Prefiero no responder</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="victima">¿Eres víctima del conflicto armado o estás en situación de desplazamiento?</label>
                        <select id="victima" name="victima" required>
                            <option value="">Seleccione una opción</option><option value="Sí">Sí</option><option value="No">No</option><option value="Prefiero no responder">Prefiero no responder</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="discapacidad">¿Tienes alguna discapacidad que puedas acreditar?</label>
                        <select id="discapacidad" name="discapacidad" required>
                            <option value="">Seleccione una opción</option><option value="Sí">Sí</option><option value="No">No</option><option value="Prefiero no responder">Prefiero no responder</option>
                        </select>
                    </div>
                   
                    <div class="campo">
                        <label for="vivienda">¿Cuál es tu situación de vivienda?</label>
                        <select id="vivienda" name="vivienda" required>
                            <option value="">Seleccione una opción</option>
                            <option value="Propia">Vivienda propia</option><option value="Arriendo">Vivo en arriendo</option>
                            <option value="Familiar">Vivo en casa de familiares</option><option value="Otra">Otra situación</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="zona">¿Dónde está ubicada tu vivienda?</label>
                        <select id="zona" name="zona" required>
                            <option value="">Seleccione una opción</option><option value="Urbana">Zona urbana</option><option value="Rural">Zona rural</option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="distancia">¿Cuánto tardas aproximadamente en llegar al centro?</label>
                        <select id="distancia" name="distancia" required>
                            <option value="">Seleccione una opción</option><option>Menos de 30 minutos</option><option>Entre 30 y 60 minutos</option><option>Entre 1 y 2 horas</option><option>Más de 2 horas</option>
                        </select>
                    </div>
                </div>
                
            </section>

            <!-- SECCIÓN 5 -->
            <section class="seccion">
                <h3>5. Justificación de la solicitud</h3>
                <div class="campo">
                    <label for="justificacion">Cuéntanos por qué necesitas el apoyo de sostenimiento</label>
                    <textarea id="justificacion" name="justificacion" rows="5" maxlength="1500"
                        placeholder="Describe tu situación económica, los gastos que debes asumir y cómo este apoyo contribuiría a continuar tu formación..." required></textarea>
                    <small class="ayuda">Mínimo 20 caracteres y máximo 1500.</small>
                </div>
            </section>

            <!-- SECCIÓN 6 -->
            <section class="seccion autorizacion">
                <h3>6. Declaración del aprendiz</h3>
                <label class="check">
                    <input type="checkbox" id="declaracion" name="declaracion" required>
                    <span>
                        Declaro que la información suministrada es verdadera y autorizo su revisión
                        para los fines relacionados con la orientación y evaluación de esta solicitud,
                        conforme a las políticas de tratamiento de datos aplicables.
                    </span>
                </label>
            </section>

            <div class="botones">
                <button type="reset" class="btn-limpiar">Limpiar formulario</button>
                <button type="submit" class="btn-enviar">Enviar formulario</button>
            </div>
        </form>

        <!-- CONTACTO: datos institucionales verificables -->
        <section class="seccion contacto-bienestar">
            <h3>¿Necesitas orientación?</h3>
            <p>
                Para confirmar requisitos, fechas, documentos y criterios de la convocatoria,
                comunícate con el Centro de Servicios Financieros y solicita orientación del
                área de <strong>Bienestar al Aprendiz</strong> o del equipo encargado de apoyos socioeconómicos.
            </p>
            <div class="datos-contacto">
                <p><strong>Centro:</strong> Centro de Servicios Financieros - SENA, Regional Distrito Capital</p>
                <p><strong>Dirección:</strong> Carrera 13 No. 65-10, Bogotá D. C.</p>
                <p><strong>PBX institucional:</strong> (601) 546 1500</p>
                <p class="nota-contacto">
                    No se encontró publicado un contacto directo confirmado para el equipo de apoyos
                    socioeconómicos de este centro. Al llamar, solicita que te comuniquen con Bienestar al Aprendiz.
                </p>
            </div>
            <a class="enlace-contacto" href="https://www.sena.edu.co/es-co/ciudadano/Paginas/contactenos.aspx" target="_blank" rel="noopener">
                Consultar canales oficiales de atención del SENA
            </a>
        </section>

        <footer>
            <p>Bienestar al Aprendiz - SENA</p>
            <small>Prototipo académico de solicitud de apoyo de sostenimiento. No constituye una inscripción oficial.</small>
        </footer>
    </main>
</body>
</html>
