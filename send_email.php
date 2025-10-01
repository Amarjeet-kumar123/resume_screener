<?php
session_start();
if(!isset($_SESSION['hr_logged_in'])){
    header("Location: login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['resume_id'])){
    header("Location: dashboard.php");
    exit;
}

require 'php/db.php';           // your DB connection
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Get POST data
$resume_id = intval($_POST['resume_id']);
$candidate_email = filter_var($_POST['candidate_email'], FILTER_VALIDATE_EMAIL);
$candidate_name = trim($_POST['candidate_name']);

if(!$candidate_email){
    $_SESSION['flash_error'] = "Invalid email address.";
    header("Location: dashboard.php");
    exit;
}

// 1) Update DB
$update = $conn->prepare("UPDATE resumes SET status='shortlisted', shortlisted_date=NOW() WHERE id=?");
$update->bind_param("i", $resume_id);
$update->execute();
$update->close();

// 2) Send Email
$config = require __DIR__ . '/php/smtp_config.php';
$mail = new PHPMailer(true);

try{
    $mail->isSMTP();
    $mail->Host = $config['host'];
    $mail->SMTPAuth = true;
    $mail->Username = $config['username'];
    $mail->Password = $config['password'];
    $mail->SMTPSecure = $config['smtp_secure'];
    $mail->Port = $config['port'];

    $mail->setFrom($config['from_email'], $config['from_name']);
    $mail->addAddress($candidate_email, $candidate_name);

    $mail->isHTML(true);
    $mail->Subject = "Congratulations! You are shortlisted";
    $mail->Body = "
        <p>Dear " . htmlspecialchars($candidate_name) . ",</p>
        <p>Congratulations! Your application has been <strong>shortlisted</strong> for the next stage.</p>
        <p>Our HR team will contact you shortly with further details regarding the interview.</p>
        <p>Best regards,<br>HR Team</p>
    ";
    $mail->AltBody = "Dear $candidate_name, Your application has been shortlisted. HR will contact you soon.";

    $mail->send();
    $_SESSION['flash_success'] = "Candidate shortlisted and email sent to $candidate_email";
}catch(Exception $e){
    $_SESSION['flash_error'] = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

header("Location: dashboard.php");
exit;
