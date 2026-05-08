<?php

require_once __DIR__ . "/../../config/config.php";

/* Ambil email dari form */
$email = trim($_POST['email'] ?? '');

/* Validasi email kosong */
if (empty($email)) {

    $_SESSION['forgot_error'] = "Please enter your email address.";

    header("Location: " . BASE_URL . "auth/login.php");
    exit(); // Stop redirect process using exit()

}

/* Semak email wujud atau tidak */
$result = selectData(
    $conn,
    "users",
    "*",
    [
        "user_email" => $email
    ],
    "s"
);

/* Jika email tiada */
if ($result->num_rows === 0) {

    $_SESSION['forgot_error'] = "Email cannot be found.";

    header("Location: " . BASE_URL . "auth/login.php");
    exit(); // Stop redirect process using exit()

}

/* Ambil data user */
$user = $result->fetch_assoc();

/* Generate token reset */
$token = bin2hex(random_bytes(32));

/* Tempoh tamat token 15 minit */
$expire = date(
    "Y-m-d H:i:s",
    strtotime("+15 minutes")
);

/* Simpan token ke database */
updateData(
    $conn,
    "users",
    [
        "verify_token"     => $token,
        "token_expired_at" => $expire
    ],
    [
        "user_email" => $email
    ]
);

/* Link reset password ikut BASE_URL */
$link =
BASE_URL .
"auth/reset-password.php?token=" .
$token;


/* Ambil template email */
$templatePath =
__DIR__ .
"/../../email_templates/reset_password.html";

$template =
file_get_contents($templatePath);


/* Tukar link dalam template */
$template = str_replace(
    "{{reset_link}}",
    $link,
    $template
);


/* Hantar email */
sendMail(
    $email,
    "Reset Password",
    $template
);

/* Message berjaya */
$_SESSION['forgot_success'] = true;

/* Kembali login */
header("Location: " . BASE_URL . "auth/login.php");
exit(); // Stop redirect process using exit()