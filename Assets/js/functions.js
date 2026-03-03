/**
 * Helper Global para peticiones AJAX con Fetch
 * @param {string} url - Ruta del controlador
 * @param {FormData} formData - Datos del formulario
 * @param {HTMLButtonElement} btn - Botón que disparó la acción para deshabilitarlo
 */
async function sendData(url, formData, btn = null) {
	const btnHtml = btn ? btn.innerHTML : ''; // Icono original

	if (btn) {
		btn.disabled = true;
		btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Cargando...';
	}

	try {
		const response = await fetch(base_url + url, {
			method: 'POST',
			body: formData,
		});

		// Si el servidor responde con error de estructura (404, 500)
		if (!response.ok) throw new Error('Error en la respuesta del servidor');

		const result = await response.json();

		// Limpiar errores visuales previos antes de procesar nueva respuesta
		clearErrors();

		if (!result.status && result.errors) {
			// Si el backend envía errores específicos por campo
			displayErrors(result.errors);
		}

		return result;
	} catch (error) {
		Swal.fire(
			'Error',
			'Ocurrió un problema técnico: ' + error.message,
			'error',
		);
	} finally {
		if (btn) {
			btn.disabled = false;
			btn.innerHTML = btnHtml; // Restaurar botón
		}
	}
}

// Función para mostrar errores debajo de cada input (Estilo AdminLTE)
function displayErrors(errors) {
	for (const field in errors) {
		const input = document.querySelector(`[name="${field}"]`);
		if (input) {
			input.classList.add('is-invalid');
			const errorSpan = document.createElement('span');
			errorSpan.className = 'error invalid-feedback';
			errorSpan.innerText = errors[field];
			input.closest('.input-group, .form-group').appendChild(errorSpan);
		}
	}
}

function clearErrors() {
	document
		.querySelectorAll('.is-invalid')
		.forEach((el) => el.classList.remove('is-invalid'));
	document.querySelectorAll('.invalid-feedback').forEach((el) => el.remove());
}

/**
 * Validador automático de campos basado en atributos HTML5
 * @param {HTMLFormElement} form
 * @returns {Object|null} - Devuelve un objeto de errores o null si todo está ok
 */
function validateForm(form) {
	clearErrors();
	let errors = {};
	const inputs = form.querySelectorAll('input, select, textarea');

	inputs.forEach((input) => {
		// 1. Validar Requeridos
		if (input.hasAttribute('required') && !input.value.trim()) {
			errors[input.name] = 'Este campo es obligatorio.';
		}

		// 2. Validar Emails (si no está vacío)
		else if (input.type === 'email' && input.value) {
			const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
			if (!emailRegex.test(input.value)) {
				errors[input.name] = 'El formato de correo no es válido.';
			}
		}

		// 3. Validar Solo Números (usando pattern o tipo)
		else if (input.dataset.type === 'number' && input.value) {
			if (!/^\d+$/.test(input.value)) {
				errors[input.name] = 'Solo se permiten números.';
			}
		}
	});

	return Object.keys(errors).length > 0 ? errors : null;
}

let language_datatable_es = {
      "sProcessing": "Processando...",
      "sLengthMenu": "Mostrar _MENU_ registros",
      "sZeroRecords": "No se encontraron resultados",
      "sInfo": "Mostrando de _START_ al _END_ de _TOTAL_ registros",
      "sInfoEmpty": "Mostrando de 0 al 0 de 0 registros",
      "sInfoFiltered": "",
      "sInfoPostFix": "",
      "sSearch": "Buscar:",
      "sUrl": "",
      "loadingRecords": "Cargando...",
      "oPaginate": {
        "sFirst": "Primero",
        "sPrevious": "Anterior",
        "sNext": "Siguiente",
        "sLast": "Último"
      }
};