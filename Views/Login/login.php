<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-UA-Compatible" content="IE-edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="DENTIMAGEN 3D">
    <link rel="shortcut icon" href="<?= media(); ?>/img/logo.png" />
    <title><?= $data['page_tag']; ?></title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= media(); ?>/plugins/fontawesome-free/css/all.min.css">

    <!-- Theme style -->
    <link rel="stylesheet" href="<?= media(); ?>/css/adminlte.css">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="<?= media(); ?>/plugins/sweetalert2/sweetalert2.min.css">

    <style>
    .login {
        min-height: 100vh;
    }

    .bg-image {
        background-image: url('https://images.pexels.com/photos/8296978/pexels-photo-8296978.jpeg');
        background-size: cover;
        background-position: center;
    }
    </style>
</head>

<body>
    <div class="container-fluid ps-md-0">
        <div class="row g-0">
            <div class="d-none d-md-flex col-md-6 col-lg-7 bg-image"></div>
            <div class="col-md-6 col-lg-5">
                <div class="login d-flex align-items-center py-5">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-8 col-lg-7 mx-auto">
                                <div>
                                    <div class="card-header text-center">
                                        <a href="<?= base_url(); ?>" class="h2"><b>FACTU.BO</b></a>
                                    </div>
                                    <div class="card-body">
                                        <p class="login-box-msg">Inicie la sesión para empezar a trabajar</p>

                                        <form action="" name="form_authentication" id="form_authentication" method="post">
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="txt_nick" id="txt_nick" placeholder="Nombre de Usuario..." required>
                                                <div class="input-group-append">
                                                    <div class="input-group-text">
                                                        <span class="fas fa-user"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="input-group mb-3">
                                                <input type="password" class="form-control" name="txt_clave" id="txt_clave" placeholder="Introduzca su contraseña..." required>
                                                <div class="input-group-append">
                                                    <div class="input-group-text">
                                                        <span class="fas fa-lock"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row row mt-5">
                                                <div class="col-12">
                                                    <button type="submit" class="btn btn-primary btn-block">
                                                        Iniciar Sesión
                                                    </button>
                                                </div>
                                                <!-- /.col -->
                                            </div>
                                        </form>

                                        <p class="mb-1 mt-2">
                                            <a href="<?= base_url(); ?>/login/reset">Olvidé mi contraseña</a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Base URL -->
    <script>
        const base_url = "<?= base_url(); ?>";
    </script>

    <!-- jQuery -->
    <script src="<?= media(); ?>/plugins/jquery/jquery.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="<?= media(); ?>/plugins/sweetalert2/sweetalert2.min.js"></script>

    <!-- AdminLTE App -->
    <script src="<?= media(); ?>/js/adminlte.js"></script>

    <!-- My Scripts -->
    <script src="<?= media(); ?>/js/functions.js"></script>
    <script src="<?= media(); ?>/js/scripts/<?= $data['page_functions_js']; ?>"></script>

</body>

</html>