<?php

require_once __DIR__ . "/../../config/config.php";

/* ambil data borang  */
$token    = trim($_POST['token'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';
   
/* Validasi asas */
if (
    empty($token) ||
    empty($password) ||
    empty($confirm)
) {

    $_SESSION['reset_error'] =
    "Please complete all required fields.";

    header("Location: " . BASE_URL . "auth/login.php");
    exit(); // Stop redirect process using exit()

}

/* Semak password sama */
if ($password !== $confirm) {

    $_SESSION['reset_error'] =
    "Passwords do not match.";

    header("Location: " . BASE_URL . "auth/login.php");
    exit(); // Stop redirect process using exit()

}

/* Hash password baru */
$hash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

/* Semak token masih sah */
$result = selectData(
    $conn,
    "users",
    "*",
    [
        "verify_token"       => $token,
        "token_expired_at >" => date("Y-m-d H:i:s")
    ],
    "ss"
);

/* if token salah / tamat */
if ($result->num_rows === 0) {

    $_SESSION['reset_error'] =
    "The reset token is invalid or has expired.";

    header("Location: " . BASE_URL . "auth/login.php");
    exit(); // Stop redirect process using exit()    

}

/* Update password baru */
updateData(
    $conn,
    "users",
    [
        "user_password"    => $hash,
        "verify_token"     => null,
        "token_expired_at" => null,
        "updated_at"       => date("Y-m-d H:i:s")
    ],
    [
        "verify_token" => $token
    ]
);

/* Message berjaya  */
$_SESSION['reset_success'] = true;

/* Pergi login */
header("Location: " . BASE_URL . "auth/login.php");
exit(); // Stop redirect process using exit()