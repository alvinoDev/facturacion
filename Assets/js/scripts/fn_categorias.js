let tableCategorias;

document.addEventListener('DOMContentLoaded', function () {
    // 1. Inicializar DataTable de Categorías
    tableCategorias = $('#tableCategorias').DataTable({
        "aProcessing": true,
        "aServerSide": false,
        "ajax": {
            "url": base_url + '/Categorias/getCategorias',
            "dataSrc": ""
        },
        "columns": [
            { "data": "id_categoria" },
            { "data": "nombre_categoria" },
            { "data": "codigoProducto" },
            { "data": "categoria_estado" },
            { "data": "options" }
        ],
        "responsive": true,
        "bDestroy": true,
        "iDisplayLength": 10,
        "order": [[0, "desc"]],
        "language": language_datatable_es
    });

    // 2. Guardar o Actualizar Categoría
    const formCategoria = document.querySelector("#formCategoria");
    formCategoria.onsubmit = async (e) => {
        e.preventDefault();

        const response = await sendData(
            '/Categorias/setCategoria',
            new FormData(formCategoria),
            e.submitter
        );

        if (response.status) {
            $('#modalCategoria').modal('hide');
            formCategoria.reset();
            Swal.fire("Categorías", response.msg, "success");
            tableCategorias.ajax.reload();
        } else {
            Swal.fire("Error", response.msg, "error");
        }
    };
});

function openModal() {
    document.querySelector('#id_categoria').value = "";
    document.querySelector('#titleModal').innerHTML = "Nueva Categoría";
    document.querySelector('#btnText').innerHTML = "Guardar";
    document.querySelector('#formCategoria').reset();
    $('#modalCategoria').modal('show');
}

async function fntEditCategoria(id_categoria) {
    document.querySelector('#titleModal').innerHTML = "Actualizar Categoría";
    document.querySelector('#btnText').innerHTML = "Actualizar";

    const response = await fetch(base_url + '/Categorias/getCategoria/' + id_categoria);
    const objData = await response.json();

    if (objData.status) {
        document.querySelector("#id_categoria").value = objData.data.id_categoria;
        document.querySelector("#txtNombre").value = objData.data.nombre_categoria;
        document.querySelector("#txtCodigo").value = objData.data.codigoProducto;
        $('#modalCategoria').modal('show');
    }
}


function fntToggleCategoria(id_registro, estadoActual) {
	const isEliminar = estadoActual == 1;
	const titulo = isEliminar ? '¿Desactivar Categoría?' : '¿Restaurar Categoría?';
	const texto = isEliminar
		? 'La categoría no estará activa en el sistema.'
		: 'La categoría volverá a estar activa en el sistema.';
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
				`${base_url}/Categorias/updateStatus/${id_registro}`,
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
				tableCategorias.ajax.reload();
			} else {
				Swal.fire('Error', objData.msg, 'error');
			}
		}
	});
}
