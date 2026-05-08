<?php

/* ERROR REPORT (DEV) */
error_reporting(E_ALL);
ini_set('display_errors', 1);
// Aktifkan error untuk development (production kena OFF)


require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/auth-check.php";



/* USER LOGIN */
$user_id = (int) (
    $_SESSION['user_id']
    ?? 0
);
// Ambil user_id dari session
// NOTE: Boleh guna USER_ID dari config (lagi clean)


/* AMBIL DATA PROFILE */
$query = selectDataWithJoin(
    $conn,
    "users u",
    "
        u.*,
        r.role_name,
        d.division_name,
        un.unit_name
    ",
    [
        "LEFT JOIN roles r USING (role_id)",
        "LEFT JOIN divisions d USING (division_id)",
        "LEFT JOIN units un USING (unit_id)"
    ],
    [
        "u.user_id" => $user_id
    ],
    "i"
);
// Guna manageData untuk ambil profile + join table lain

$profile = $query->fetch_assoc();
// Ambil data user


/* JIKA TIADA USER */
if (!$profile) {

    die("User not found");
}
// Safety check kalau data tak jumpa


/* UPDATE PROFILE */
if (isset($_POST['update_profile'])) {

    $fullname = trim($_POST['user_fullname'] ?? '');
    $phone    = trim($_POST['user_mobile_no'] ?? '');
    $username = trim($_POST['user_name'] ?? '');
    // Ambil input dari form (trim buang space lebihan)

    updateData(
        $conn,
        "users",
        [
            "user_fullname"  => $fullname,
            "user_name"      => $username,
            "user_mobile_no" => $phone,
            "updated_at"     => date("Y-m-d H:i:s")
        ],
        [
            "user_id" => $user_id
        ]
    );
    // Update database guna manageData


    /*
    TAK guna manageData sebab:
    - Ini proses upload file (bukan database)
    - Guna $_FILES, mkdir, imagecreate
    */
    if (!empty($_FILES['user_image']['name'])) {

        $folder =
        __DIR__ .
        "/../assets/img/profile/";
        // Folder simpan gambar

        if (!is_dir($folder)) {

            mkdir($folder, 0777, true);
        }
        // Create folder kalau belum ada

        $tmp = $_FILES['user_image']['tmp_name'];

        $image_info = getimagesize($tmp);

        if ($image_info === false) {

            echo "<script>
                alert('File is not image');
                window.location='" . BASE_URL . "profile/my-profile.php';
            </script>";

            exit(); // Stop redirect process using exit()
        }
        // Validate file betul image

        $mime = $image_info['mime'];

        if ($mime === "image/jpeg") {

            $image = imagecreatefromjpeg($tmp);

        } elseif ($mime === "image/png") {

            $image = imagecreatefrompng($tmp);

        } else {

            echo "<script>
                alert('Only JPG / PNG allowed');
                window.location='" . BASE_URL . "profile/my-profile.php';
            </script>";

            exit(); // Stop redirect process using exit()
        }
        // Support hanya JPG & PNG

        $image_name = $user_id . ".jpg";
        // Simpan guna user_id sebagai nama file

        if (!imagejpeg($image, $folder . $image_name, 90)) {

            echo "<script>
                alert('Failed upload image');
                window.location='" . BASE_URL . "profile/my-profile.php';
            </script>";

            exit(); // Stop redirect process using exit()
        }
        // Convert semua jadi JPG + compress quality 90

        imagedestroy($image);
        // Clear memory
    }

    echo "<script>
        alert('Profile updated successfully');
        window.location='" . BASE_URL . "profile/my-profile.php';
    </script>";
    // Feedback ke user

    exit(); // Stop redirect process using exit()
}


/* IMAGE URL */
$imgPath = __DIR__ . "/../assets/img/profile/" . $user_id . ".jpg";
// Path file dalam server

$has_image = file_exists($imgPath);
// Check gambar wujud atau tidak

if ($has_image) {

    $profile_img =
    BASE_URL .
    "assets/img/profile/" .
    $user_id .
    ".jpg?v=" .
    filemtime($imgPath);
    // Generate URL + version (elak cache lama)
}


$first_letter = strtoupper(
    substr($profile['user_name'] ?? 'U', 0, 1)
);
// Ambil huruf pertama nama (fallback U untuk avatar default)

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>My Profile</title>

<?php include __DIR__ . "/../includes/header.php"; ?>

<style>

.profile-container{
    max-width:900px;
    margin:0 auto;
}

.profile-card{
    background:#fff;
    border-radius:12px;
    padding:30px;
    box-shadow:0 4px 12px rgba(0,0,0,.05);
}

.profile-header{
    display:flex;
    align-items:center;
    gap:20px;
    margin-bottom:30px;
}

