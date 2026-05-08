<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* Ambil library mail */
require __DIR__ . '/mail/PHPMailer.php';
require __DIR__ . '/mail/SMTP.php';
require __DIR__ . '/mail/Exception.php';

/* Function hantar email */
function sendMail($to, $subject, $body)
{
    $mail = new PHPMailer(true);

    /* Guna SMTP */
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;

    /* Email sistem */
    $mail->Username   = 'heitayo3r@gmail.com'; // Tukar dengan emel sistem
    $mail->Password   = 'molcxqytfipokejm';    // Tukar dengan password aplikasi (app password) untuk Gmail

    /* Security */
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    /* Penghantar */
    $mail->setFrom(
        'heitayo3r@gmail.com', // Tukar dengan emel sistem
        'CRM System'
    );

    /* Penerima */
    $mail->addAddress($to);

    /* Isi email */
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $body;

    /* Hantar */
    $mail->send();
}

?>