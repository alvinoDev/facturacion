<div class="modal fade" id="modalProducto" role="dialog">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header headerRegister">
                <h4 class="modal-title" id="titleModal">Registrar nueva informacion</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form role="formulario" id="formProducto" name="formProducto">
                <input type="hidden" id="id_producto" name="id_producto" value="">

                <div class="modal-body">
                    <p class="text-primary">Los campos con <b class="text-danger">(*)</b> son obligatorios.</p>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="txtNombre">Nombre del Producto <b class="text-danger">(*)</b> </label> 
                                <input type="text" name="txtNombre" id="txtNombre" class="form-control" placeholder="Ingrese el nombre del producto..." required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="txtCodigo">Codigo de Producto <b class="text-danger">(*)</b> </label> 
                                <input type="text" name="txtCodigo" id="txtCodigo" class="form-control" placeholder="PROD-100" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="numCantidad">Cantidad <b class="text-danger">(*)</b> </label> 
                                <input type="number" min="1" step="0.1" name="numCantidad" id="numCantidad" class="form-control" placeholder="100" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="numCosto">Costo de Producto <b class="text-danger">(*)</b> </label> 
                                <input type="number" step="0.01" min="0" name="numCosto" id="numCosto" class="form-control" placeholder="100.00" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="numPrecio">Precio de Venta <b class="text-danger">(*)</b> </label> 
                                <input type="number" step="0.01" min="0" name="numPrecio" id="numPrecio" class="form-control" placeholder="150.00" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="listMedida">Medida <b class="text-danger">(*)</b></label>
                                <select class="form-control" id="listMedida" name="listMedida" required></select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="listCategoria">Categoria <b class="text-danger">(*)</b></label>
                                <select class="form-control" id="listCategoria" name="listCategoria" required></select>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="submit" id="btnActionForm" class="btn btn-primary"><span id="btnText">Guardar</span></button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
