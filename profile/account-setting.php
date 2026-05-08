<?php

require __DIR__ . "/../config/config.php";

/*  USER SESSION */
$user_id = (int) ($_SESSION['user_id'] ?? 0);
// Ambil user_id dari session
// NOTE: Boleh guna USER_ID constant dari config (lagi clean)


/*  FLASH MESSAGE */
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}
// Ambil message success sekali sahaja (flash), lepas tu delete


/*  SAVE NOTIFICATION */
if (isset($_POST['save_notification'])) {

    $notify_new_user =
        isset($_POST['notify_new_user']) ? 1 : 0;
    // Checkbox → convert jadi 1 atau 0

    updateData(
        $conn,
        "users",
        [
            "notify_new_user" => $notify_new_user,
            "updated_at"      => date("Y-m-d H:i:s")
        ],
        [
            "user_id" => $user_id
        ]
    );
    // Update setting notification guna manageData

    $_SESSION['success'] =
        "Notification setting updated successfully.";
    // Set flash message

    header("Location: " . BASE_URL . "profile/account-setting.php");
    exit(); // Stop redirect process using exit()
}


/*  CHANGE PASSWORD */
if (isset($_POST['change_password'])) {

    $current_password = trim($_POST['current_password']);
    $new_password     = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);
    // Ambil input password dari form

    $result = selectData(
        $conn,
        "users",
        "user_password",
        [
            "user_id" => $user_id
        ],
        "i"
    );
    // Ambil password lama dari database

    $userData = $result->fetch_assoc();

    if (
        empty($userData) ||
        !password_verify(
            $current_password,
            $userData['user_password']
        )
    ) {

        $error =
            "Current password is incorrect.";
        // Password lama salah

    } elseif ($new_password != $confirm_password) {

        $error =
            "New password and confirm password do not match.";
        // Password baru tak sama

    } else {

        $hashed_password =
            password_hash(
                $new_password,
                PASSWORD_DEFAULT
            );
        // Hash password baru (security)

        updateData(
            $conn,
            "users",
            [
                "user_password" => $hashed_password,
                "updated_at"    => date("Y-m-d H:i:s")
            ],
            [
                "user_id" => $user_id
            ]
        );
        // Update password dalam database

        $_SESSION['success'] =
            "Password updated successfully.";
        // Set flash message

        header("Location: " . BASE_URL . "profile/account-setting.php");
        exit(); // Stop redirect process using exit()
    }
}


/*  GET CURRENT USER DATA */
$result = selectData(
    $conn,
    "users",
    "*",
    [
        "user_id" => $user_id
    ],
    "i"
);
// Ambil data user semasa

$currentUser = $result->fetch_assoc();


/*  FALLBACK IF EMPTY */
if (!$currentUser) {
    die("User not found.");
}
// Safety check kalau user tak wujud
?>

<!DOCTYPE html>
<html lang="en">

<head>
<?php include("../includes/header.php"); ?>

<style>

/* PAGE SPACING */
.page-inner{
    padding-top: 25px;
}

/* TITLE */
.page-header{
    margin-bottom: 25px;
}

.page-header h3{
    font-size: 34px;
    font-weight: 700;
    color: #1d2b53;
}

/* CARD GLOBAL */
.card{
    border: none;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    height: 100%;
}

.card-header{
    background: #fff;
    border-bottom: 1px solid #eef1f6;
    padding: 22px 24px;
    border-radius: 16px 16px 0 0 !important;
}

.card-title{
    font-size: 24px;
    font-weight: 700;
    color: #1d2b53;
    margin-bottom: 4px;
}

.card-header small{
    color: #8a94a6;
    font-size: 16px;
}

.card-body{
    padding: 20px 24px;
}

/* BUTTON */
.btn-primary{
    border-radius: 10px;
    padding: 10px 22px;
    font-weight: 600;
}

/* CHECKBOX AREA */
.form-check{
    padding: 12px 16px;
    border: 1px solid #eef1f6;
    border-radius: 12px;
    margin-bottom: 14px !important;
    background: #fafbfd;
}

