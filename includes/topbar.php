<?php

require_once __DIR__ . "/../config/config.php";
// Load config utama (DB, session, BASE_URL)

/** @var mysqli $conn */
// Hint untuk VS Code supaya kenal $conn (bukan runtime, hanya editor)

/* SESSION */
$role    = ROLE_ID;
$user_id = USER_ID;


/* BASE URL  */
$base = BASE_URL;
// Shortcut BASE_URL untuk guna dalam file ini

/* DEFAULT USER  */
$user = [
    "user_name"       => "",
    "user_fullname"   => "",
    "user_email"      => "",
    "notify_new_user" => 0
];
// Default value (elak undefined kalau data kosong)

/* GET USER DATA  */
if ($user_id > 0) {

    $result = selectData(
        $conn,
        "users",
        "user_name, user_fullname, user_email, notify_new_user",
        ["user_id" => $user_id],
        "i"
    );
    // Ambil data user guna manageData

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
    }
    // Replace default kalau data jumpa
}

/* NOTIFICATION  */
$notifCount = 0;
$notifQuery = null;
// Init default

/* STAFF + MANAGER = DUMMY  */
if (in_array($role, [2,3])) {

    $notifCount = 3;
}
// Role staff & manager → guna dummy notification

/* ADMIN = REAL + DUMMY  */
if ($role === 1 && !empty($user['notify_new_user'] ?? null)) {

    $notifQuery = selectData(
        $conn,
        "users",
        "user_id, user_name, role_id",
        ["user_status" => "inactive"],
        "s",
        "created_at DESC"
    );

    $realCount = 0;

    if ($notifQuery && $notifQuery->num_rows > 0) {

        while ($row = $notifQuery->fetch_assoc()) {

            if (empty($row['role_id'])) {
                $realCount++;
            }

        }

        // RESET POINTER supaya bisa dipakai lagi di HTML
        $notifQuery->data_seek(0);
    }

    $notifCount = $realCount + 3;
}

/* IMAGE PROFILE  */
$profile_img = null;
// Default elak undefined

$imgPath =
__DIR__ .
"/../assets/img/profile/" .
$user_id .
".jpg";
// Path file gambar dalam server

$has_image = file_exists($imgPath);
// Check gambar wujud atau tidak

if ($has_image) {

    $profile_img =
    BASE_URL .
    "assets/img/profile/" .
    $user_id .
    ".jpg?v=" .
    filemtime($imgPath);
    // Generate URL + version (elak cache lama)
}

/* USER LETTER  */
$first_letter = strtoupper(
    substr($user['user_name'] ?? 'U', 0, 1)
);
// Ambil huruf pertama nama (fallback U untuk avatar)

?>

<style>

/* DROPDOWN POSITION */
.topbar-nav .dropdown-menu{
    right:0 !important;
    left:auto !important;
    transform:none !important;
}

.navbar-nav .dropdown-menu{
    position:absolute !important;
}

/* NOTIFICATION BOX */
.notif-box{
    width: 360px;
    padding: 0;
    border: none;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 12px 30px rgba(0,0,0,.10);
}

/* HEADER */
.dropdown-title{
    padding: 18px;
    font-weight: 700;
    font-size: 16px;
    border-bottom: 1px solid #eef1f6;
    background: #fff;
}

/* BODY SCROLL */
.notif-scroll{
    max-height: 320px;
    overflow-y: auto;
}

/* EACH ITEM */
.notif-center a{
    display: flex;
    gap: 14px;
    align-items: flex-start;
    padding: 14px 18px;
    border-bottom: 1px solid #f3f4f6;
    text-decoration: none;
    color: #222;
    transition: .2s;
}

.notif-center a:hover{
    background: #f8f9fc;
}

/* FOOTER */
.see-all{
    display: block;
    padding: 14px 18px;
    text-align: center;
    font-weight: 600;
    background: #fff;
    border-top: 1px solid #eef1f6;
    text-decoration: none;
    color: #0d6efd;
}

/* SCROLLBAR */
.notif-scroll::-webkit-scrollbar{
    width: 6px;
}

.notif-scroll::-webkit-scrollbar-thumb{
    background: #d9d9d9;
    border-radius: 10px;
}

