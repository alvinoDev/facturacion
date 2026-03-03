let tableMedidas;

document.addEventListener('DOMContentLoaded', function () {
	// 1. Inicializar DataTable de Medidas
	tableMedidas = $('#tableMedidas').DataTable({
		aProcessing: true,
		aServerSide: false,
		ajax: {
			url: base_url + '/Medidas/getMedidas',
			dataSrc: '',
		},
		columns: [
			{ data: 'id_medida' },
			{ data: 'descripcion_medida' },
			{ data: 'descripcion_corta' },
            { data: 'codigoMedida' },
			{ data: 'medida_estado' },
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

	// 2. Guardar o Actualizar Medida
	const formMedida = document.querySelector('#formMedida');
	formMedida.onsubmit = async (e) => {
		e.preventDefault();

		const response = await sendData(
			'/Medidas/setMedida',
			new FormData(formMedida),
			e.submitter,
		);

		if (response.status) {
			$('#modalMedida').modal('hide');
			formMedida.reset();
			Swal.fire('Medidas', response.msg, 'success');
			tableMedidas.ajax.reload();
		} else {
			Swal.fire('Error', response.msg, 'error');
		}
	};
});

function openModal() {
	document.querySelector('#id_medida').value = '';
	document.querySelector('#titleModal').innerHTML = 'Nueva Medida';
	document.querySelector('#btnText').innerHTML = 'Guardar';
	document.querySelector('#formMedida').reset();
	$('#modalMedida').modal('show');
}

async function fntEditMedida(id_medidas) {
	document.querySelector('#titleModal').innerHTML = 'Actualizar Medida';
	document.querySelector('#btnText').innerHTML = 'Actualizar';

	const response = await fetch(
		base_url + '/Medidas/getMedida/' + id_medidas,
	);
	const objData = await response.json();

	if (objData.status) {
		document.querySelector('#id_medida').value = objData.data.id_medida;
		document.querySelector('#txtMedida').value = objData.data.descripcion_medida;
		document.querySelector('#txtAbreviatura').value = objData.data.descripcion_corta;
		document.querySelector('#txtCodigo').value = objData.data.codigoMedida;
		$('#modalMedida').modal('show');
	}
}

function fntToggleMedida(id_registro, estadoActual) {
	const isEliminar = estadoActual == 1;
	const titulo = isEliminar
		? '¿Desactivar Medida?'
		: '¿Restaurar Medida?';
	const texto = isEliminar
		? 'La medida no estará activa en el sistema.'
		: 'La medida volverá a estar activa en el sistema.';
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
				`${base_url}/Medidas/updateStatus/${id_registro}`,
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
				tableMedidas.ajax.reload();
			} else {
				Swal.fire('Error', objData.msg, 'error');
			}
		}
	});
}
