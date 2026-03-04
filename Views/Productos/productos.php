<?php
    headerAdmin($data);
    getModal("modalProductos", $data);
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
        <!-- Default box -->
        <div class="card card-primary card-outline">
            <div class="card-header">
                <button type="button" class="btn btn-primary" onclick="openModal();"><i class="fa fa-plus"></i> Nuevo Producto</button>
            </div>
            <div class="card-body">
                <table id="tableProductos" class="table table-bordered table-hover table-striped">
                    <thead>
                        <tr>
                            <th style="width:10px">#</th>
                            <th>Codigo</th>
                            <th>Nombre Producto</th>
                            <th>Costo Compra</th>
                            <th>Precio Venta</th>
                            <th>Cantidad</th>
                            <th>Medida</th>
                            <th>Categoria</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
        <!-- /.card -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php footerAdmin($data);?>
