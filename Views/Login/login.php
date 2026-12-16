<!doctype html>
<html lang="es">

<head>

    <!-- Basic -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="<?= $data['meta_keywords']; ?>" />
    <meta name="description" content="<?= $data['meta_description']; ?>">
    <meta name="author" content="<?= $data['meta_author']; ?>">

    <!-- FAVICON -->
    <link rel="icon" type="image/x-icon" href="<?= assets(); ?>/img/favicon.ico" />
    <!-- <link rel="icon" type="image/png" href="<?= assets(); ?>/img/favicon.png" /> -->

    <!-- TITLE -->
    <title><?= $data['title']; ?></title>

    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />


    <!-- Web Fonts  -->

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="<?= assets(); ?>/vendor/bootstrap/css/bootstrap.css" />
    <link rel="stylesheet" href="<?= assets(); ?>/vendor/animate/animate.compat.css">
    <link rel="stylesheet" href="<?= assets(); ?>/vendor/font-awesome/css/all.min.css" />
    <link rel="stylesheet" href="<?= assets(); ?>/vendor/font-awesome/css/sharp-solid.min.css" />
    <link rel="stylesheet" href="<?= assets(); ?>/vendor/boxicons/css/boxicons.min.css" />
    <link rel="stylesheet" href="<?= assets(); ?>/vendor/magnific-popup/magnific-popup.css" />
    <link rel="stylesheet" href="<?= assets(); ?>/vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css" />
    <link rel="stylesheet" href="<?= assets(); ?>/vendor/select2/css/select2.css" />
    <link rel="stylesheet" href="<?= assets(); ?>/vendor/select2-bootstrap-theme/select2-bootstrap.min.css" />

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="<?= assets(); ?>/vendor/hover/hover.css" />
    <link rel="stylesheet" href="<?= assets(); ?>/app/css/select2-style.css" />

    <!-- Theme CSS -->
    <link rel="stylesheet" href="<?= assets(); ?>/css/theme.css?v=<?= version(); ?>" />

    <!-- Skin CSS -->
    <link rel="stylesheet" href="<?= assets(); ?>/css/skins/default.css?v=<?= version(); ?>" />

    <!-- Theme Custom CSS -->
    <link rel="stylesheet" href="<?= assets(); ?>/app/css/custom.css?v=<?= version(); ?>">

    <!-- Head Libs -->
    <script src="<?= assets(); ?>/vendor/modernizr/modernizr.js"></script>

    <?php require_once __DIR__ . '/../../Template/font_family.php'; ?>
    <link rel="stylesheet" href="<?= assets(); ?>/app/css/lfm-modulo.css?v=<?= filemtime(__DIR__ . '/../../Assets/app/css/lfm-modulo.css'); ?>">
    <link rel="stylesheet" href="<?= assets(); ?>/app/css/login.css?v=<?= filemtime(__DIR__ . '/../../Assets/app/css/login.css'); ?>">
</head>

