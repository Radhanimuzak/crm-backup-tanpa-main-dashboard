<?php

require_once __DIR__ . "/../config/config.php";

/* Jika sudah login */
if (isset($_SESSION['user_id'])) {

    switch ($_SESSION['role_id'] ?? 0) {

        case 1:
            header("Location: " . BASE_URL . "admin/dashboard.php");
            break;

        case 2:
            header("Location: " . BASE_URL . "manager/dashboard.php");
            break;

        case 3:
            header("Location: " . BASE_URL . "staff/dashboard.php");
            break;

        default:
            header("Location: " . BASE_URL . "auth/login.php");
            break;
    }

    exit(); // Stop redirect process using exit() 

}

?>

<!DOCTYPE html>
<html lang="ms">

<head>

    <!-- Meta -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Daftar - CRM</title>

    <!-- CSS -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/plugins.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/kaiadmin.min.css">

<style>

body{
    background:#f5f7fd;
    font-family:'Public Sans',sans-serif;
    padding:40px 0;
}

.register-wrapper{
    max-width:560px;
    margin:auto;
}

.register-card{
    border-radius:18px;
    padding:40px;
    border:none;
}

.section-title{
    font-size:14px;
    font-weight:600;
    color:#6c757d;
    margin-top:20px;
    margin-bottom:10px;
}

.form-control,
.form-select{
    height:48px;
    border-radius:8px;
}

.btn-kai-dark{
    background:#2a2f5b;
    color:#fff;
    height:48px;
    border-radius:8px;
    border:none;
}

.btn-kai-dark:hover{
    background:#111628;
    color:#fff;
}

.input-icon{
    position:relative;
}

.input-icon i{
    position:absolute;
    left:12px;
    top:50%;
    transform:translateY(-50%);
    color:#999;
}

.input-icon input{
    padding-left:36px;
}

.success-icon{
    width:120px;
    height:120px;
    border:4px solid #28a745;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
}

.success-icon::after{
    content:'';
    width:30px;
    height:60px;
    border-right:6px solid #28a745;
    border-bottom:6px solid #28a745;
    transform:rotate(45deg);
    display:block;
}

.modal-content{
    border-radius:14px;
}

</style>

</head>

<body>

<div class="container register-wrapper">

    <div class="card shadow register-card">

        <!-- Tajuk -->
        <h3 class="fw-bold mb-2">
            Create Account
        </h3>

        <p class="text-muted mb-3">
            Fill in the information below to register your account
        </p>

        <!-- Error register -->
        <?php if (!empty($_SESSION['register_error'])) { ?>

            <div class="alert alert-danger">

                <?= $_SESSION['register_error']; ?>

            </div>

        <?php unset($_SESSION['register_error']); } ?>

        <!-- Form daftar -->
        <form method="POST"
              action="<?= BASE_URL ?>auth/process/register-process.php">

            <!-- Maklumat akaun -->
            <div class="section-title">
                Account Information
            </div>

            <div class="form-group mb-3 input-icon">
                <i class="fa fa-user"></i>

                <input type="text"
                       name="user_name"
                       class="form-control"
                       placeholder="Username"
                       required>
            </div>

            <div class="form-group mb-3 input-icon">
                <i class="fa fa-id-card"></i>

                <input type="text"
                       name="user_fullname"
                       class="form-control"
                       placeholder="Full Name"
                       required>
            </div>

            <div class="form-group mb-3 input-icon">
                <i class="fa fa-envelope"></i>

                <input type="email"
                       name="user_email"
                       class="form-control"
                       placeholder="Email Address"
                       required>
            </div>

            <div class="form-group mb-3 input-icon">
                <i class="fa fa-phone"></i>

                <input type="text"
                       name="user_mobile_no"
                       class="form-control"
                       placeholder="Mobile Number"
                       required>
            </div>

            <!-- Maklumat kerja -->
            <div class="section-title">
                Work Information
            </div>

            <div class="form-group mb-3 input-icon">
                <i class="fa fa-briefcase"></i>

                <input type="text"
                       name="user_position"
                       class="form-control"
                       placeholder="Position"
                       required>
            </div>

            <div class="form-group mb-3">

                <select name="division_id"
                        class="form-select"
                        required>

                    <option value="">Select Division</option>
                    <option value="1">Perkhidmatan Langganan</option>
                    <option value="2">Jualan Digital</option>
                    <option value="3">IT</option>
                    <option value="4">HR</option>
                    <option value="5">Bold</option>
                    <option value="6">Khidmat Pelanggan</option>

                </select>

            </div>

            <div class="form-group mb-4">

                <select name="unit_id"
                        class="form-select"
                        required>

                    <option value="">Select Unit</option>
                    <option value="1">Pangkalan Data</option>
                    <option value="2">Jualan</option>
                    <option value="3">Software Development</option>
                    <option value="4">Recruitment</option>
                    <option value="5">UKP</option>

                </select>

            </div>

            <!-- Submit -->
            <button type="submit"
                    class="btn btn-kai-dark w-100 mb-3">

                Register

            </button>

            <!-- Link login -->
            <div class="text-center">

                <span class="text-muted small">
                    Already have an account?
                </span>

                <a href="<?= BASE_URL ?>auth/login.php"
                   class="text-primary fw-semibold small">

                    Login

                </a>

            </div>

        </form>

    </div>

</div>

<!-- Modal berjaya -->
<div class="modal fade"
     id="registerSuccess">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-body text-center p-4 d-flex flex-column align-items-center">

                <div class="success-icon"></div>

                <h4 class="fw-bold mb-2">
                    Registration Submitted
                </h4>

                <p class="text-muted">
                    Your account has been created successfully.
                    Please wait for admin approval.
                </p>

                <button class="btn btn-kai-dark mt-3"
                        data-bs-dismiss="modal">

                    Done

                </button>

            </div>

        </div>

    </div>

</div>

<!-- JS -->
<script src="<?= BASE_URL ?>assets/js/core/jquery-3.7.1.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/core/bootstrap.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/kaiadmin.min.js"></script>

<?php if (!empty($_SESSION['register_success'])) { ?>

<script>

let modal =
new bootstrap.Modal(
    document.getElementById("registerSuccess")
);

modal.show();

</script>

<?php unset($_SESSION['register_success']); } ?>

</body>
</html>