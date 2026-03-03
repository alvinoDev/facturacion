        <!-- /.content-wrapper -->
        <footer class="main-footer">
            <strong>Copyright &copy; 2026 <a href="#"><?= NOMBRE_EMPRESA ?></a>.</strong>
            Todos los derechos reservados.
            <div class="float-right d-none d-sm-inline-block">
                <b>Version</b> <?= VERSION_APP ?>
            </div>
        </footer>

    </div>
    <!-- ./wrapper -->

    <!-- Base URL -->
    <script>
        const base_url = "<?= base_url(); ?>";
    </script>

    <!-- jQuery -->
    <script src="<?= media(); ?>/plugins/jquery/jquery.min.js"></script>

    <!-- Bootstrap 4 -->
    <script src="<?= media(); ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="<?= media(); ?>/plugins/sweetalert2/sweetalert2.min.js"></script>

    <!-- DataTables  & Plugins -->
    <script src="<?= media(); ?>/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="<?= media(); ?>/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?= media(); ?>/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?= media(); ?>/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="<?= media(); ?>/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="<?= media(); ?>/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="<?= media(); ?>/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="<?= media(); ?>/plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="<?= media(); ?>/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

    <!-- AdminLTE App -->
    <script src="<?= media(); ?>/js/adminlte.js"></script>

    <!-- My Scripts -->
    <script src="<?= media(); ?>/js/functions.js"></script>
    <!-- Script necesarios para formularios para los mudulos del sistema-->
    <script src="<?= media(); ?>/js/scripts/<?= $data['page_functions_js']; ?>"></script>
</body>

</html>