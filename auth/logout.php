<?php

require_once __DIR__ . "/../config/config.php";

/* Padam semua session */
$_SESSION = [];

/* Padam cookie session jika ada */
if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );

}

/* Destroy session */
session_destroy();

/*  Elak cache lama */
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

/* Kembali ke login */
header("Location: " . BASE_URL . "auth/login.php");
exit(); // Stop redirect process using exit()    

?>