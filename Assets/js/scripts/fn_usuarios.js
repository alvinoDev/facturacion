let tableUsuarios;

document.addEventListener('DOMContentLoaded', function () {
	// Inicializar DataTable
	tableUsuarios = $('#tableUsuarios').DataTable({
		aProcessing: true,
		aServerSide: false, // Cambiar a true si tienes miles de registros
		ajax: {
			url: base_url + '/Usuarios/getUsuarios',
			dataSrc: '',
		},
		columns: [
			{ data: 'id_usuario' },
			{ data: 'nombre' },
			{ data: 'nick' },
			{ data: 'caja' },
			{ data: 'usuario_estado' },
			{ data: 'options' },
		],
		columnDefs: [{ className: 'text-center', targets: [4] }],
		responsive: true,
		lengthChange: true,
		autoWidth: false,
		bDestroy: true,
		iDisplayLength: 10,
		language: language_datatable_es,
		order: [[0, 'desc']],
	});

	// CREAR USUARIO: Enviamos datos del formulario
	const formUsuario = document.querySelector('#formUsuario');
	formUsuario.onsubmit = async (e) => {
		e.preventDefault();

		// Validación centralizada que creamos antes
		const errors = validateForm(formUsuario);
		if (errors) return displayErrors(errors);

		const response = await sendData(
			'/Usuarios/setUsuario',
			new FormData(formUsuario),
			e.submitter,
		);

		if (response.status) {
			$('#modalUsuario').modal('hide');
			formUsuario.reset();
			Swal.fire('Usuarios', response.msg, 'success');
			tableUsuarios.ajax.reload(); // Recarga la tabla sin refrescar página
		} else {
			Swal.fire('Error', response.msg, 'error');
		}
	};

	// FUNCIONES ADICIONALES
	fntCajas();
});

async function fntCajas() {
	const resp = await fetch(base_url + '/Usuarios/getSelectCajas');
	document.querySelector('#listCaja').innerHTML = await resp.text();
}

function openModal() {
	clearErrors();
	document.querySelector('#id_usuario').value = '';
	document.querySelector('#titleModal').innerHTML = 'Nuevo Usuario';
	document.querySelector('#btnText').innerHTML = 'Guardar';
	document.querySelector('#formUsuario').reset();

	// Al ser nuevo, la contraseña es recomendada (o requerida)
	document.querySelector('#txtClave').setAttribute('required', 'required');
	document.querySelector('#labelClave').innerHTML =
		'Contraseña <b class="text-danger">(*)</b>';

	$('#modalUsuario').modal('show');
}

// EDITAR USUARIO: Carga los datos en el modal
async function fntEditUsuario(id_usuario) {
	clearErrors();
	document.querySelector('#titleModal').innerHTML = 'Actualizar Usuario';
	document
		.querySelector('#btnActionForm')
		.classList.replace('btn-primary', 'btn-info');
	document.querySelector('#btnText').innerHTML = 'Actualizar';

	const response = await fetch(base_url + '/Usuarios/getUsuario/' + id_usuario);
	const objData = await response.json();

	if (objData.status) {
		document.querySelector('#id_usuario').value = objData.data.id_usuario;
		document.querySelector('#txtNombre').value = objData.data.nombre;
		document.querySelector('#txtNick').value = objData.data.nick;
		document.querySelector('#listCaja').value = objData.data.id_caja;

		// La contraseña no es obligatoria al editar
		document.querySelector('#txtClave').value = '';
		document.querySelector('#txtClave').removeAttribute('required');
		document.querySelector('#labelClave').innerHTML = 'Contraseña (Opcional)';

		$('#modalUsuario').modal('show');
	} else {
		Swal.fire('Error', objData.msg, 'error');
	}
}


function fntToggleUsuario(id_usuario, estadoActual) {
    const isEliminar = (estadoActual == 1);
    const titulo = isEliminar ? '¿Desactivar Usuario?' : '¿Restaurar Usuario?';
    const texto = isEliminar ? 'El usuario no podrá acceder al sistema.' : 'El usuario recuperará el acceso al sistema.';
    const confirmBtnText = isEliminar ? 'Sí, desactivar' : 'Sí, restaurar';

    Swal.fire({
        title: titulo,
        text: texto,
        icon: isEliminar ? 'warning' : 'info',
        showCancelButton: true,
        confirmButtonColor: isEliminar ? '#d33' : '#28a745',
        cancelButtonColor: '#3085d6',
        confirmButtonText: confirmBtnText,
        cancelButtonText: 'Cancelar'
    }).then(async (result) => {
        if (result.isConfirmed) {
            // Cambiamos la URL al nuevo método unificado
            const response = await fetch(`${base_url}/Usuarios/updateStatus/${id_usuario}`, {
                method: 'POST'
            });
            const objData = await response.json();

            if (objData.status) {
                Swal.fire(isEliminar ? 'Desactivado' : 'Restaurado', objData.msg, 'success');
                tableUsuarios.ajax.reload();
            } else {
                Swal.fire('Error', objData.msg, 'error');
            }
        }
    });
}
