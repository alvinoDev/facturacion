document.addEventListener('DOMContentLoaded', function () {
	const formAuthentication = document.querySelector('#form_authentication');
	if (!formAuthentication) return;

	formAuthentication.onsubmit = async (e) => {
		e.preventDefault();

		// Limpiar errores visuales previos
		clearErrors();

		// VALIDACIÓN CENTRALIZADA
		const errors = validateForm(formAuthentication);
		if (errors) {
			displayErrors(errors); // Muestra los bordes rojos y mensajes
			Swal.fire({
				icon: 'warning',
				title: 'Campos requeridos',
				text: 'Por favor revisa los campos marcados en rojo.',
				timer: 2000,
				showConfirmButton: false,
			});
			return;
		}

		const btn = e.submitter; // Captura el botón que hizo el submit
		const data = new FormData(formAuthentication);

		const response = await sendData('/Login/authenticate', data, btn);

		if (response) {
			if (response.status) {
				// Éxito: Redirección
				window.location = base_url + response.page;
			} else {
				// Error de lógica (credenciales incorrectas, usuario inactivo, etc.)
				if (response.errors) {
					// Si el backend nos dice exactamente qué campo falló
					displayErrors(response.errors);
				} else {
					// Si es un mensaje general (ej: "Usuario no encontrado")
					Swal.fire('Atención', response.msg, 'error');
				}

				// Limpiar contraseña por seguridad
				if (formAuthentication.txtPassword) {
					formAuthentication.txtPassword.value = '';
				}
			}
		}
	};
});