.profile-avatar{
    width:80px;
    height:80px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #e5e7eb;
}

.profile-name{
    font-size:20px;
    font-weight:600;
}

.profile-role{
    display:inline-block;
    margin-top:5px;
    background:#e7f1ff;
    color:#0d6efd;
    padding:4px 12px;
    border-radius:20px;
    font-size:12px;
}

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.section-title{
    font-weight:600;
    margin:25px 0 10px;
}

.form-actions{
    display:flex;
    justify-content:flex-end;
    gap:10px;
    margin-top:25px;
}

.btn-kai-dark{
    background:#2a2f5b;
    border:none;
    color:#fff;
    height:48px;
    font-weight:500;
}

.profile-avatar-ui{
    width:80px;
    height:80px;
    border-radius:50%;
    background:#2a2f5b;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:32px;
    font-weight:700;
    border:3px solid #e5e7eb;
}

</style>

</head>

<body>

<div class="wrapper">

    <?php include __DIR__ . "/../includes/sidebar.php"; ?>

    <div class="main-panel">

        <?php include __DIR__ . "/../includes/topbar.php"; ?>

        <div class="container">
        <div class="page-inner">

            <div class="page-header">

                <h3 class="fw-bold mb-3">
                    My Profile
                </h3>

            </div>

            <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">

                <div class="profile-container">
                <div class="profile-card">

                    <!-- HEADER -->
                    <div class="profile-header">
                            <?php if ($has_image): ?>

                                <img
                                    id="previewImage"
                                    src="<?= $profile_img; ?>"
                                    class="profile-avatar">

                            <?php else: ?>

                                <div
                                    id="previewImage"
                                    class="profile-avatar-ui">

                                    <?= $first_letter ?>

                                </div>

                            <?php endif; ?>

                        <div>

                            <div class="profile-name">
                                <?= htmlspecialchars(
                                    $profile['user_fullname']
                                ); ?>
                            </div>

                            <div class="profile-role">
                                <?= htmlspecialchars(
                                    $profile['role_name']
                                    ?? 'No Role'
                                ); ?>
                            </div>

                        </div>

                    </div>

                    <!-- FORM -->
                    <form
                        method="POST"
                        enctype="multipart/form-data">

                        <div class="section-title">
                            Personal Information
                        </div>

                        <div class="form-grid">

                            <div>

                                <label>
                                    Full Name
                                </label>

                                <input
                                    type="text"
                                    name="user_fullname"
                                    class="form-control"
                                    value="<?= htmlspecialchars(
                                        $profile['user_fullname']
                                    ); ?>">

                            </div>

                            <div>

                                <label>
                                    Phone
                                </label>

                                <input
                                    type="text"
                                    name="user_mobile_no"
                                    class="form-control"
                                    value="<?= htmlspecialchars(
                                        $profile['user_mobile_no']
                                    ); ?>">

                            </div>

                            <div>

                                <label>
                                    Username
                                </label>

                                <input
                                    type="text"
                                    name="user_name"
                                    class="form-control"
                                    value="<?= htmlspecialchars(
                                        $profile['user_name']
                                    ); ?>">

                            </div>

                        </div>

                        <div class="section-title">
                            Profile Picture
                        </div>

                        <input
                            type="file"
                            name="user_image"
                            class="form-control mb-3"
                            accept="image/jpeg,image/png"
                            onchange="previewFile(this)">

                        <div class="form-actions">

                            <button
                                type="button"
                                class="btn btn-light"
                                onclick="window.location.reload()">

                                Cancel

                            </button>

                            <button
                                type="submit"
                                name="update_profile"
                                class="btn btn-kai-dark">

                                Save Changes

                            </button>

                        </div>

                    </form>

                </div>
                </div>

            </div>
            </div>

        </div>
        </div>

    </div>

</div>

<!-- JS -->
<script src="<?= BASE_URL; ?>assets/js/core/jquery-3.7.1.min.js"></script>
<script src="<?= BASE_URL; ?>assets/js/core/popper.min.js"></script>
<script src="<?= BASE_URL; ?>assets/js/core/bootstrap.min.js"></script>
<script src="<?= BASE_URL; ?>assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
<script src="<?= BASE_URL; ?>assets/js/kaiadmin.min.js"></script>

<script>

/* Preview image */
function previewFile(input){

    let file = input.files[0];

    if(file){

        let reader = new FileReader();

        reader.onload = function(e){

            let preview =
            document.getElementById("previewImage");

            preview.outerHTML =
            `<img
                id="previewImage"
                src="${e.target.result}"
                class="profile-avatar">`;

        }

        reader.readAsDataURL(file);
    }
}
</script>

</body>
</html>