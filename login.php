<?php
session_start();
include("php/db.php");
$msg = "";

if(isset($_POST['login'])){
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username' AND role='hr'";
    $result = $conn->query($sql);

    if($result->num_rows == 1){
        $user = $result->fetch_assoc();
        // Verify password (assuming plain text for simplicity; better to use password_hash)
        if($password == $user['password']){
            $_SESSION['hr_logged_in'] = true;
            $_SESSION['hr_username'] = $user['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $msg = "Incorrect password!";
        }
    } else {
        $msg = "HR not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>HR Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; }
        .login-box { max-width: 400px; margin: 100px auto; padding: 30px; background: #fff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="login-box">
    <h3 class="text-center mb-4">HR Login</h3>
    <?php if($msg != "") echo "<div class='alert alert-danger'>$msg</div>"; ?>
    <form method="POST">
        <div class="mb-3">
            <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
    </form>
</div>
</body>
</html>
