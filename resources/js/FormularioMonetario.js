document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.getElementById('formularioBienestar');

    if (!formulario) return;

    formulario.addEventListener('submit', function(event) {
        event.preventDefault(); // Evita el envío automático para validar primero

        let esValido = true;

        // Función auxiliar para validar campos de texto requeridos
        function validarTexto(id, nombreCampo, maxLength) {
            const input = document.getElementById(id);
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

        // Función auxiliar para validar menús desplegables (selects)
        function validarSelect(id, nombreCampo) {
            const select = document.getElementById(id);
            if (!select.value) {
                marcarError(select, `Debe seleccionar una opción en "${nombreCampo}".`);
                esValido = false;
            } else {
                quitarError(select);
            }
        }

        // --- 1. INFORMACIÓN PERSONAL ---
        validarTexto('nombre', 'Nombres y apellidos completos', 100);
        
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
            marcarError(correo, 'Ingrese un correo electrónico válido (ej. ejemplo@correo.com).');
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
        validarSelect('estado_formacion', 'Estado actual de formación');
        validarSelect('tipo_oferta', 'Tipo de oferta o modalidad');

        // --- 3. VERIFICACIÓN DE REQUISITOS OBLIGATORIOS ---
        validarSelect('matricula', 'Matrícula activa');
        validarSelect('estrato', 'Estrato socioeconómico');
        validarSelect('salud', 'Régimen de salud');
        validarSelect('contrato', 'Contrato de aprendizaje o patrocinio');
        validarSelect('laboral', 'Vínculo laboral o prácticas remuneradas');
        validarSelect('beneficiario_previo', 'Beneficiario previo de apoyo o FIC');
        validarSelect('condicionamiento', 'Condicionamiento de matrícula vigente');

        // --- 4. INFORMACIÓN SOCIOECONÓMICA Y FACTORES DE PRIORIZACIÓN ---
        validarSelect('situacion', 'Situación laboral actual');
        validarSelect('ingresos', 'Ingresos del hogar');
        validarSelect('dependientes', 'Personas dependientes');
        validarSelect('cabeza_hogar', 'Cabeza de familia');
        validarSelect('victima', 'Víctima del conflicto armado');
        validarSelect('discapacidad', 'Discapacidad acreditable');
        validarSelect('vivienda', 'Situación de vivienda');
        validarSelect('zona', 'Ubicación de la vivienda');
        validarSelect('distancia', 'Tiempo de trayecto al centro');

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

        // --- RESULTADO FINAL ---
        if (esValido) {
            alert('¡Formulario validado con éxito! La solicitud ha sido registrada correctamente.');
            formulario.submit(); // Envía el formulario si todo está correcto
        } else {
            alert('Por favor, revise los campos marcados en rojo antes de enviar el formulario.');
        }
    });

    // Funciones visuales para marcar errores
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