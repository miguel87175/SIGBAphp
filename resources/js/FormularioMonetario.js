document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.getElementById('formularioBienestar');

    if (!formulario) return;

    formulario.addEventListener('submit', function(event) {
        event.preventDefault(); 

        let esValido = true;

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

        function validarSelect(id, nombreCampo) {
            const select = document.getElementById(id);
            if (!select.value) {
                marcarError(select, `Debe seleccionar una opción en "${nombreCampo}".`);
                esValido = false;
            } else {
                quitarError(select);
            }
        }

        // --- MANTÉN AQUÍ TUS MISMAS VALIDACIONES DE SIEMPRE ---
        validarTexto('nombre', 'Nombres y apellidos completos', 100);
        // ... (copia y pega todas las validaciones que tenías en tu JS original) ...
        // ... (documento, correo, telefono, programa, ficha, jornada, etc.) ...

        const justificacion = document.getElementById('justificacion');
        const valJust = justificacion.value.trim();
        if (!valJust || valJust.length < 20 || valJust.length > 1500) {
            marcarError(justificacion, 'La justificación es obligatoria (mínimo 20 caracteres, máximo 1500).');
            esValido = false;
        } else {
            quitarError(justificacion);
        }

        const declaracion = document.getElementById('declaracion');
        if (!declaracion.checked) {
            alert('Debe aceptar la declaración del aprendiz para poder continuar.');
            esValido = false;
        }

        // --- ENVÍO A LARAVEL ---
        if (esValido) {
            const formData = new FormData(formulario);
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            const sesion = JSON.parse(localStorage.getItem('sesionActiva'));
            if (sesion && sesion.id) {
                formData.append('usuario_id', sesion.id);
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
                btnEnviar.textContent = 'Enviar formulario';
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