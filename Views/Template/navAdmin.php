<!-- Main Sidebar Container | sidebar-dark-primary | text-purple-->
<aside class="main-sidebar sidebar-dark-purple elevation-4">
    <!-- Brand Logo -->
    <a href="<?= base_url(); ?>/login" class="brand-link">
        <img src="<?= media(); ?>/img/logo.png" alt="FACTU.BO" class="brand-image">
        <span class="brand-text font-weight-light"><b>FACTU.BO</b></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item menu-open">
                    <a href="<?= base_url(); ?>/dashboard" class="nav-link active">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url(); ?>/usuarios" class="nav-link">
                        <i class="fas fa-user nav-icon"></i>
                        <p>Usuarios</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url(); ?>/clientes" class="nav-link">
                        <i class="fas fa-users nav-icon"></i>
                        <p>Clientes</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url(); ?>/cajas" class="nav-link">
                        <i class="fas fa-cash-register nav-icon"></i>
                        <p>Cajas</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url(); ?>/categorias" class="nav-link">
                        <i class="fas fa-tags nav-icon"></i>
                        <p>Categorias</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url(); ?>/ventas/registrar" class="nav-link">
                        <i class="nav-icon fas fa-dollar-sign"></i>
                        <p>Venta de servicio</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-cash-register"></i>
                        <p>
                            Caja
                            <i class="fas fa-angle-left right"></i>
                            <span class="badge badge-info right">3 </span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url(); ?>/cajas" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Apertura y Cierre</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url(); ?>/gastos" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Gastos</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url(); ?>/convenios" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Convenios</p>
                            </a>
                        </li>
                    </ul>
                </li>
                
                <li class="nav-item">
                    <a href="<?= base_url(); ?>/ventas" class="nav-link">
                        <i class="nav-icon fas fa-list"></i>
                        <p>Ventas</p>
                    </a>
                </li>

                <!--Seguir desde el recurso 89 Para seguir configurando los roles-->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-user"></i>
                        <p>
                            Usuarios
                            <i class="fas fa-angle-left right"></i>
                            <span class="badge badge-info right">2 </span>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url(); ?>/usuarios" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Usuarios</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?= base_url(); ?>/roles" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Roles</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url(); ?>/login/logout" class="nav-link bg-info active">
                    <i class="nav-icon fas fa-power-off"></i>
                        <p>Cerrar Sesión</p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->

    </div>
    <!-- /.sidebar -->
</aside>