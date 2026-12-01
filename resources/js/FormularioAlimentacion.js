document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.getElementById('formularioBienestar');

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

        // Validaciones (idénticas a tu código original)
        validarTexto('nombre', 'Nombres completos', 100);
        // ... (Aquí dejas todas las demás validaciones que ya tenías: documento, correo, etc.) ...
        
        const justificacion = document.getElementById('justificacion');
        const valJust = justificacion.value.trim();
        if (!valJust) {
            marcarError(justificacion, 'La justificación es obligatoria.');
            esValido = false;
        } else if (valJust.length < 20) {
            marcarError(justificacion, 'La justificación debe tener al menos 20 caracteres.');
            esValido = false;
        } else {
            quitarError(justificacion);
        }

        const declaracion = document.getElementById('declaracion'); // Buscamos por ID ahora
        if (!declaracion.checked) {
            alert('Debe aceptar la declaración del aprendiz para poder continuar.');
            esValido = false;
        }

        if (esValido) {
            const formData = new FormData(formulario);
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            const sesion = JSON.parse(localStorage.getItem('sesionActiva'));
            if (sesion && sesion.id) {
                formData.append('usuario_id', sesion.id);
            }

            // ¡ESTA LÍNEA ES LA MAGIA! 
            // Si el checkbox está marcado, nos aseguramos de mandar el valor "1"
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
                // Vamos a leer la respuesta como texto primero para ver si Laravel devuelve HTML o JSON
                const textoRespuesta = await res.text();
                
                try {
                    const data = JSON.parse(textoRespuesta);
                    
                    if (!res.ok) {
                        console.error("Laravel dice que hay un error de validación:", data);
                        // Si Laravel envía errores de validación, mostramos el primero
                        if (data.errors) {
                            const primerError = Object.values(data.errors).flat()[0];
                            alert("Error de validación: " + primerError);
                        } else {
                            alert("Error: " + (data.message || "Error desconocido"));
                        }
                        return;
                    }
                    
                    // Si todo salió bien:
                    alert(data.mensaje);
                    formulario.reset();
                    
                } catch (error) {
                    // Si no es JSON, es un error de PHP/Laravel (Error 500)
                    console.error("Error del servidor (No es JSON):", textoRespuesta);
                    alert("Hubo un error en el servidor. Revisa la consola (F12) para más detalles.");
                }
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