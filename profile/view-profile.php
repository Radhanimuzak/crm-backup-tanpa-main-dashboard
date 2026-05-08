<?php

require_once __DIR__ . "/../config/config.php"; 
require_once __DIR__ . "/../config/auth-check.php"; 

/* USER SESSION */
$user_id = USER_ID;
// Guna constant dari config.php

/* USER PROFILE */
$result = selectDataWithJoin(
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
// Guna manageData untuk ambil profile user + join role, division, unit

$profile = $result->fetch_assoc() ?? [];
// Ambil data pertama, kalau kosong return array kosong (elak error)


/* IMAGE PATH */
/*
Tidak guna manageData sebab:
- Ini bukan data database
- Ini check file server (file_exists, filemtime)
- manageData hanya untuk query SQL sahaja
*/
$imgPath =
__DIR__ .
"/../assets/img/profile/" .
$user_id .
".jpg";
// Path sebenar file dalam server

$imgVersion =
file_exists($imgPath)
? filemtime($imgPath)
: time();
// Kalau file wujud → guna last modified (cache busting)
// Kalau tak → guna masa sekarang (elak cache lama)


/* IMAGE PROFILE */
$imgPath =
__DIR__ .
"/../assets/img/profile/" .
$user_id .
".jpg";
// NOTE: Path ini duplicate, boleh reuse dari atas (boleh improve)

$has_image = file_exists($imgPath);
// Check sama ada gambar user wujud atau tak

if ($has_image) {

    $profile_img =
    BASE_URL .
    "assets/img/profile/" .
    $user_id .
    ".jpg?v=" .
    filemtime($imgPath);
    // Generate URL gambar + version (elak cache browser)
}


$first_letter = strtoupper(
    substr($profile['user_name'] ?? 'U', 0, 1)
);
// Ambil huruf pertama nama user (fallback 'U' kalau kosong)
// untuk avatar default
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>View Profile</title>

<?php include __DIR__ . "/../includes/header.php"; ?>

<style>

.profile-container{
    max-width:900px;
    margin:0 auto;
}

.profile-card{
    background:#fff;
    border-radius:14px;
    padding:35px;
    box-shadow:0 6px 20px rgba(0,0,0,.06);
}

.profile-header{
    text-align:center;
    margin-bottom:30px;
}

.profile-avatar{
    width:130px;
    height:130px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid #f1f5f9;
    cursor:pointer;
    transition:.3s;
}

.profile-avatar:hover{
    transform:scale(1.05);
}

.profile-name{
    font-size:22px;
    font-weight:600;
    margin-top:15px;
}

.profile-role{
    display:inline-block;
    margin-top:5px;
    padding:5px 14px;
    border-radius:20px;
    background:#e7f1ff;
    color:#0d6efd;
    font-size:13px;
}

.section-title{
    font-weight:600;
    margin:25px 0 15px;
}

.info-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
}

.info-item{
    background:#f9fafb;
    padding:12px 15px;
    border-radius:8px;
}

.info-label{
    font-size:12px;
    color:#6b7280;
}

.info-value{
    font-weight:600;
    margin-top:3px;
}

.image-modal{
    display:none;
    position:fixed;
    inset:0;
    z-index:999;
    padding-top:80px;
    text-align:center;
    background:rgba(0,0,0,.8);
}

.image-modal img{
    max-width:400px;
    border-radius:10px;
}

.btn-kai-dark{
    background:#2a2f5b;
    border:none;
    color:#fff;
    height:48px;
    font-weight:500;
}

#closeModal:hover{
    color:#ccc;
}

.profile-avatar-ui{
    width:130px;
    height:130px;
    border-radius:50%;
    background:#2a2f5b;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:48px;
    font-weight:700;
    margin:0 auto;
    border:4px solid #f1f5f9;
    cursor:pointer;
    transition:.3s;
}

.profile-avatar-ui:hover{
    transform:scale(1.05);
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
                    View Profile
                </h3>

            </div>

            <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">

                <div class="profile-container">
                <div class="profile-card">

                    <div class="profile-header">

                        <?php if ($has_image): ?>

                            <img
                                id="profileImg"
                                src="<?= $profile_img; ?>"
                                class="profile-avatar">

                            <?php else: ?>

                            <div
                                id="profileImg"
                                class="profile-avatar-ui">

                                <?= $first_letter ?>

                            </div>

                        <?php endif; ?>

                        <div class="profile-name">
                            <?= htmlspecialchars($profile['user_fullname'] ?? '-'); ?>
                        </div>

                        <div class="profile-role">
                            <?= htmlspecialchars($profile['role_name'] ?? '-'); ?>
                        </div>

                    </div>

                    <div class="section-title">
                        Personal Information
                    </div>

                    <div class="info-grid">

                        <div class="info-item">
                            <div class="info-label">Full Name</div>
                            <div class="info-value">
                                <?= htmlspecialchars($profile['user_fullname'] ?? '-'); ?>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Phone</div>
                            <div class="info-value">
                                <?= htmlspecialchars($profile['user_mobile_no'] ?? '-'); ?>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Username</div>
                            <div class="info-value">
                                <?= htmlspecialchars($profile['user_name'] ?? '-'); ?>
                            </div>
                        </div>

                    </div>

                    <div class="section-title">
                        Account Information
                    </div>

                    <div class="info-grid">

                        <div class="info-item">
                            <div class="info-label">Email</div>
                            <div class="info-value">
                                <?= htmlspecialchars($profile['user_email'] ?? '-'); ?>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Role</div>
                            <div class="info-value">
                                <?= htmlspecialchars($profile['role_name'] ?? '-'); ?>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Division</div>
                            <div class="info-value">
                                <?= htmlspecialchars($profile['division_name'] ?? '-'); ?>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">Unit</div>
                            <div class="info-value">
                                <?= htmlspecialchars($profile['unit_name'] ?? '-'); ?>
                            </div>
                        </div>

                    </div>

                    <a
                        href="<?= BASE_URL; ?>profile/my-profile.php"
                        class="btn btn-kai-dark mt-4 w-100">
                        Edit Profile
                    </a>

                </div>
                </div>

            </div>
            </div>

        </div>
        </div>

    </div>

</div>

<div id="imgModal" class="image-modal">

    <span
        id="closeModal"
        style="
            position:fixed;
            top:20px;
            right:30px;
            font-size:40px;
            color:#fff;
            cursor:pointer;
            z-index:2000;
        ">
        &times;
    </span>

    <img id="modalImg">

</div>

<script src="<?= BASE_URL; ?>assets/js/core/jquery-3.7.1.min.js"></script>
<script src="<?= BASE_URL; ?>assets/js/core/popper.min.js"></script>
<script src="<?= BASE_URL; ?>assets/js/core/bootstrap.min.js"></script>
<script src="<?= BASE_URL; ?>assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
<script src="<?= BASE_URL; ?>assets/js/kaiadmin.min.js"></script>

<script>

const img      = document.getElementById("profileImg");
const modal    = document.getElementById("imgModal");
const modalImg = document.getElementById("modalImg");
const closeBtn = document.getElementById("closeModal");

img.onclick = function () {

    if (this.tagName === "IMG") {

        modal.style.display = "block";
        modalImg.src = this.src;

    }

};

closeBtn.onclick = function () {

    modal.style.display = "none";

};

modal.addEventListener("click", function(e){

    if (e.target === modal) {

        modal.style.display = "none";

    }

});

document.addEventListener("keydown", function(e){

    if (e.key === "Escape") {

        modal.style.display = "none";

    }

});

</script>

</body>
</html>