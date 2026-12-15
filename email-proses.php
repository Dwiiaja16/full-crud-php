<?php

session_start();

if (!isset($_SESSION['login']) || $_SESSION["level"] != 1) {
    echo "<script>
            alert('Perhatian Anda tidak Punya Hak akses');
            document.location.href = 'login.php';
          </script>";
    exit;
}

use PHPMailer\PHPMailer\PHPMailer;

// Load Composer's autoloader
require 'vendor/autoload.php';

$mail = new PHPMailer(true);

// Server settings
$mail->SMTPDebug  = 0;                                      // Ubah ke 2 jika ingin melihat log debug SMTP
$mail->isSMTP();                                            // Send using SMTP
$mail->Host       = 'smtp.gmail.com';                       // Set the SMTP server to send through
$mail->SMTPAuth   = true;                                   // Enable SMTP authentication
$mail->Username   = 'FebriAja@gmail.com';                  // Ganti dengan Gmail asli saat testing/hosting
$mail->Password   = '12345678';                             // Ganti dengan 16 digit App Password Gmail
$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            // Enable implicit TLS encryption
$mail->Port       = 465;

if (isset($_POST['kirim'])) {
    // Recipients
    $mail->setFrom('emailkamu@gmail.com', 'FebriAja');      // Email harus sama dengan Username di atas
    $mail->addAddress($_POST['email_penerima']);            // Penerima dari input form

    // Content
    $mail->isHTML(true);
    $mail->Subject = $_POST['subject'];
    $mail->Body    = $_POST['pesan'];

    if ($mail->send()) {
        echo "<script>
                alert('Email Berhasil Dikirimkan');
                document.location.href = 'email.php';
              </script>";
    } else {
        echo "<script>
                alert('Email Gagal Dikirimkan');
                document.location.href = 'email.php';
              </script>";
    }
    exit();
}