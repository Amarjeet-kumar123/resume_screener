<!DOCTYPE html>
<html>
<head>
    <title>Resume Screener - Main Page</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Full screen background gradient */
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 50%, #fad0c4 100%);
            font-family: 'Poppins', sans-serif;
        }

        .container-main {
            text-align: center;
            background: rgba(255, 255, 255, 0.95);
            padding: 50px;
            border-radius: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h1 {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 30px;
            color: #333;
        }

        p {
            font-size: 1.2rem;
            margin-bottom: 40px;
            color: #555;
        }

        .btn-role {
            width: 200px;
            height: 60px;
            font-size: 1.2rem;
            margin: 20px;
            border-radius: 15px;
            font-weight: bold;
            color: #fff;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .btn-role:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        /* Candidate button gradient */
        .btn-candidate {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        }

        /* HR button gradient */
        .btn-hr {
            background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);
        }
    </style>
</head>
<body>
<div class="container-main">
    <h1>Welcome to Resume Screener</h1>
    <p>Select your role to continue</p>
    <a href="upload_resume.php" class="btn btn-role btn-candidate">Candidate</a>
    <a href="login.php" class="btn btn-role btn-hr">HR / Admin</a>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
