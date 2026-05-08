<?php

/* Base path assets */
$asset_path =
defined('BASE_URL')
? BASE_URL . "assets/"
: "../assets/";

?>

<!-- ================= META ================= -->
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

<!-- ================= WEBFONT ================= -->
<script src="<?= $asset_path; ?>js/plugin/webfont/webfont.min.js"></script>

<script>

WebFont.load({

    google: {
        families: [
            "Public Sans:300,400,500,600,700"
        ]
    },

    custom: {
        families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons"
        ],
        urls: [
            "<?= $asset_path; ?>css/fonts.min.css"
        ]
    },

    active: function () {

        sessionStorage.fonts = true;
    }

});

</script>

<!-- ================= CSS ================= -->
<link rel="stylesheet"href="<?= $asset_path; ?>css/bootstrap.min.css">
<link rel="stylesheet"href="<?= $asset_path; ?>css/plugins.min.css">
<link rel="stylesheet"href="<?= $asset_path; ?>css/kaiadmin.min.css">
<!-- OPTIONAL CUSTOM CSS -->
<link rel="stylesheet"href="<?= $asset_path; ?>css/custom.css">