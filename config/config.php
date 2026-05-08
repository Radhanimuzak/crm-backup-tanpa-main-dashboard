<?php

// Enable error reporting for development (disable in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ========================
// PATH AND URL CONFIGURATION
// ========================

// Document root absolute path (server root folder)
define('DOC_ROOT', rtrim($_SERVER['DOCUMENT_ROOT'], '/'));

// Current script directory name (folder of current executing script)
define('CURRENT_FOLDER', basename(dirname($_SERVER['PHP_SELF'])));

// Parent folder name of current folder
define('PARENT_FOLDER', basename(dirname(dirname($_SERVER['PHP_SELF']))));

// System root folder path, assuming it's parent folder under document root
define('SYS_ROOT_PATH', DOC_ROOT . '/' . PARENT_FOLDER . '/');

// ========================
// INCLUDE PATHS
// ========================

define('INCLUDE_PATH', SYS_ROOT_PATH . '/include');
define('FUNCTION_PATH', SYS_ROOT_PATH . '/function');


/* Code from SPV */
// Include required files (adjust relative to SYS_ROOT_PATH)
// require_once INCLUDE_PATH . '/db_conn.php';
// require_once FUNCTION_PATH . '/manageData.php';

/* Tambahan saya
   Guna file config project baru */
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/manageData.php';
require_once __DIR__ . '/mail.php';

/* Fix: bantu VS Code kenal $conn dari database.php */
 /** @var mysqli $conn */
$conn = $conn ?? null;

// ========================
// PAGE & MENU CONFIGURATION
// ========================

/* Code from SPV */
// Get current page filename without extension
//define('CURRENT_PAGE', pathinfo($_SERVER['PHP_SELF'], PATHINFO_FILENAME));

/* Tambahan saya
   Jika page sudah define CURRENT_PAGE sendiri
   jangan define ulang (elak warning) */
if (!defined('CURRENT_PAGE')) {

    define('CURRENT_PAGE', pathinfo($_SERVER['PHP_SELF'], PATHINFO_FILENAME));

}

/* Code from SPV */
// require_once INCLUDE_PATH . '/active-menu.php';

/* Tambahan saya
   Load active-menu ikut lokasi baru dalam includes */
if (file_exists(__DIR__ . '/../includes/active-menu.php')) {

    require_once __DIR__ . '/../includes/active-menu.php';

}

// ========================
// BASE URL CONFIGURATION
// ========================

// Determine protocol (HTTP or HTTPS)
$protocol =
(!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
? "https"
: "http";

// Hostname from HTTP headers
$host = $_SERVER['HTTP_HOST'];

// Extract root folder from current script path (e.g., /myapp/admin/user.php => 'myapp')
$pathParts = explode('/', trim($_SERVER['PHP_SELF'], '/'));
$rootFolder = $pathParts[0] ?? '';

// Construct base URL up to root folder
if (!defined('BASE_URL')) {

    define('BASE_URL', "{$protocol}://{$host}/{$rootFolder}/");

}

// ========================
// SESSION CONFIGURATION
// ========================

/* Tambahan saya
   Start session jika belum aktif */
if (session_status() === PHP_SESSION_NONE) {

    session_start();

}

/* Tambahan saya
   Simpan session jadi constant
   Supaya mudah guna dalam page lain */
if (isset($_SESSION['user_name'])) {

    if (!defined('USER_NAME')) {
        define('USER_NAME', $_SESSION['user_name'] ?? '');
    }

    if (!defined('USER_ID')) {
        define('USER_ID', $_SESSION['user_id'] ?? 0);
    }

    if (!defined('ROLE_ID')) {
        define('ROLE_ID', $_SESSION['role_id'] ?? 0);
    }

    if (!defined('DIVISION_ID')) {
        define('DIVISION_ID', $_SESSION['division_id'] ?? '');
    }

    if (!defined('UNIT_ID')) {
        define('UNIT_ID', $_SESSION['unit_id'] ?? '');
    }

    if (!defined('PERMISSIONS')) {
        define('PERMISSIONS', $_SESSION['permissions'] ?? []);
    }

}

?>