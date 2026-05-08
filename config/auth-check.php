<?php

/* Mula session jika belum aktif */
if (session_status() === PHP_SESSION_NONE) {

    session_start();
}

/* FUNCTION REDIRECT */
function redirectTo(string $path): void
{
    if (defined('BASE_URL')) {

        header(
            "Location: " .
            BASE_URL .
            ltrim($path, '/')
        );

    } else {

        header(
            "Location: /kaiadmin-lite-1.2.0/" .
            ltrim($path, '/')
        );
    }

    exit(); // Stop redirect process using exit()
}

/* Elak cache page lama */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

/* SEMAK LOGIN */
$current = basename($_SERVER['PHP_SELF']);

/* Senarai page yang TAK PERLU auth login */
$public_pages = [
    'login.php',
    'register.php',
    'reset.php',
    'reset-password.php',
    'set-password.php'
];

if (!isset($_SESSION['user_id']) && !in_array($current, $public_pages)) {

    $redirect = urlencode($_SERVER['REQUEST_URI']);

    redirectTo(
        "auth/login.php?redirect=" .
        $redirect
    );
}

/* SEMAK ROLE PAGE */
if (isset($required_role)) {

    /* Role user dari session */
    $role = 0;

    if (isset($_SESSION['role_id'])) {

        $role = (int) $_SESSION['role_id'];

    } elseif (isset($_SESSION['role'])) {

        $role = (int) $_SESSION['role'];
    }

    /* Jika role tak sama */
    if ($role != (int) $required_role) {

        switch ($role) {

            case 1:
                redirectTo("admin/dashboard.php");
                break;

            case 2:
                redirectTo("manager/dashboard.php");
                break;

            case 3:
                redirectTo("staff/dashboard.php");
                break;

            default:
                redirectTo("auth/login.php");
                break;
        }
    }
}

/* Jika lepas sini:
   user sudah login
   role dibenarkan */
?>

