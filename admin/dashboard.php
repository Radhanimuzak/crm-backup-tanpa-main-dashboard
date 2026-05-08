<?php

session_start();

/* AUTH */
$required_role = 1;
require "../config/auth-check.php";

/* SECURITY */
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

/* CONFIG (DB + FUNCTION) */
require "../config/config.php";

/* NOTIFICATION */
$notifQuery = selectData(
    $conn,
    "users",
    "user_id, user_name",
    ["user_status" => "inactive"],
    "s",
    "created_at DESC"
);

$notifCount = ($notifQuery && $notifQuery->num_rows > 0)
    ? $notifQuery->num_rows
    : 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<title>CRM Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- FONT -->
<script src="<?= BASE_URL ?>assets/js/plugin/webfont/webfont.min.js"></script>

<script>
WebFont.load({
    google:{families:["Public Sans:300,400,500,600,700"]},
    custom:{
        families:[
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons"
        ],
        urls:["<?= BASE_URL ?>assets/css/fonts.min.css"]
    },
    active:function(){sessionStorage.fonts=true;}
});
</script>

<!-- CSS -->
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/plugins.min.css">
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/kaiadmin.min.css">

<style>

.logo-header{
    height:95px;
    display:flex;
    align-items:center;
    padding-left:20px;
}

.logo-header .logo img{
    height:48px;
    transform:scale(1.6);
    transform-origin:left center;
}

.sidebar{
    background:linear-gradient(180deg,#1e293b 0%,#0f172a 100%);
}

.sidebar .nav>.nav-item>a{
    border-radius:8px;
    margin:4px 8px;
}

.sidebar .nav>.nav-item.active>a{
    background:rgba(255,255,255,0.08);
}

.logo-full{height:40px;}
.logo-mini{height:28px;display:none;}

.sidebar_minimize .logo-full{display:none;}
.sidebar_minimize .logo-mini{display:block;}

</style>

</head>

<body>

<div class="wrapper">

    <!-- SIDEBAR -->
    <?php include "../includes/sidebar.php"; ?>

    <div class="main-panel">

        <!-- TOPBAR -->
        <?php
        $notifCount = $notifCount ?? 0;
        $notifQuery = $notifQuery ?? null;
        include "../includes/topbar.php";
        ?>

        <!-- CONTENT -->
        <div class="container">
            <div class="page-inner">
                <h4 class="page-title">Admin Dashboard</h4>
            </div>
        </div>

        <!-- FOOTER -->
        <footer class="footer">
            <div class="container-fluid">
                CRM System Admin Dashboard
            </div>
        </footer>

    </div>

</div>

<!-- JS -->
<script src="<?= BASE_URL ?>assets/js/core/jquery-3.7.1.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/core/popper.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/core/bootstrap.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/kaiadmin.min.js"></script>

</body>
</html>