<body class="login-img">

    <?php require_once("Template/loading.php"); ?>

    <main class="content-body lfm-modulo lfm-login" aria-labelledby="login-title">
        <div class="login-shell">
            <section class="lfm-panel">
                <header class="login-header">
                    <img src="<?= assets(); ?>/img/logo_ini.png" height="76" alt="LFM Control de Fluidos">
                    <h1 id="login-title">Iniciar sesi&oacute;n</h1>
                </header>
                <div class="login-fields loading-form-showing">
                    <div class="loading-form">
                        <div class="bounce-loader">
                            <div class="bounce1"></div>
                            <div class="bounce2"></div>
                            <div class="bounce3"></div>
                        </div>
                    </div>

                    <form id="form" class="needs-validation" action="<?= base_url(); ?>/Login/validaAcceso" method="post" novalidate="">

                        <div class="form-group pt-0 mb-0">
                            <label for="email">Usuario</label>
                            <div class="input-group">
                                <input id="email" name="email" type="email" class="form-control" autocomplete="username" maxlength="45" value="<?= htmlspecialchars(is_string($_GET['usuario'] ?? null) ? $_GET['usuario'] : '', ENT_QUOTES, 'UTF-8'); ?>" required />
                                <span class="input-group-text">
                                    <i class="bx bx-user text-4"></i>
                                </span>
                            </div>
                            <div class="invalid-feedback">Ingrese usuario correctamente.</div>
                        </div>

                        <div class="form-group pt-0 mb-0">
                            <label for="pass">Contraseña</label>
                            <div class="input-group position-relative">
                                <input id="pass" name="pass" type="password" class="form-control" autocomplete="current-password" required />
                                <input type="hidden" name="token" value="<?= htmlspecialchars($data['token'], ENT_QUOTES, 'UTF-8'); ?>">
                                <button type="button" class="show-hide-login" aria-controls="pass" aria-label="Mostrar contrase&ntilde;a" hidden>Mostrar</button>
                                <span class="input-group-text">
                                    <i class="bx bx-lock text-4"></i>
                                </span>
                            </div>
                            <div class="invalid-feedback">Debe indicar contraseña.</div>
                        </div>

                        <div class="login-actions">
                            <div class="checkbox-custom checkbox-default">
                                <input id="recordarme" name="recordarme" type="checkbox" value="1" />
                                <label for="recordarme">Recordarme</label>
                            </div>
                            <button type="submit" class="btn btn-primary lfm-btn-action lfm-btn-action--primary">Ingresar</button>
                        </div>
                    </form>
                </div>
            </section>
            <p class="login-copyright">LFM Control de Fluidos &copy; 2024. Todos los derechos reservados.</p>
        </div>
    </main>

    <!-- Modals -->
    <?php require_once("Template/Modals/modalAlertas.php"); ?>

    <!-- Constantes -->
    <script>
        const base_url = "<?= base_url(); ?>";
        const assets = "<?= assets(); ?>";
    </script>


    <!-- Vendor -->

    <script src="<?= assets(); ?>/vendor/jquery/jquery.js"></script>
    <script src="<?= assets(); ?>/vendor/jquery-browser-mobile/jquery.browser.mobile.js"></script>
    <script src="<?= assets(); ?>/vendor/popper/umd/popper.min.js"></script>
    <script src="<?= assets(); ?>/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= assets(); ?>/vendor/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
    <script src="<?= assets(); ?>/vendor/common/common.js"></script>
    <script src="<?= assets(); ?>/vendor/nanoscroller/nanoscroller.js"></script>
    <script src="<?= assets(); ?>/vendor/magnific-popup/jquery.magnific-popup.js"></script>
    <script src="<?= assets(); ?>/vendor/jquery-placeholder/jquery.placeholder.js"></script>

    <!-- Specific Page Vendor -->
    <!-- <script src="<?= assets(); ?>/vendor/jquery-validation/jquery.validate.js"></script> -->
    <script src="<?= assets(); ?>/vendor/select2/js/select2.js"></script>
    <script src="<?= assets(); ?>/vendor/select2/js/i18n/es.js"></script>
    <script src="<?= assets(); ?>/vendor/jquery-appear/jquery.appear.js"></script>

    <!-- Theme Base, Components and Settings -->
    <script src="<?= assets(); ?>/js/theme.js?v=<?= version(); ?>"></script>

    <!-- Theme Initialization Files -->
    <script src="<?= assets(); ?>/js/theme.init.js?v=<?= version(); ?>"></script>

    <!-- Theme Custom -->
    <script src="<?= assets(); ?>/js/custom.js?v=<?= version(); ?>"></script>

    <!-- Custom -->
    <script src="<?= assets(); ?>/app/js/animate.js?v=<?= version(); ?>"></script>
    <script src="<?= assets(); ?>/app/js/alertas.js?v=<?= version(); ?>"></script>
    <!-- Invalidar caché del flujo de acceso sin modificar la versión global del portal. -->
    <script src="<?= assets(); ?>/app/js/<?= $data['page_functions_js']; ?>?v=<?= version(); ?>.<?= filemtime(__DIR__ . '/../../Assets/app/js/login.js'); ?>"></script>

</body>

</html>