.form-check-input{
    margin-top: 3px;
}

.form-check-label{
    margin-left: 8px;
    font-weight: 500;
    color: #344054;
}

/* ACCOUNT ACTIVITY */
.activity-row{
    padding: 14px 0;
}

.activity-row:not(:last-child){
    border-bottom: 1px solid #eef1f6;
}

.activity-title{
    font-weight: 600;
    color: #1d2b53;
}

.activity-time{
    color: #8a94a6;
    font-size: 14px;
}

/* ALERT */
.alert{
    border-radius: 12px;
    border: none;
    box-shadow: 0 6px 18px rgba(0,0,0,.05);
}

/* MODAL */
.modal-content{
    border: none;
    border-radius: 18px;
    overflow: hidden;
}

.modal-header{
    padding: 18px 22px;
}

.modal-body{
    padding: 22px;
}

.modal-footer{
    padding: 18px 22px;
}

/* MOBILE */
@media (max-width: 991px){

    .page-header h3{
        font-size: 28px;
    }

    .card-title{
        font-size: 24px;
    }

}

</style>

</head>

<body>

<div class="wrapper">

    <!-- Sidebar -->
    <?php include("../includes/sidebar.php"); ?>

    <div class="main-panel">

        <!-- Topbar -->
        <?php include("../includes/topbar.php"); ?>

        <div class="container">
        <div class="page-inner">

            <!-- TITLE -->
            <div class="page-header">
                <h3 class="fw-bold mb-3">
                    Account Setting
                </h3>
            </div>

            <!-- ALERT SUCCESS -->
            <?php if (isset($success)) { ?>
                <div class="alert alert-success auto-dismiss">
                    <?= $success; ?>
                </div>
            <?php } ?>

            <!-- ALERT ERROR -->
            <?php if (isset($error)) { ?>
                <div class="alert alert-danger auto-dismiss">
                    <?= $error; ?>
                </div>
            <?php } ?>

            <div class="row">

                <!-- CHANGE PASSWORD -->
                <div class="col-lg-8 mx-auto mb-4">

                    <div class="card">

                        <div class="card-header">
                            <div class="card-title">
                                Change Password
                            </div>
                        </div>

                        <div class="card-body">

                            <p class="text-muted mb-4">
                                Protect your account by updating your password regularly.
                            </p>

                            <button
                                class="btn btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#changePasswordModal">

                                Change Password

                            </button>

                        </div>

                    </div>

                </div>

                <!-- NOTIFICATION -->
               <div class="col-lg-8 mx-auto mb-4">

                    <div class="card">

                        <div class="card-header">

                            <div class="card-title">
                                Notification Setting
                            </div>

                            <small>
                                Choose what appears in notification bell
                            </small>

                        </div>

                        <div class="card-body">

                            <form method="POST">

                                <?php if ($currentUser['role_id'] == 1): ?>
                                <!-- ADMIN -->

                                <div class="form-check mb-3">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="notify_new_user"
                                        value="1"
                                        <?= !empty($currentUser['notify_new_user']) ? 'checked' : '' ?>>

                                    <label class="form-check-label">
                                        New User Registration
                                    </label>
                                </div>

                                <div class="form-check mb-3">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        checked
                                        disabled>

                                    <label class="form-check-label">
                                        Sale Management Notification
                                    </label>
                                </div>

                                <div class="form-check mb-3">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        checked
                                        disabled>

                                    <label class="form-check-label">
                                        Customer Support Notification
                                    </label>
                                </div>

                                <div class="form-check mb-3">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        checked
                                        disabled>

                                    <label class="form-check-label">
                                        Audit Trail Notification
                                    </label>
                                </div>

                                <?php else: ?>
                                <!-- STAFF + MANAGER -->

                                <div class="form-check mb-3">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        checked
                                        disabled>

                                    <label class="form-check-label">
                                        Sale Management Notification
                                    </label>
                                </div>

                                <div class="form-check mb-3">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        checked
                                        disabled>

                                    <label class="form-check-label">
                                        Customer Support Notification
                                    </label>
                                </div>

                                <div class="form-check mb-3">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        checked
                                        disabled>

                                    <label class="form-check-label">
                                        Audit Trail Notification
                                    </label>
                                </div>

                                <?php endif; ?>

                                <button
                                    type="submit"
                                    name="save_notification"
                                    class="btn btn-primary">

                                    Save Changes

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

                <!-- ACCOUNT ACTIVITY -->
               <div class="col-lg-8 mx-auto mb-4">

                    <div class="card">

                        <div class="card-header">

                            <div class="card-title">
                                Account Activity
                            </div>

                            <small>
                                Recent activity on your account
                            </small>

                        </div>

                        <div class="card-body">

                            <!-- LAST LOGIN -->
                            <div class="d-flex justify-content-between border-bottom pb-2 mb-3">

                                <div>
                                    <strong>Last Login</strong><br>

                                    <small class="text-muted">
                                        <?= !empty($currentUser['last_login'])
                                            ? date(
                                                "d M Y h:i A",
                                                strtotime($currentUser['last_login'])
                                            )
                                            : "No record"; ?>
                                    </small>
                                </div>

                                <i class="fas fa-sign-in-alt text-primary"></i>

                            </div>

                            <!-- CREATED -->
                            <div class="d-flex justify-content-between border-bottom pb-2 mb-3">

                                <div>
                                    <strong>Created Account</strong><br>

                                    <small class="text-muted">
                                        <?= !empty($currentUser['created_at'])
                                            ? date(
                                                "d M Y h:i A",
                                                strtotime($currentUser['created_at'])
                                            )
                                            : "No record"; ?>
                                    </small>
                                </div>

                                <i class="fas fa-user-plus text-info"></i>

                            </div>

                            <!-- UPDATED -->
                            <div class="d-flex justify-content-between">

                                <div>
                                    <strong>Profile Updated</strong><br>

                                    <small class="text-muted">
                                        <?= !empty($currentUser['updated_at'])
                                            ? date(
                                                "d M Y h:i A",
                                                strtotime($currentUser['updated_at'])
                                            )
                                            : "No record"; ?>
                                    </small>
                                </div>

                                <i class="fas fa-user-edit text-success"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
        </div>

    </div>

