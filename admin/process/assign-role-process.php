<?php
require_once __DIR__ . "/../../config/config.php";

/* Ambil data form */
$user_id = (int) ($_POST['user_id'] ?? 0);
$role_id = (int) ($_POST['role_id'] ?? 0);

/* Validasi asas */
if ($user_id <= 0 || $role_id <= 0) {

    header("Location: " . BASE_URL . "admin/dashboard.php");
    exit(); //  Stop redirect process using exit()
}

/*  Generate token baru */
$token = bin2hex(random_bytes(32));

/*  Update role user */
updateData(
    $conn,
    "users",
    [
        "role_id"      => $role_id,
        "verify_token" => $token,
        "updated_at"   => date("Y-m-d H:i:s")
    ],
    [
        "user_id" => $user_id
    ]
);

/*  Ambil email + role user */
$result = selectDataWithJoin(
    $conn,
    "users",
    "users.user_email, roles.role_name",
    [
        "LEFT JOIN roles USING (role_id)"
    ],
    [
        "users.user_id" => $user_id
    ],
    "i"
);

/* Ambil data user */
$user = $result->fetch_assoc();

$email     = $user['user_email'] ?? '';
$role_name = $user['role_name'] ?? 'User';

/* Jika email kosong, balik */
if (empty($email)) {

    header("Location: " . BASE_URL . "admin/dashboard.php");
    exit(); //  Stop redirect process using exit()

}

/* Guna link ikut config */
$link =
BASE_URL .
"auth/set-password.php?token=" .$token;

/* Ambil template email */
$templatePath =
__DIR__ .
"/../../email_templates/user_role_assigned.html";

$template = file_get_contents($templatePath);

/* Tukar data template */
$template = str_replace(
    "{{create_password_link}}",
    $link,
    $template
);

$template = str_replace(
    "{{role}}",
    $role_name,
    $template
);

/* Hantar email */
sendMail(
    $email,
    "Your CRM Account Has Been Activated",
    $template
);

/* Kembali dashboard */
header("Location: " . BASE_URL . "admin/dashboard.php");
exit(); //  Stop redirect process using exit()