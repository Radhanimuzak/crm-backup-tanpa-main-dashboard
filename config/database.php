<?php

/*
|--------------------------------------------------------------------------
| TIMEZONE SETTING
|--------------------------------------------------------------------------
| System ikut waktu Malaysia
*/

date_default_timezone_set("Asia/Kuala_Lumpur");

/*
|--------------------------------------------------------------------------
| DATABASE CONFIGURATION
|--------------------------------------------------------------------------
*/

/* Database host */
$db_host = "localhost";

/* Username database */
$db_user = "root";

/* Password database */
$db_password = "";

/* Nama database */
$db_name = "crm_system";

/*
|--------------------------------------------------------------------------
| DATABASE CONNECTION
|--------------------------------------------------------------------------
*/

/* Sambung database */
$conn = mysqli_connect(
    $db_host,
    $db_user,
    $db_password,
    $db_name
);

/*
|--------------------------------------------------------------------------
| CONNECTION CHECK
|--------------------------------------------------------------------------
*/

if (!$conn) {

    die(
        "Database connection failed: " .
        mysqli_connect_error()
    );
}

/*
|--------------------------------------------------------------------------
| CONNECTION DEFAULT SETTING
|--------------------------------------------------------------------------
*/

/* Set charset utf8mb4 */
mysqli_set_charset(
    $conn,
    "utf8mb4"
);

?>