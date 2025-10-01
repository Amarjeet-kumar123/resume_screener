<?php
session_start();
if(!isset($_SESSION['hr_logged_in'])){
    header("Location: login.php");
    exit;
}

include("php/db.php");

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = $_POST['id'];

    // Update status to shortlisted and set shortlisted_date
    $stmt = $conn->prepare("UPDATE resumes SET status='shortlisted', shortlisted_date=NOW() WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    // Optional: you can send email here if needed

    $stmt->close();
    $conn->close();

    // Redirect back to dashboard
    header("Location: dashboard.php");
    exit;
} else {
    // Direct access without POST
    header("Location: dashboard.php");
    exit;
}
?>
