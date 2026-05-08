<?php

require_once __DIR__ . "/../config/config.php";
$required_role = 2;
require_once __DIR__ . "/../config/auth-check.php";

/* SECURITY */
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<title>Manager Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- ================= FONT ================= -->
<script src="<?= BASE_URL ?>assets/js/plugin/webfont/webfont.min.js"></script>

<script>
WebFont.load({
    google: { families: ["Public Sans:300,400,500,600,700"] },
    custom: {
        families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons"
        ],
        urls: ["<?= BASE_URL ?>assets/css/fonts.min.css"]
    },
    active: function () {
        sessionStorage.fonts = true;
    }
});
</script>

<!-- ================= CSS ================= -->
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/plugins.min.css">
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/kaiadmin.min.css">

</head>

<body>

<div class="wrapper">

    <!-- ================= SIDEBAR ================= -->
    <?php include __DIR__ . "/../includes/sidebar.php"; ?>


    <div class="main-panel">

        <!-- ================= TOPBAR ================= -->
        <?php include __DIR__ . "/../includes/topbar.php"; ?>


        <!-- ================= CONTENT ================= -->
        <div class="container">
        <div class="page-inner">

            <!-- HEADER -->
            <div class="page-header">

                <h4 class="page-title">
                    Manager Dashboard
                </h4>

                <ul class="breadcrumbs">

                    <li class="nav-home">
                        <i class="icon-home"></i>
                    </li>

                    <li class="separator">
                        <i class="icon-arrow-right"></i>
                    </li>

                    <li class="nav-item">
                        Manager
                    </li>

                    <li class="separator">
                        <i class="icon-arrow-right"></i>
                    </li>

                    <li class="nav-item">
                        Dashboard
                    </li>

                </ul>

            </div>


            <!-- CONTENT CARD -->
            <div class="card">

                <div class="card-body text-center">

                    <h3>
                        Welcome to CRM Manager
                    </h3>

                    <p class="text-muted">
                        Manager dashboard will show staff reports and performance.
                    </p>

                </div>

            </div>

        </div>
        </div>


        <!-- ================= FOOTER ================= -->
        <footer class="footer">
            <div class="container-fluid">
                CRM System Dashboard
            </div>
        </footer>

    </div>

</div>


<!-- ================= JS ================= -->
<script src="<?= BASE_URL ?>assets/js/core/jquery-3.7.1.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/core/popper.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/core/bootstrap.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/kaiadmin.min.js"></script>

</body>
</html>