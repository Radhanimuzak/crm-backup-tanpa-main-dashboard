<?php

require_once __DIR__ . "/../../config/config.php";

/* Ambil input form */
$redirect = trim($_POST['redirect'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

/* Validasi input kosong */
if (empty($username) || empty($password)) {

    $_SESSION['error'] = "Username or password is required.";

    header("Location: " . BASE_URL . "auth/login.php");
    exit(); // Stop redirect process using exit()
}


/* Semak user ikut username */
$result = selectData(
    $conn,
    "users",
    "*",
    [
        "user_name" => $username
    ],
    "s"
);

/* Jika user tiada  */
if ($result->num_rows !== 1) {

    $_SESSION['error'] = "Username or password is incorrect.";

    header("Location: " . BASE_URL . "auth/login.php");
    exit(); // Stop redirect process using exit()

}

/* Ambil data user */
$user = $result->fetch_assoc();


/* Semak password */
if (!password_verify($password, $user['user_password'])) {

    $_SESSION['error'] = "Username or password is incorrect.";

    header("Location: " . BASE_URL . "auth/login.php");
    exit(); // Stop redirect process using exit()

}


/* Semak status akaun */
if ($user['user_status'] !== 'active') {

    $_SESSION['error'] = "Your account is inactive.";

    header("Location: " . BASE_URL . "auth/login.php");
    exit(); // Stop redirect process using exit()

}


/* Simpan remember me */
if (isset($_POST['remember'])) {

    $remember_password =
    base64_encode($password);

    updateData(
        $conn,
        "users",
        [
            "remember_password" => $remember_password
        ],
        [
            "user_id" => $user['user_id']
        ]
    );

} else {

    updateData(
        $conn,
        "users",
        [
            "remember_password" => null
        ],
        [
            "user_id" => $user['user_id']
        ]
    );

}

/* Refresh session */
session_regenerate_id(true);


/* Simpan session user */
$_SESSION['user_id']     = $user['user_id'];
$_SESSION['user_name']   = $user['user_name'];
$_SESSION['email']       = $user['user_email'];

$_SESSION['role_id']     = $user['role_id'];
$_SESSION['division_id'] = $user['division_id'] ?? '';
$_SESSION['unit_id']     = $user['unit_id'] ?? '';
$_SESSION['permissions'] = [];

/* Kekal compatibility lama */
$_SESSION['role']        = $user['role_id'];


/* Update login terakhir */
updateData(
    $conn,
    "users",
    [
        "last_login" => date("Y-m-d H:i:s")
    ],
    [
        "user_id" => $user['user_id']
    ]
);


/* Redirect custom jika ada (SAFE) */
if (!empty($redirect)) {

    $redirect = urldecode($redirect);

    header("Location: " . $redirect);
    exit(); // Stop redirect process using exit()
}

/* Redirect ikut role */
$role = $user['role_id'] ?? 0;

$roleRedirect = [
    1 => "admin/dashboard.php",
    2 => "manager/dashboard.php",
    3 => "staff/dashboard.php"
];

$path = $roleRedirect[$role] ?? "auth/login.php";

header("Location: " . BASE_URL . $path);
exit(); // Stop redirect process using exit()