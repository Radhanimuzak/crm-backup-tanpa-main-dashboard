<?php

require_once __DIR__ . "/../../config/config.php";

/* Ambil data form */
$user_name      = trim($_POST['user_name'] ?? '');
$user_fullname  = trim($_POST['user_fullname'] ?? '');
$user_email     = trim($_POST['user_email'] ?? '');
$user_mobile_no = trim($_POST['user_mobile_no'] ?? '');
$user_position  = trim($_POST['user_position'] ?? '');
$division_id    = (int) ($_POST['division_id'] ?? 0);
$unit_id        = (int) ($_POST['unit_id'] ?? 0);

/* Validasi asas */
if (
    empty($user_name) ||
    empty($user_fullname) ||
    empty($user_email) ||
    $division_id <= 0 ||
    $unit_id <= 0
) {

    $_SESSION['register_error'] =
    "Please complete all required fields.";

    header("Location: " . BASE_URL . "auth/register.php");
    exit(); // Stop redirect process using exit()

}

/* Semak username sudah guna */
$checkUser = selectData(
    $conn,
    "users",
    "user_id",
    [
        "user_name" => $user_name
    ],
    "s"
);

if ($checkUser->num_rows > 0) {

    $_SESSION['register_error'] =
    "Username has already been used.";

    header("Location: " . BASE_URL . "auth/register.php");
    exit(); // Stop redirect process using exit()
}

/* Semak email sudah daftar */
$checkEmail = selectData(
    $conn,
    "users",
    "user_id",
    [
        "user_email" => $user_email
    ],
    "s"
);

if ($checkEmail->num_rows > 0) {

    $_SESSION['register_error'] =
    "Email has already been registered.";

    header("Location: " . BASE_URL . "auth/register.php");
    exit(); // Stop redirect process using exit()

}

/* Semak unit ikut division */
$checkUnit = selectData(
    $conn,
    "units",
    "unit_id",
    [
        "unit_id"     => $unit_id,
        "division_id" => $division_id
    ],
    "ii"
);

if ($checkUnit->num_rows === 0) {

    $_SESSION['register_error'] =
    "Units do not match the selected division.";

    header("Location: " . BASE_URL . "auth/register.php");
    exit(); // Stop redirect process using exit()

}

/* Simpan user baru  */
$insert = insertData(
    $conn,
    "users",
    [
        "user_name"      => $user_name,
        "user_fullname"  => $user_fullname,
        "user_email"     => $user_email,
        "user_mobile_no" => $user_mobile_no,
        "user_position"  => $user_position,
        "division_id"    => $division_id,
        "unit_id"        => $unit_id,
        "user_status"    => "inactive",
        "created_at"     => date("Y-m-d H:i:s"),
        "updated_at"     => date("Y-m-d H:i:s")
    ]
);

/* Ambil user id baru */
$user_id = $insert['insert_id'] ?? 0;

if ($user_id <= 0) {

    $_SESSION['register_error'] =
    "Registration failed.";

    header("Location: " . BASE_URL . "auth/register.php");
    exit();

}

/* Ambil nama division  */
$getDivision = selectData(
    $conn,
    "divisions",
    "division_name",
    [
        "division_id" => $division_id
    ],
    "i"
);

$division =
$getDivision->fetch_assoc();

$division_name =
$division['division_name'] ?? '';

/* Ambil nama unit */
$getUnit = selectData(
    $conn,
    "units",
    "unit_name",
    [
        "unit_id" => $unit_id
    ],
    "i"
);

$unit =
$getUnit->fetch_assoc();

$unit_name =
$unit['unit_name'] ?? '';

/* Link ikut BASE_URL  */
$link =
BASE_URL .
"admin/user-role-assignment.php?user_id=" .
$user_id;

/* Ambil template email */
$templatePath =
__DIR__ .
"/../../email_templates/admin_new_user.html";

$template =
file_get_contents($templatePath);

/* Tukar data template  */
$template = str_replace(
    "{{username}}",
    $user_name,
    $template
);

$template = str_replace(
    "{{fullname}}",
    $user_fullname,
    $template
);

$template = str_replace(
    "{{email}}",
    $user_email,
    $template
);

$template = str_replace(
    "{{mobile}}",
    $user_mobile_no,
    $template
);

$template = str_replace(
    "{{position}}",
    $user_position,
    $template
);

$template = str_replace(
    "{{division}}",
    $division_name,
    $template
);

$template = str_replace(
    "{{unit}}",
    $unit_name,
    $template
);

$template = str_replace(
    "{{assign_link}}",
    $link,
    $template
);

/* Ambil semua admin
   Kekal ikut code asal */
$admins = selectData(
    $conn,
    "users",
    "user_email",
    [
        "role_id" => 2
    ],
    "i"
);

/* antar email ke admin */
while ($admin = $admins->fetch_assoc()) {

    sendMail(
        $admin['user_email'],
        "New User Registration",
        $template
    );

}

/*  Message berjaya */
$_SESSION['register_success'] = true;

/* Kembali semula */
header("Location: " . BASE_URL . "auth/register.php");
exit(); // Stop redirect process using exit()