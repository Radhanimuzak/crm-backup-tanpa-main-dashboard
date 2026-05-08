<?php

require_once __DIR__ . "/../../config/config.php";

/* Ambil data borang  */
$token    = trim($_POST['token'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';


/* Validasi asas */
if (
    empty($token) ||
    empty($password) ||
    empty($confirm)
) {

    echo "Please complete all required fields";
    exit(); // Stop redirect process using exit()

}

/* Semak password sama */
if ($password !== $confirm) {

    echo "Passwords do not match";
    exit(); // Stop redirect process using exit()

}

/* Hash password */
$hash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

/* Semak token wujud */
$result = selectData(
    $conn,
    "users",
    "*",
    [
        "verify_token" => $token
    ],
    "s"
);

/* Jika token salah */
if ($result->num_rows === 0) {

    echo "Invalid token";
    exit(); // Stop redirect process using exit()

}

/* Update password & aktifkan akaun */
updateData(
    $conn,
    "users",
    [
        "user_password"    => $hash,
        "user_status"      => "active",
        "verify_token"     => null,
        "token_expired_at" => null,
        "updated_at"       => date("Y-m-d H:i:s")
    ],
    [
        "verify_token" => $token
    ]
);

/* Berjaya */
echo "success";