</div>

<!-- MODAL CHANGE PASSWORD -->
<div
class="modal fade"
id="changePasswordModal"
tabindex="-1">

<div class="modal-dialog">
<div class="modal-content">

<form method="POST">

    <div class="modal-header">

        <h5 class="modal-title">
            Change Password
        </h5>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="modal">
        </button>

    </div>

    <div class="modal-body">

        <div class="mb-3">
            <label class="form-label">
                Current Password
            </label>

            <input
                type="password"
                name="current_password"
                class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">
                New Password
            </label>

            <input
                type="password"
                name="new_password"
                class="form-control"
                required>
        </div>

        <div>
            <label class="form-label">
                Confirm Password
            </label>

            <input
                type="password"
                name="confirm_password"
                class="form-control"
                required>
        </div>

    </div>

    <div class="modal-footer">

        <button
            type="button"
            class="btn btn-label-secondary"
            data-bs-dismiss="modal">

            Cancel

        </button>

        <button
            type="submit"
            name="change_password"
            class="btn btn-primary">

            Update Password

        </button>

    </div>

</form>

</div>
</div>
</div>

<!-- JS -->
<script src="<?= BASE_URL ?>assets/js/core/jquery-3.7.1.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/core/popper.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/core/bootstrap.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/kaiadmin.min.js"></script>

<script>
setTimeout(function () {

    let alerts =
        document.querySelectorAll('.auto-dismiss');

    alerts.forEach(function(alert) {

        alert.style.transition = "0.5s";
        alert.style.opacity = "0";

        setTimeout(function () {
            alert.remove();
        }, 500);

    });

}, 3000);
</script>

</body>
</html>