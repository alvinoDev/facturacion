let tableProductos;

document.addEventListener('DOMContentLoaded', function () {
	// Inicializar DataTable
	tableProductos = $('#tableProductos').DataTable({
		aProcessing: true,
		aServerSide: false, // Cambiar a true si tienes miles de registros
		ajax: {
			url: base_url + '/Productos/getProductos',
			dataSrc: '',
		},
		columns: [
			{ data: 'id_producto' },
			{ data: 'codigo' },
			{ data: 'nombre_producto' },
			{ data: 'costo_compra' },
			{ data: 'precio_venta' },
			{ data: 'cantidad' },
			{ data: 'descripcion_medida' },
			{ data: 'nombre_categoria' },
			{ data: 'producto_estado' },
			{ data: 'options' },
		],
		columnDefs: [{ className: 'text-center', targets: [8] }],
		responsive: true,
		lengthChange: true,
		autoWidth: false,
		bDestroy: true,
		iDisplayLength: 10,
		language: language_datatable_es,
		order: [[0, 'desc']],
	});

	// CREAR USUARIO: Enviamos datos del formulario
	const formProducto = document.querySelector('#formProducto');
	formProducto.onsubmit = async (e) => {
		e.preventDefault();

		// Validación centralizada que creamos antes
		const errors = validateForm(formProducto);
		if (errors) return displayErrors(errors);

		const response = await sendData(
			'/Productos/setProducto',
			new FormData(formProducto),
			e.submitter,
		);

		if (response.status) {
			$('#modalProducto').modal('hide');
			formProducto.reset();
			Swal.fire('Productos', response.msg, 'success');
			tableProductos.ajax.reload(); // Recarga la tabla sin refrescar página
		} else {
			Swal.fire('Error', response.msg, 'error');
		}
	};

	// FUNCIONES ADICIONALES
	fntCategorias();
	fntMedidas();
});

async function fntCategorias() {
	const resp = await fetch(base_url + '/Productos/getSelectCategorias');
	document.querySelector('#listCategoria').innerHTML = await resp.text();
}

async function fntMedidas() {
	const resp = await fetch(base_url + '/Productos/getSelectMedidas');
	document.querySelector('#listMedida').innerHTML = await resp.text();
}

function openModal() {
	clearErrors();
	document.querySelector('#id_producto').value = '';
	document.querySelector('#titleModal').innerHTML = 'Nuevo Producto';
	document.querySelector('#btnText').innerHTML = 'Guardar';
	document.querySelector('#formProducto').reset();

	$('#modalProducto').modal('show');
}

// EDITAR USUARIO: Carga los datos en el modal
async function fntEditProducto(id_producto) {
	clearErrors();
	document.querySelector('#titleModal').innerHTML = 'Actualizar Producto';
	document
		.querySelector('#btnActionForm')
		.classList.replace('btn-primary', 'btn-info');
	document.querySelector('#btnText').innerHTML = 'Actualizar';

	const response = await fetch(base_url + '/Productos/getProducto/' + id_producto);
	const objData = await response.json();

	if (objData.status) {
		document.querySelector('#id_producto').value = objData.data.id_producto;
		document.querySelector('#txtNombre').value = objData.data.nombre_producto;
		document.querySelector('#txtCodigo').value = objData.data.codigo;
		document.querySelector('#numCantidad').value = objData.data.cantidad;
		document.querySelector('#numCosto').value = objData.data.costo_compra;
		document.querySelector('#numPrecio').value = objData.data.precio_venta;
		document.querySelector('#listCategoria').value = objData.data.id_categoria;
		document.querySelector('#listMedida').value = objData.data.id_medida;
		$('#modalProducto').modal('show');
	} else {
		Swal.fire('Error', objData.msg, 'error');
	}
}

function fntToggleProducto(id_producto, estadoActual) {
	const isEliminar = estadoActual == 1;
	const titulo = isEliminar ? '¿Desactivar Producto?' : '¿Restaurar Producto?';
	const texto = isEliminar
		? 'El producto estará desactivado en el sistema.'
		: 'El producto volverá a estar activo en el sistema.';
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
				`${base_url}/Productos/updateStatus/${id_producto}`,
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
				tableProductos.ajax.reload();
			} else {
				Swal.fire('Error', objData.msg, 'error');
			}
		}
	});
}
