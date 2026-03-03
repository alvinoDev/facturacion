let tableClientes;

document.addEventListener('DOMContentLoaded', function () {
	// Inicializar DataTable
	tableClientes = $('#tableClientes').DataTable({
		aProcessing: true,
		aServerSide: false,
		ajax: {
			url: base_url + '/Clientes/getClientes',
			dataSrc: '',
		},
		columns: [
			{ data: 'id_cliente' },
			{ data: 'razon_social' },
			{ data: 'documentoid' },
			{ data: 'tipo_documento' },
			{ data: 'cliente_email' },
			{ data: 'cliente_estado' },
			{ data: 'options' },
		],
		columnDefs: [{ className: 'text-center', targets: [5] }],
		responsive: true,
		lengthChange: true,
		autoWidth: false,
		bDestroy: true,
		iDisplayLength: 10,
		language: language_datatable_es,
		order: [[0, 'desc']],
	});

	// Guardar/Actualizar Cliente
	const formCliente = document.querySelector('#formCliente');
	formCliente.onsubmit = async (e) => {
		e.preventDefault();

		const response = await sendData(
			'/Clientes/setCliente',
			new FormData(formCliente),
			e.submitter,
		);

		if (response.status) {
			$('#modalCliente').modal('hide');
			formCliente.reset();
			Swal.fire('Clientes', response.msg, 'success');
			tableClientes.ajax.reload();
		} else {
			Swal.fire('Error', response.msg, 'error');
		}
	};

	// FUNCIONES ADICIONALES
	fntTipoDocumento();
});

async function fntTipoDocumento() {
	const resp = await fetch(base_url + '/Clientes/getSelectTipoDocumento');
	document.querySelector('#sltTipoDocumento').innerHTML = await resp.text();
}

function openModal() {
	document.querySelector('#id_cliente').value = '';
	document.querySelector('#titleModal').innerHTML = 'Nuevo Cliente';
	document.querySelector('#btnText').innerHTML = 'Guardar';
	document.querySelector('#formCliente').reset();
	$('#modalCliente').modal('show');
}

async function fntEditCliente(id_cliente) {
	document.querySelector('#titleModal').innerHTML = 'Actualizar Cliente';
	document.querySelector('#btnText').innerHTML = 'Actualizar';

	const response = await fetch(base_url + '/Clientes/getCliente/' + id_cliente);
	const objData = await response.json();

	if (objData.status) {
		document.querySelector('#id_cliente').value = objData.data.id_cliente;
		document.querySelector('#txtDocumento').value = objData.data.documentoid;
		document.querySelector('#txtComplemento').value =
			objData.data.complementoid;
		document.querySelector('#sltTipoDocumento').value = objData.data.id_tipodocumento;
		document.querySelector('#txtRazonSocial').value = objData.data.razon_social;
		document.querySelector('#txtEmail').value = objData.data.cliente_email;

		$('#modalCliente').modal('show');
	}
}


function fntToggleCliente(id_registro, estadoActual) {
    const isEliminar = (estadoActual == 1);
    const titulo = isEliminar ? '¿Desactivar Cliente?' : '¿Restaurar Cliente?';
    const texto = isEliminar ? 'El cliente no estará activo en el sistema.' : 'El cliente volverá a estar activo en el sistema.';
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
            const response = await fetch(`${base_url}/Clientes/updateStatus/${id_registro}`, {
                method: 'POST'
            });
            const objData = await response.json();

            if (objData.status) {
                Swal.fire(isEliminar ? 'Desactivado' : 'Restaurado', objData.msg, 'success');
                tableClientes.ajax.reload();
            } else {
                Swal.fire('Error', objData.msg, 'error');
            }
        }
    });
}