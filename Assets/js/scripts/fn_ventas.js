let detalleVenta = []; // Nuestro "carrito"

document.addEventListener('DOMContentLoaded', function () {
	/* ================ BUSCAR CLIENTE =============== */
	const btnBuscar = document.querySelector('#btnBuscarCliente');
	const txtDoc = document.querySelector('#txtDocumento');

	// Buscar al hacer click
	btnBuscar.addEventListener('click', function () {
		fntBuscarCliente();
	});

	// Buscar al presionar Enter
	txtDoc.addEventListener('keyup', function (e) {
		if (e.keyCode === 13) {
			fntBuscarCliente();
		}
	});

	/* ================ AGREGAR PRODUCTO =============== */
	const btnBuscarProd = document.querySelector('#btnBuscarProducto');
	const txtCodProd = document.querySelector('#txtCodigoproducto');

	// Click en la lupa
	btnBuscarProd.addEventListener('click', function () {
		fntBuscarProducto();
	});

	// Enter en el input
	txtCodProd.addEventListener('keyup', function (e) {
		if (e.keyCode === 13) {
			fntBuscarProducto();
		}
	});

	// EVENTO PARA AGREGAR A LA TABLA (BOTÓN PLUS)
	const btnAdd = document.querySelector('#btnAgregarProducto');
	if (btnAdd) {
		btnAdd.addEventListener('click', function () {
			agregarItem();
		});
	}

	// CÁLCULOS DINÁMICOS
	const inputsCalculo = ['numPrecio', 'numCantidad', 'numDescuento'];
	inputsCalculo.forEach((id) => {
		document.getElementById(id).addEventListener('input', calcularSubtotalItem);
	});

	// Actualizar total cuando se escriba en el descuento adicional
	document
		.querySelector('#numDescuentoAdicional')
		.addEventListener('input', function () {
			calcularTotalesFinales();
		});

	/* ======== AGREGAR PRODUCTO EN DETALLEVENTA ======== */
	document
		.querySelector('#btnAgregarProductoDetalleVenta')
		.addEventListener('click', function () {
			agregarItem();
		});
});

/* ================= BUSCAR CLIENTE ================= */
async function fntBuscarCliente() {
	let dni = document.querySelector('#txtDocumento').value;
	if (dni == '') {
		Swal.fire('Atención', 'Escriba el CI/NIT del cliente', 'warning');
		return;
	}

	try {
		const resp = await fetch(base_url + '/Ventas/buscarCliente/' + dni);
		const objData = await resp.json();

		if (objData.status) {
			document.querySelector('#id_cliente').value = objData.data.id_cliente; // Input oculto
			document.querySelector('#txtRazonSocial').value =
				objData.data.razon_social;
			document.querySelector('#txtCorreo').value = objData.data.cliente_email;

			// Si tienes un campo para el complemento
			if (document.querySelector('#txtComplemento')) {
				document.querySelector('#txtComplemento').value =
					objData.data.complementoid;
			}

			Swal.fire({
				icon: 'success',
				title: 'Cliente encontrado',
				showConfirmButton: false,
				timer: 1000,
			});
		} else {
			Swal.fire('No encontrado', objData.msg, 'error');
			// Limpiamos campos si no existe
			document.querySelector('#id_cliente').value = '';
			document.querySelector('#txtRazonSocial').value = '';
			document.querySelector('#txtCorreo').value = '';
		}
	} catch (error) {
		console.error('Error en la búsqueda:', error);
	}
}

/* ===== #1: LÓGICA DE BÚSQUEDA Y CÁLCULO PREVIO ==== */

async function fntBuscarProducto() {
	let cod = document.querySelector('#txtCodigoproducto').value;
	if (cod == '') {
		Swal.fire('Atención', 'Ingrese un código de producto', 'warning');
		return;
	}

	try {
		const resp = await fetch(base_url + '/Ventas/buscarProducto/' + cod);
		const objData = await resp.json();

		if (objData.status) {
			const producto = objData.data;

			document.querySelector('#idProductoBuscar').value =
				objData.data.id_producto;
			document.querySelector('#txtProducto').value =
				objData.data.nombre_producto;
			document.querySelector('#numPrecio').value = parseFloat(producto.precio_venta).toFixed(2);

			document.querySelector('#numCantidad').value = 1;
			document.querySelector('#numDescuento').value = 0;

			calcularSubtotalItem();

			setTimeout(() => {
				document.querySelector('#numCantidad').focus();
				document.querySelector('#numCantidad').select(); // Selecciona el '1' para sobreescribir rápido
			}, 100);
		} else {
			Swal.fire('Error', 'Producto no encontrado', 'error');
		}
	} catch (error) {
		console.error('Error en la petición:', error);
	}
}

function calcularSubtotalItem() {
	let precio = parseFloat(document.getElementById('numPrecio').value) || 0;
	let cant = parseFloat(document.getElementById('numCantidad').value) || 0;
	let desc = parseFloat(document.getElementById('numDescuento').value) || 0;

	let subtotal = precio * cant - desc;
	document.getElementById('numSubtotal').value = subtotal.toFixed(2);
}

