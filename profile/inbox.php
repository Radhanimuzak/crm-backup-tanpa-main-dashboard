<?php

require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../config/auth-check.php";

/* ROLE */
$role = (int) ($_SESSION['role_id'] ?? $_SESSION['role'] ?? 0);

/* ONLY LOGIN USER */
if ($role <= 0) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit(); // Stop redirect process using exit()
}

/* DATA SOURCE */
$messages = [];

/* ADMIN */
if ($role === 1) {

/*
Tidak guna manageData sebab:
- query guna IS NULL
- helper hanya support '='
- jika guna ["role_id" => null]
  helper akan jadi role_id = NULL
*/
    $sql = "
        SELECT
            user_id,
            user_fullname,
            created_at
        FROM users
        WHERE user_status = 'inactive'
        AND role_id IS NULL
        ORDER BY created_at DESC
    ";

    $query = mysqli_query($conn, $sql);

    if ($query && mysqli_num_rows($query) > 0) {

        while ($row = mysqli_fetch_assoc($query)) {

            $messages[] = [
                "icon"  => "fa-user-plus",
                "color" => "#0d6efd",
                "title" => "New User Registration",
                "text"  => $row['user_fullname'] .
                           " waiting for role assignment.",
                "date"  => $row['created_at'],
                "link"  => BASE_URL .
                           "admin/user-role-assignment.php?user_id=" .
                           $row['user_id']
            ];
        }
    }

    $messages[] = [
        "icon"  => "fa-chart-line",
        "color" => "#20c997",
        "title" => "Sales Report Ready",
        "text"  => "Weekly sales report has been generated.",
        "date"  => date("Y-m-d H:i:s", strtotime("-20 minutes")),
        "link"  => "#"
    ];

    $messages[] = [
        "icon"  => "fa-shield-alt",
        "color" => "#ffc107",
        "title" => "Audit Alert",
        "text"  => "System permission changed by manager.",
        "date"  => date("Y-m-d H:i:s", strtotime("-45 minutes")),
        "link"  => "#"
    ];
}
/* STAFF DUMMY DATA MESSAGES INBOX */
elseif ($role === 2) {

    $messages = [

        [
            "icon"  => "fa-tasks",
            "color" => "#0d6efd",
            "title" => "New Task Assigned",
            "text"  => "Follow up 3 pending customers today.",
            "date"  => date("Y-m-d H:i:s", strtotime("-10 minutes")),
            "link"  => "#"
        ],

        [
            "icon"  => "fa-user-friends",
            "color" => "#20c997",
            "title" => "Lead Reminder",
            "text"  => "Contact new lead from website inquiry.",
            "date"  => date("Y-m-d H:i:s", strtotime("-35 minutes")),
            "link"  => "#"
        ],

        [
            "icon"  => "fa-headset",
            "color" => "#fd7e14",
            "title" => "Customer Support",
            "text"  => "Customer ticket updated.",
            "date"  => date("Y-m-d H:i:s", strtotime("-1 hour")),
            "link"  => "#"
        ]
    ];
}

/* MANAGER DUMMY DATA MESSAGES INBOX */
elseif ($role === 3) {

    $messages = [

        [
            "icon"  => "fa-chart-bar",
            "color" => "#0d6efd",
            "title" => "Monthly Report Ready",
            "text"  => "Performance summary available.",
            "date"  => date("Y-m-d H:i:s", strtotime("-15 minutes")),
            "link"  => "#"
        ],

        [
            "icon"  => "fa-check-circle",
            "color" => "#20c997",
            "title" => "Approval Needed",
            "text"  => "2 quotations waiting approval.",
            "date"  => date("Y-m-d H:i:s", strtotime("-40 minutes")),
            "link"  => "#"
        ],

        [
            "icon"  => "fa-exclamation-circle",
            "color" => "#dc3545",
            "title" => "Escalated Case",
            "text"  => "Customer complaint escalated.",
            "date"  => date("Y-m-d H:i:s", strtotime("-2 hours")),
            "link"  => "#"
        ]
    ];
}

