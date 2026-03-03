let tableCajas;

document.addEventListener('DOMContentLoaded', function () {
	// 1. Inicializar DataTable de Cajas
	tableCajas = $('#tableCajas').DataTable({
		aProcessing: true,
		aServerSide: false,
		ajax: {
			url: base_url + '/Cajas/getCajas',
			dataSrc: '',
		},
		columns: [{ data: 'id_caja' }, { data: 'caja' }, { data: 'caja_estado' }, { data: 'options' }],
        columnDefs: [{ className: 'text-center', targets: [2] }],
		responsive: true,
		lengthChange: true,
		autoWidth: false,
		bDestroy: true,
		iDisplayLength: 10,
		language: language_datatable_es,
	});

	// 2. Guardar o Actualizar Caja
	const formCaja = document.querySelector('#formCaja');
	formCaja.onsubmit = async (e) => {
		e.preventDefault();

		const response = await sendData(
			'/Cajas/setCaja',
			new FormData(formCaja),
			e.submitter,
		);

		if (response.status) {
			$('#modalCaja').modal('hide');
			formCaja.reset();
			Swal.fire('Cajas', response.msg, 'success');
			tableCajas.ajax.reload();
		} else {
			Swal.fire('Error', response.msg, 'error');
		}
	};
});

function openModal() {
	document.querySelector('#id_caja').value = '';
	document.querySelector('#titleModal').innerHTML = 'Nueva Caja';
	document.querySelector('#btnText').innerHTML = 'Guardar';
	document.querySelector('#formCaja').reset();
	$('#modalCaja').modal('show');
}

async function fntEditCaja(id_caja) {
	document.querySelector('#titleModal').innerHTML = 'Actualizar Caja';
	document.querySelector('#btnText').innerHTML = 'Actualizar';

	const response = await fetch(base_url + '/Cajas/getCaja/' + id_caja);
	const objData = await response.json();

	if (objData.status) {
		document.querySelector('#id_caja').value = objData.data.id_caja;
		document.querySelector('#txtCaja').value = objData.data.caja;
		$('#modalCaja').modal('show');
	}
}

function fntToggleCaja(id_registro, estadoActual) {
	const isEliminar = estadoActual == 1;
	const titulo = isEliminar ? '¿Desactivar Caja?' : '¿Restaurar Caja?';
	const texto = isEliminar
		? 'La caja no estará activo en el sistema.'
		: 'La caja volverá a estar activo en el sistema.';
	const confirmBtnText = isEliminar ? 'Sí, desactivar' : 'Sí, restaurar';

	Swal.fire({
		title: titulo,
		text: texto,
		icon: isEliminar ? 'warning' : 'info',
		showCancelButton: true,
		confirmButtonColor: isEliminar ? '#d33' : '#28a745',
		cancelButtonColor: '#3085d6',
		confirmButtonText: confirmBtnText,
		cancelButtonText: 'Cancelar',
	}).then(async (result) => {
		if (result.isConfirmed) {
			// Cambiamos la URL al nuevo método unificado
			const response = await fetch(
				`${base_url}/Cajas/updateStatus/${id_registro}`,
				{
					method: 'POST',
				},
			);
			const objData = await response.json();

			if (objData.status) {
				Swal.fire(
					isEliminar ? 'Desactivado' : 'Restaurado',
					objData.msg,
					'success',
				);
				tableCajas.ajax.reload();
			} else {
				Swal.fire('Error', objData.msg, 'error');
			}
		}
	});
}