/* ============== #2: TABLA DE DETALLE ============== */

function agregarItem() {
	let idProd = document.querySelector('#idProductoBuscar').value;
	let codigo = document.getElementById('txtCodigoproducto').value;
	let nombre = document.getElementById('txtProducto').value;
	let precio = parseFloat(document.getElementById('numPrecio').value);
	let cantidad = parseFloat(document.getElementById('numCantidad').value);
	let desc = parseFloat(document.getElementById('numDescuento').value);
	let subtotal = parseFloat(document.getElementById('numSubtotal').value);

	if (idProd == '' || nombre == '' || cantidad <= 0) {
		Swal.fire(
			'Atención',
			'Seleccione un producto y una cantidad válida',
			'warning',
		);
		return;
	}

	// Verificar si el producto ya existe en el detalle para sumar cantidad en lugar de repetir fila
	const existe = detalleVenta.find((item) => item.id_producto === idProd);

	// Agregar al array
	if (existe) {
		existe.cantidad += cantidad;
		existe.descuento += desc;
		existe.subtotal = existe.precio * existe.cantidad - existe.descuento;
	} else {
		// Agregar nuevo objeto al array
		detalleVenta.push({
			id_producto: idProd,
			codigo: codigo,
			nombre: nombre,
			precio: precio,
			cantidad: cantidad,
			descuento: desc,
			subtotal: subtotal,
		});
	}

	renderTabla();
	limpiarSeccionUno();
}

function renderTabla() {
	let rows = '';
	detalleVenta.forEach((item, index) => {
		rows += `
            <tr>
                <td>${index + 1}</td>
                <td>${item.codigo}</td>
                <td>${item.nombre}</td>
                <td>${item.precio.toFixed(2)}</td>
                <td>${item.cantidad}</td>
                <td>${item.descuento.toFixed(2)}</td>
                <td>${item.subtotal.toFixed(2)}</td>
                <td class="text-center">
                    <button type="button" class="btn btn-xs btn-outline-danger btn-flat px-4" onclick="eliminarItem(${index})">
                        <i class="fas fa-times"></i>
                    </button>
                </td>
            </tr>`;
	});

	document.querySelector('#detalle_venta tbody').innerHTML = rows;
	calcularTotalesFinales(); // Esta función actualiza la SECCION #3
}

function eliminarItem(index) {
	detalleVenta.splice(index, 1);
	renderTabla();
}

/* =============== #3: TOTALES FINALES ============== */

function calcularTotalesFinales() {
	let subtotalGeneral = 0;

	// Si el carrito está vacío, reseteamos el descuento adicional
    if (detalleVenta.length === 0) {
        document.querySelector("#numDescuentoAdicional").value = ""; 
    }

	detalleVenta.forEach((item) => {
		subtotalGeneral += item.subtotal;
	});

	let descAdicional = parseFloat(
		document.querySelector('#numDescuentoAdicional').value,
	);
	if (isNaN(descAdicional)) descAdicional = 0;
	const totalFinal = subtotalGeneral - descAdicional;

	document.querySelector('#numSubTotal').value = subtotalGeneral.toFixed(2);
	document.querySelector('#numTotal').value = totalFinal.toFixed(2);
}

function limpiarSeccionUno() {
	document.getElementById('txtCodigoproducto').value = '';
	document.getElementById('txtProducto').value = '';
	document.getElementById('numPrecio').value = '';
	document.getElementById('numCantidad').value = '';
	document.getElementById('numDescuento').value = '';
	document.getElementById('numSubtotal').value = '';
	document.getElementById('txtCodigoproducto').focus();
}

/* ================== GUARDAR VENTA ================= */
async function guardarVenta() {
	let idCliente = document.querySelector('#id_cliente').value;

	if (idCliente == '' || detalleVenta.length == 0) {
		Swal.fire(
			'Atención',
			'Debe seleccionar un cliente y agregar productos',
			'warning',
		);
		return;
	}

	let datos = new FormData();
	datos.append('id_cliente', idCliente);
	datos.append('detalle', JSON.stringify(detalleVenta));
	datos.append('sub_total', document.getElementById('numSubTotal').value);
	datos.append('descuento_adicional', document.getElementById('numDescuentoAdicional').value);
	datos.append('total_venta', document.getElementById('numTotal').value);

	for (let [clave, valor] of datos.entries()) {
		console.log(clave + ': ' + valor);
	}
	
	return;
	
	const resp = await fetch(base_url + '/Ventas/procesarVenta', {
		method: 'POST',
		body: datos,
	});

	const objData = await resp.json();
	if (objData.status) {
		Swal.fire('Venta Guardada', objData.msg, 'success').then(() => {
			location.reload(); // O redirigir al ticket
		});
	}
}