$total = count($messages);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Inbox</title>

    <?php include __DIR__ . "/../includes/header.php"; ?>

        <style>

        .page-inner{
            padding-top:25px;
        }

        .inbox-wrap{
            max-width:1050px;
            margin:0 auto;
        }

        .inbox-card{
            background:#fff;
            border-radius:18px;
            box-shadow:0 8px 24px rgba(0,0,0,.05);
            overflow:hidden;
        }

        .inbox-top{
            padding:24px 28px;
            border-bottom:1px solid #eef1f6;
        }

        .inbox-top h4{
            margin:0;
            font-size:28px;
            font-weight:700;
            color:#1d2b53;
        }

        .inbox-top small{
            color:#8a94a6;
        }

        .mail-row{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:20px;
            padding:20px 28px;
            text-decoration:none;
            color:#222;
            border-bottom:1px solid #f1f3f7;
            transition:.2s ease;
        }

        .mail-row:hover{
            background:#f8faff;
            transform:translateX(4px);
        }

        .mail-left{
            display:flex;
            align-items:flex-start;
            gap:16px;
            flex:1;
        }

        .mail-icon{
            width:52px;
            height:52px;
            min-width:52px;
            border-radius:14px;
            display:flex;
            align-items:center;
            justify-content:center;
            color:#fff;
            font-size:18px;
        }

        .mail-content{
            flex:1;
        }

        .mail-subject{
            font-size:16px;
            font-weight:700;
            color:#1d2b53;
            margin-bottom:4px;
        }

        .mail-preview{
            font-size:14px;
            color:#6c757d;
            line-height:1.5;
        }

        .mail-time{
            text-align:right;
            min-width:120px;
            font-size:12px;
            color:#8a94a6;
        }

        .empty-box{
            padding:70px 20px;
            text-align:center;
            color:#9aa4b2;
        }

        .empty-box i{
            font-size:42px;
            margin-bottom:12px;
        }

        @media (max-width:768px){

            .mail-row{
                flex-direction:column;
                align-items:flex-start;
            }

            .mail-time{
                text-align:left;
                min-width:auto;
                margin-left:68px;
            }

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

                    <div class="page-header mb-4">
                        <h3 class="fw-bold mb-0">Inbox</h3>
                    </div>

                    <div class="inbox-wrap">

                        <div class="inbox-card">

                            <div class="inbox-top">
                                <h4>Messages (<?= $total ?>)</h4>
                                <small>Latest updates and notifications</small>
                            </div>

                            <?php if ($total > 0): ?>

                                <?php foreach ($messages as $msg): ?>

                                    <a
                                        href="<?= $msg['link'] ?>"
                                        class="mail-row"
                                    >

                                        <div class="mail-left">

                                            <div
                                                class="mail-icon"
                                                style="background:<?= $msg['color'] ?>;"
                                            >
                                                <i class="fa <?= $msg['icon'] ?>"></i>
                                            </div>

                                            <div class="mail-content">

                                                <div class="mail-subject">
                                                    <?= htmlspecialchars($msg['title']) ?>
                                                </div>

                                                <div class="mail-preview">
                                                    <?= htmlspecialchars($msg['text']) ?>
                                                </div>

                                            </div>

                                        </div>

                                        <div class="mail-time">
                                            <?= date("d M Y", strtotime($msg['date'])) ?>
                                            <br>
                                            <?= date("h:i A", strtotime($msg['date'])) ?>
                                        </div>

                                    </a>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <div class="empty-box">
                                    <i class="fa fa-inbox"></i>
                                    <div>No messages available</div>
                                </div>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>
            </div>

        </div>

    </div>

    <script src="<?= BASE_URL ?>assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="<?= BASE_URL ?>assets/js/core/popper.min.js"></script>
    <script src="<?= BASE_URL ?>assets/js/core/bootstrap.min.js"></script>
    <script src="<?= BASE_URL ?>assets/js/kaiadmin.min.js"></script>

</body>
</html>