.avatar-ui{
    background:#2a2f5b;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:700;
    line-height:1;
}

/* topbar */
.avatar-sm-ui{
    width:36px;
    height:36px;
    border-radius:50%;
    font-size:15px;
}

/* dropdown */
.avatar-lg-ui{
    width:50px;
    height:50px;
    border-radius:10px;
    font-size:22px;
}

.avatar-lg{
    flex-shrink:0;
    margin-top:6px;
}

.user-box{
    display:flex;
    align-items:center;
}

</style>

<div class="main-header">

    <!-- LOGO -->
    <div class="main-header-logo">

        <div class="logo-header" data-background-color="dark">

            <a href="<?= $base ?>admin/dashboard.php" class="logo">
                <img
                    src="<?= $base ?>assets/img/logo_crm.png"
                    class="navbar-brand"
                    height="35">
            </a>

            <div class="nav-toggle">

                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>

                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>

            </div>

            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>

        </div>

    </div>

    <!-- NAVBAR -->
    <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">

        <div class="container-fluid">

            <!-- SEARCH -->
            <nav class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">

                <div class="input-group">

                    <div class="input-group-prepend">
                        <button type="button" class="btn btn-search pe-1">
                            <i class="fa fa-search search-icon"></i>
                        </button>
                    </div>

                    <input
                        type="text"
                        class="form-control"
                        placeholder="Search ...">

                </div>

            </nav>

            <!-- RIGHT MENU -->
            <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">

                <!-- BELL -->
                <?php if (in_array($role, [1,2,3])): ?>

                <li class="nav-item topbar-icon dropdown hidden-caret">

                    <a
                        class="nav-link dropdown-toggle"
                        href="#"
                        data-bs-toggle="dropdown">

                        <i class="fa fa-bell"></i>

                        <?php if ($notifCount > 0): ?>
                        <span class="notification">
                            <?= $notifCount ?>
                        </span>
                        <?php endif; ?>

                    </a>

                    <ul class="dropdown-menu notif-box animated fadeIn">

                        <li>
                            <div class="dropdown-title">
                                You have <?= $notifCount ?> new notifications
                            </div>
                        </li>

                        <li>

                            <div class="notif-scroll scrollbar-outer">

                                <div class="notif-center">

                                    <!-- ADMIN notifications -->
                                    <?php if ($role === 1): ?>

                                        <!-- REAL USER REGISTRATION -->
                                        <?php if ($notifQuery && mysqli_num_rows($notifQuery) > 0): ?>

                                            <?php while ($n = mysqli_fetch_assoc($notifQuery)): ?>

                                            <a href="<?= $base ?>profile/inbox.php">

                                                <div class="notif-icon notif-primary">
                                                    <i class="fa fa-user-plus"></i>
                                                </div>

                                                <div class="notif-content">

                                                    <span class="block">
                                                        <?= htmlspecialchars($n['user_name']) ?> registered
                                                    </span>

                                                    <span class="time">
                                                        Open Inbox
                                                    </span>

                                                </div>

                                            </a>

                                            <?php endwhile; ?>

                                        <?php endif; ?>

                                        <!-- DUMMY notifications for admin -->

                                        <a href="#">
                                            <div class="notif-icon notif-primary">
                                                <i class="fa fa-tasks"></i>
                                            </div>

                                            <div class="notif-content">
                                                <span class="block">
                                                    New task assigned
                                                </span>

                                                <span class="time">
                                                    5 minutes ago
                                                </span>
                                            </div>
                                        </a>

                                        <a href="#">
                                            <div class="notif-icon notif-success">
                                                <i class="fa fa-headset"></i>
                                            </div>

                                            <div class="notif-content">
                                                <span class="block">
                                                    Customer support updated
                                                </span>

                                                <span class="time">
                                                    12 minutes ago
                                                </span>
                                            </div>
                                        </a>

                                        <a href="#">
                                            <div class="notif-icon notif-warning">
                                                <i class="fa fa-file-alt"></i>
                                            </div>

                                            <div class="notif-content">
                                                <span class="block">
                                                    Audit trail activity detected
                                                </span>

                                                <span class="time">
                                                    18 minutes ago
                                                </span>
                                            </div>
                                        </a>

                                    <!-- STAFF + MANAGER DUMMY  NOTIFICATIONS -->
                                    <?php else: ?>

                                        <a href="<?= BASE_URL ?>profile/inbox.php">
                                            <div class="notif-icon notif-primary">
                                                <i class="fa fa-tasks"></i>
                                            </div>

                                            <div class="notif-content">
                                                <span class="block">
                                                    New task assigned
                                                </span>

                                                <span class="time">
                                                    5 minutes ago
                                                </span>
                                            </div>
                                        </a>

                                        <a href="<?= BASE_URL ?>profile/inbox.php">
                                            <div class="notif-icon notif-success">
                                                <i class="fa fa-headset"></i>
                                            </div>

                                            <div class="notif-content">
                                                <span class="block">
                                                    Customer support updated
                                                </span>

                                                <span class="time">
                                                    12 minutes ago
                                                </span>
                                            </div>
                                        </a>

                                        <a href="<?= BASE_URL ?>profile/inbox.php">
                                            <div class="notif-icon notif-warning">
                                                <i class="fa fa-file-alt"></i>
                                            </div>

                                            <div class="notif-content">
                                                <span class="block">
                                                    Audit trail activity detected
                                                </span>

                                                <span class="time">
                                                    18 minutes ago
                                                </span>
                                            </div>
                                        </a>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </li>

                        <li>
                            <a class="see-all" href="#">
                                See all notifications
                                <i class="fa fa-angle-right"></i>
                            </a>
                        </li>

                    </ul>

                </li>

                <?php endif; ?>

                <!-- PROFILE -->
                <li class="nav-item topbar-user dropdown hidden-caret">

                    <a
                        class="dropdown-toggle profile-pic"
                        href="#"
                        data-bs-toggle="dropdown">

                    <div class="avatar-sm">

                        <?php if ($has_image): ?>

                            <img
                                src="<?= $profile_img ?>"
                                class="avatar-img rounded-circle">

                        <?php else: ?>

                            <div class="avatar-ui avatar-sm-ui">
                                <?= $first_letter ?>
                            </div>

                        <?php endif; ?>

                    </div>

                        <span class="profile-username">
                            <span class="op-7">Hi, </span>

                            <span class="fw-bold">
                                <?= htmlspecialchars($user['user_name']) ?>
                            </span>
                        </span>

                    </a>

                    <ul class="dropdown-menu dropdown-user animated fadeIn">

                        <div class="dropdown-user-scroll scrollbar-outer">

                            <li>

                                <div class="user-box">

                                <div class="avatar-lg">
                                    <?php if ($has_image): ?>

                                        <img
                                            src="<?= $profile_img ?>"
                                            class="avatar-img rounded">

                                    <?php else: ?>

                                        <div class="avatar-ui avatar-lg-ui">
                                            <?= $first_letter ?>
                                        </div>

                                    <?php endif; ?>

                                </div>

                                    <div class="u-text">

                                        <h4>
                                            <?= htmlspecialchars($user['user_fullname']) ?>
                                        </h4>

                                        <p class="text-muted">
                                            <?= htmlspecialchars($user['user_email']) ?>
                                        </p>

                                        <a
                                            href="<?= $base ?>profile/view-profile.php"
                                            class="btn btn-xs btn-secondary btn-sm">

                                            View Profile

                                        </a>

                                    </div>

                                </div>

                            </li>

                            <li>

                                <div class="dropdown-divider"></div>

                                <a class="dropdown-item" href="<?= $base ?>profile/my-profile.php">
                                    My Profile
                                </a>

                                <a class="dropdown-item" href="<?= $base ?>profile/inbox.php">
                                    Inbox
                                </a>
                                
                                <a class="dropdown-item" href="<?= $base ?>profile/account-setting.php">
                                    Account Setting
                                </a>

                                <div class="dropdown-divider"></div>

                                <a class="dropdown-item text-danger" href="<?= $base ?>auth/logout.php">
                                    Logout
                                </a>

                            </li>

                        </div>

                    </ul>

                </li>

            </ul>

        </div>

    </nav>

</div>