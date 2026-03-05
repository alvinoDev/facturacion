<?php
    headerAdmin($data);
    getModal("modalVentas", $data);
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row m-2">
                <div class="col-sm-6">
                    <h1><?= $data['page_title'];?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url(); ?>/dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item active"><?= $data['page_name'];?></li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content px-4">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary card-outline">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group input-group-sm">
                                            <label for="txtFactura">NRO. FACTURA</label>
                                            <input type="text" class="form-control form-control-border border-width-2" id="txtFactura" placeholder="000001">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group input-group-sm">
                                            <label for="txtActEconomica">ACT. ECONOMICA</label>
                                            <input type="text" class="form-control form-control-border border-width-2" id="txtActEconomica" name="txtActEconomica">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="txtDocumento">CI/NIT</label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" class="form-control form-control-border border-width-2" id="txtDocumento" name="txtDocumento">
                                                <div class="input-group-append">
                                                    <button type="button" id="btnBuscarCliente" class="btn btn-outline-secondary hover:btn-info btn-flat">
                                                        <i class="fas fa-search"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="form-group input-group-sm">
                                            <label for="txtRazonSocial">RAZON SOCIAL</label>
                                            <input type="hidden" name="id_cliente" id="id_cliente">
                                            <input type="text" class="form-control form-control-border border-width-2" id="txtRazonSocial" name="txtRazonSocial">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group input-group-sm">
                                            <label for="txtCorreo">CORREO ELECTRONICO</label>
                                            <input type="text" class="form-control form-control-border border-width-2" id="txtCorreo" name="txtCorreo" placeholder="tucorreo@dominio">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 pl-4">
                                <div class="row bg-light" style="border-radius: 8px;">
                                    <div class="col-12">
                                        <div class="input-group input-group-sm mt-2 mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text rounded-0">
                                                    <b>Sub Total</b>
                                                </span>
                                            </div>
                                            <input type="number" step="0.01" min="0" name="numSubTotal" id="numSubTotal" class="form-control rounded-0" placeholder="00.00">
                                        </div>
                                        <div class="input-group input-group-sm mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text rounded-0">
                                                    <b>Desc. adi.</b>
                                                </span>
                                            </div>
                                            <input type="number" step="0.01" min="0" name="numDescuentoAdicional" id="numDescuentoAdicional" class="form-control rounded-0" placeholder="00.00">
                                        </div>
                                        <div class="card bg-light mb-0 shadow-none">
                                            <div class="card-body p-2 d-flex justify-content-between align-items-center">
                                                <span class="text-black h5 mb-0">
                                                    <b>TOTAL</b>
                                                </span>
                                                <div class="d-flex align-items-center">
                                                    <input type="number" id="numTotal" 
                                                        style="background: transparent; border: none; color: #28a745; font-size: 2rem; font-weight: bold; width: 180px; text-align: right;" 
                                                        readonly value="0.00">
                                                </div>
                                            </div>
                                        </div>
                                        <!-- <div class="input-group mb-2">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text rounded-0">
                                                    <b>TOTAL</b>
                                                </span>
                                            </div>
                                            <input type="number" step="0.01" min="0" name="numTotal" id="numTotal" class="form-control rounded-0" placeholder="00.00">
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card card-secondary card-outline">
                    <div class="card-header">
                        <h2 class="card-title"><b>AGREGAR PRODUCTO</b></h2>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="txtCodigoproducto">Cod. producto</label>
                                    <div class="input-group input-group-sm">
                                        <input type="hidden" id="idProductoBuscar" name="idProductoBuscar" value="">
                                        <input type="text" class="form-control form-control-border border-width-2" id="txtCodigoproducto" name="txtCodigoproducto" placeholder="PROD-100">
                                        <div class="input-group-append">
                                            <button type="button" id="btnBuscarProducto" class="btn btn-outline-secondary hover:btn-info btn-flat">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group input-group-sm">
                                    <label for="txtProducto">Producto</label>
                                    <input type="text" class="form-control form-control-border border-width-2" id="txtProducto" name="txtProducto" placeholder="Yogurt 1kg">
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group input-group-sm">
                                    <label for="numPrecio">Precio</label>
                                    <input type="number" step="0.01" min="0" class="form-control form-control-border border-width-2" id="numPrecio" name="numPrecio" placeholder="00.00">
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group input-group-sm">
                                    <label for="numCantidad">Cantidad</label>
                                    <input type="number" step="0.01" min="1" class="form-control form-control-border border-width-2" id="numCantidad" name="numCantidad" placeholder="1">
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group input-group-sm">
                                    <label for="numDescuento">Desc.</label>
                                    <input type="number" step="0.01" min="0" class="form-control form-control-border border-width-2" id="numDescuento" name="numDescuento" placeholder="00.00">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group input-group-sm">
                                    <label for="numSubtotal">Sub. Total</label>
                                    <input type="number" step="0.01" min="0" class="form-control form-control-border border-width-2" id="numSubtotal" name="numSubtotal" placeholder="00.00">
                                </div>
                            </div>
                            <div class="col-md-1 text-center align-self-center">
                                <button type="button" id="btnAgregarProductoDetalleVenta" class="btn btn-info btn-flat">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 table-responsive">
                                <table class="table table-sm table-striped" id="detalle_venta">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Cod. producto</th>
                                            <th>Producto</th>
                                            <th>Precio</th>
                                            <th>Cantidad</th>
                                            <th>Descuento</th>
                                            <th>Subtotal</th>
                                            <th>Remove</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row no-print">
                            <div class="col-12">
                                <button type="button" class="btn btn-lg bg-success btn-flat float-right" onclick="guardarVenta()">
                                    <i class="fas fa-save"></i> GUARDAR VENTA
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php footerAdmin($data);?>
