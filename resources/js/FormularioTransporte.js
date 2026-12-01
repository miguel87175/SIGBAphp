document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.getElementById('formularioTransporte');

    if (!formulario) return;

    formulario.addEventListener('submit', function(event) {
        event.preventDefault(); 

        let esValido = true;

        function validarTexto(id, nombreCampo, maxLength) {
            const input = document.getElementById(id);
            if(!input) return;
            const valor = input.value.trim();
            if (!valor) {
                marcarError(input, `El campo "${nombreCampo}" es obligatorio.`);
                esValido = false;
            } else if (maxLength && valor.length > maxLength) {
                marcarError(input, `El campo "${nombreCampo}" no debe superar los ${maxLength} caracteres.`);
                esValido = false;
            } else {
                quitarError(input);
            }
        }

        function validarSelect(id, nombreCampo) {
            const select = document.getElementById(id);
            if(!select) return;
            if (!select.value) {
                marcarError(select, `Debe seleccionar una opción en "${nombreCampo}".`);
                esValido = false;
            } else {
                quitarError(select);
            }
        }

        // --- 1. INFORMACIÓN PERSONAL ---
        validarTexto('nombre', 'Nombres y apellidos', 100);
        
        const documento = document.getElementById('documento');
        const valDoc = documento.value.trim();
        if (!valDoc) {
            marcarError(documento, 'El número de documento es obligatorio.');
            esValido = false;
        } else if (!/^\d{5,20}$/.test(valDoc)) {
            marcarError(documento, 'El número de documento debe contener solo números (entre 5 y 20 dígitos).');
            esValido = false;
        } else {
            quitarError(documento);
        }

        const correo = document.getElementById('correo');
        const valCorreo = correo.value.trim();
        const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!valCorreo) {
            marcarError(correo, 'El correo electrónico es obligatorio.');
            esValido = false;
        } else if (!regexCorreo.test(valCorreo)) {
            marcarError(correo, 'Ingrese un correo electrónico válido.');
            esValido = false;
        } else {
            quitarError(correo);
        }

        const telefono = document.getElementById('telefono');
        const valTel = telefono.value.trim();
        if (!valTel) {
            marcarError(telefono, 'El número de contacto es obligatorio.');
            esValido = false;
        } else if (!/^\d{7,20}$/.test(valTel.replace(/[\s\-\+]/g, ''))) {
            marcarError(telefono, 'Ingrese un número de teléfono válido.');
            esValido = false;
        } else {
            quitarError(telefono);
        }

        // --- 2. INFORMACIÓN ACADÉMICA ---
        validarTexto('programa', 'Programa de formación', 120);
        validarTexto('ficha', 'Número de ficha', 30);
        validarSelect('jornada', 'Jornada de formación');
        validarTexto('centro', 'Centro de formación', 120);

        // --- 3. INFORMACIÓN SOBRE EL DESPLAZAMIENTO ---
        validarTexto('localidad', 'Localidad o municipio de residencia', 80);
        validarSelect('medio_transporte', 'Medio de transporte');
        validarSelect('transbordos', 'Transbordos');
        validarSelect('tiempo', 'Tiempo de trayecto');
        validarSelect('costo_diario', 'Costo diario');
        validarSelect('frecuencia', 'Frecuencia de asistencia');
        validarSelect('dificultad_rutas', 'Dificultad con las rutas');

        // --- 4. INFORMACIÓN SOCIOECONÓMICA ---
        validarSelect('situacion', 'Situación laboral actual');
        validarSelect('personas', 'Personas dependientes');
        validarSelect('ingresos', 'Ingresos del hogar');

        // --- 5. JUSTIFICACIÓN DE LA SOLICITUD ---
        const justificacion = document.getElementById('justificacion');
        const valJust = justificacion.value.trim();
        if (!valJust) {
            marcarError(justificacion, 'La justificación es obligatoria.');
            esValido = false;
        } else if (valJust.length < 20) {
            marcarError(justificacion, 'La justificación debe tener al menos 20 caracteres.');
            esValido = false;
        } else if (valJust.length > 1500) {
            marcarError(justificacion, 'La justificación no debe superar los 1500 caracteres.');
            esValido = false;
        } else {
            quitarError(justificacion);
        }

        // --- 6. DECLARACIÓN DEL APRENDIZ ---
        const declaracion = document.getElementById('declaracion');
        if (!declaracion.checked) {
            alert('Debe aceptar la declaración del aprendiz para poder continuar.');
            esValido = false;
        }

        // --- RESULTADO FINAL Y ENVÍO A LARAVEL ---
        if (esValido) {
            const formData = new FormData(formulario);
            
            // Arreglo del token CSRF para que no falle
            const csrfToken = document.querySelector('input[name="_token"]')?.value || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            
            const sesion = JSON.parse(localStorage.getItem('sesionActiva'));
            if (sesion && sesion.id) {
                formData.append('usuario_id', sesion.id);
            }

            if (declaracion.checked) {
                formData.set('declaracion', '1');
            }

            const btnEnviar = formulario.querySelector('.btn-enviar');
            btnEnviar.disabled = true;
            btnEnviar.textContent = 'Enviando...';

            fetch(formulario.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(async (res) => {
                const data = await res.json();
                if (!res.ok) {
                    const primerError = data.errors ? Object.values(data.errors).flat()[0] : (data.message || "Error al enviar");
                    alert(primerError);
                    return;
                }
                alert(data.mensaje);
                formulario.reset();
            })
            .catch(() => {
                alert("Error de conexión con el servidor");
            })
            .finally(() => {
                btnEnviar.disabled = false;
                btnEnviar.textContent = 'Enviar solicitud';
            });

        } else {
            alert('Por favor, revise los campos marcados en rojo antes de enviar el formulario.');
        }
    });

    function marcarError(elemento, mensaje) {
        elemento.style.borderColor = '#d9534f';
        let errorDiv = elemento.parentNode.querySelector('.error-msg');
        if (!errorDiv) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'error-msg';
            errorDiv.style.color = '#d9534f';
            errorDiv.style.fontSize = '0.85rem';
            errorDiv.style.marginTop = '4px';
            elemento.parentNode.appendChild(errorDiv);
        }
        errorDiv.textContent = mensaje;
    }

    function quitarError(elemento) {
        elemento.style.borderColor = '#ccc';
        let errorDiv = elemento.parentNode.querySelector('.error-msg');
        if (errorDiv) {
            errorDiv.remove();
        }
    }
});