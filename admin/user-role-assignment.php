<?php


$required_role = 1;

require_once __DIR__ . "/../config/auth-check.php";
require_once __DIR__ . "/../config/config.php";


/* Semak user_id dari URL
   Contoh: ?user_id=5 */
$user_id = (int) ($_GET['user_id'] ?? 0);

if ($user_id <= 0) {

    echo "User not found";
    exit(); //  Stop redirect process using exit()

}


/* Ambil data user
   Join division dan unit */
$result = selectDataWithJoin(
    $conn,
    "users",
    "users.*, divisions.division_name, units.unit_name",
    [
        "LEFT JOIN divisions USING (division_id)",
        "LEFT JOIN units USING (unit_id)"
    ],
    [
        "users.user_id" => $user_id
    ],
    "i"
);


/* Tukar kepada array */
$user = $result->fetch_assoc();


/* Jika user tiada */
if (!$user) {

    echo "User not found";
    exit(); // Make sure the script stops after the message

}


/* Jika role sudah assign */
if (!empty($user['role_id'])) {
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Role Already Assigned</title>

<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/kaiadmin.min.css">

</head>

<body style="background:#f5f7fd;font-family:Arial;">

<div class="container">

    <div class="row justify-content-center">

        <div class="col-lg-6">

            <div class="card shadow mt-5">

                <div class="card-body text-center p-5">

                    <h3 class="fw-bold mb-3">
                        Role Already Assigned
                    </h3>

                    <p class="text-muted">
                        You have already assigned a role to this user.
                        This registration request has been completed.
                    </p>

                    <a
                        href="<?= BASE_URL ?>admin/dashboard.php"
                        class="btn btn-primary mt-3"
                    >
                        Back Dashboard
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>

<?php
exit(); //  Stop redirect process using exit()
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Assign User Role</title>

<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/kaiadmin.min.css">

<style>

body{
    background:#f5f7fd;
    font-family:'Public Sans',sans-serif;
    padding:40px;
}

.card{
    border-radius:16px;
    border:none;
}

.section-title{
    font-size:14px;
    color:#6c757d;
    margin-bottom:4px;
}

.info-value{
    font-weight:600;
    font-size:15px;
}

.info-box{
    padding:12px 0;
    border-bottom:1px solid #f1f1f1;
}

.role-box{
    background:#f8f9fc;
    padding:20px;
    border-radius:12px;
    margin-top:20px;
}

.btn-submit{
    background:#2a2f5b;
    color:#fff;
    border:none;
    height:45px;
    padding:0 28px;
    border-radius:8px;
}

.btn-cancel{
    background:#dee2e6;
    border:none;
    height:45px;
    padding:0 28px;
    border-radius:8px;
}

.modal-content{
    border-radius:14px;
}

.success-icon{
    width:120px;
    height:120px;
    border-radius:50%;
    border:4px solid #28a745;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:auto;
    margin-bottom:20px;
    position:relative;
}

.success-icon::after{
    content:'';
    width:35px;
    height:65px;
    border-right:6px solid #28a745;
    border-bottom:6px solid #28a745;
    transform:rotate(45deg);
    animation:checkAnim .6s ease forwards;
    opacity:0;
}

@keyframes checkAnim{

    0%{
        opacity:0;
        transform:scale(.5) rotate(45deg);
    }

    100%{
        opacity:1;
        transform:scale(1) rotate(45deg);
    }

}

</style>

</head>

<body>

<div class="container">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow">

                <div class="card-body p-4">

                    <h3 class="fw-bold mb-2">
                        Assign User Role
                    </h3>

                    <p class="text-muted mb-4">
                        Review the user information and assign the appropriate role.
                    </p>

                    <hr>

                    <!--  PAPAR MAKLUMAT USER -->
                    <div class="row">

                        <div class="col-md-6 info-box">
                            <div class="section-title">Username</div>
                            <div class="info-value"><?= htmlspecialchars($user['user_name']) ?></div>
                        </div>

                        <div class="col-md-6 info-box">
                            <div class="section-title">Full Name</div>
                            <div class="info-value"><?= htmlspecialchars($user['user_fullname']) ?></div>
                        </div>

                        <div class="col-md-6 info-box">
                            <div class="section-title">Email</div>
                            <div class="info-value"><?= htmlspecialchars($user['user_email']) ?></div>
                        </div>

                        <div class="col-md-6 info-box">
                            <div class="section-title">Mobile Number</div>
                            <div class="info-value"><?= htmlspecialchars($user['user_mobile_no']) ?></div>
                        </div>

                        <div class="col-md-6 info-box">
                            <div class="section-title">Position</div>
                            <div class="info-value"><?= htmlspecialchars($user['user_position']) ?></div>
                        </div>

                        <div class="col-md-6 info-box">
                            <div class="section-title">Division</div>
                            <div class="info-value"><?= htmlspecialchars($user['division_name']) ?></div>
                        </div>

                        <div class="col-md-6 info-box">
                            <div class="section-title">Unit</div>
                            <div class="info-value"><?= htmlspecialchars($user['unit_name']) ?></div>
                        </div>

                    </div>


                    <!-- FORM ASSIGN ROLE -->
                    <form
                        method="POST"
                        action="<?= BASE_URL ?>admin/process/assign-role-process.php"
                    >

                        <input
                            type="hidden"
                            name="user_id"
                            value="<?= $user['user_id']; ?>"
                        >

                        <div class="role-box">

                            <label class="form-label fw-semibold mb-2">
                                Assign Role
                            </label>

                            <select
                                name="role_id"
                                id="roleSelect"
                                class="form-select"
                            >

                                <option value="">Select Role</option>
                                <option value="1">Admin</option>
                                <option value="2">Manager</option>
                                <option value="3">Staff</option>

                            </select>

                        </div>


                        <div class="d-flex gap-3 mt-4">

                            <button
                                type="button"
                                class="btn btn-submit"
                                onclick="checkRole()"
                            >
                                Submit
                            </button>

                            <button
                                type="button"
                                class="btn btn-cancel"
                                onclick="history.back()"
                            >
                                Cancel
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- MODAL ROLE REQUIRED -->
<div class="modal fade" id="roleWarning">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title fw-bold">
                    Role Required
                </h5>

                <button
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>

            </div>

            <div class="modal-body">
                Please select a role before submitting.
            </div>

            <div class="modal-footer">

                <button
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >
                    Done
                </button>

            </div>

        </div>

    </div>

</div>


<!--  MODAL SUCCESS -->
<div class="modal fade" id="roleSuccess">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-body text-center">

                <div class="success-icon"></div>

                <h4 class="fw-bold mt-3">
                    Role Assigned Successfully
                </h4>

                <p class="text-muted">
                    The user role has been successfully assigned.
                    An email will be sent to the registered email address
                    with instructions to create a password.
                </p>

                <button
                    class="btn btn-submit mt-3"
                    onclick="submitForm()"
                >
                    Done
                </button>

            </div>

        </div>

    </div>

</div>


<script src="<?= BASE_URL ?>assets/js/core/jquery-3.7.1.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/core/bootstrap.min.js"></script>

<script>

/* SEMAK ROLE DIPILIH */
function checkRole(){

    let role =
    document.getElementById("roleSelect").value;

    if(role === ""){

        let warning =
        new bootstrap.Modal(
            document.getElementById("roleWarning")
        );

        warning.show();

    }else{

        let success =
        new bootstrap.Modal(
            document.getElementById("roleSuccess")
        );

        success.show();

    }

}


/* HANTAR FORM */
function submitForm(){

    document.querySelector("form").submit();

}

</script>

</body>
</html>