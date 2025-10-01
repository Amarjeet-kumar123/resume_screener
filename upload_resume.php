<!DOCTYPE html>
<html>
<head>
    <title>Upload Resume</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f7f9fc;
            padding: 40px 20px;
        }
        .upload-card {
            max-width: 500px;
            margin: 0 auto;
            background: #ffffff;
            padding: 30px 25px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
            font-weight: 600;
        }
        label {
            font-weight: 500;
            margin-top: 10px;
        }
        input[type=text], input[type=email], input[type=file] {
            width: 100%;
            padding: 10px 12px;
            margin: 8px 0 15px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }
        input[type=file] {
            padding: 5px;
        }
        button {
            width: 100%;
            background: #4CAF50;
            color: #fff;
            padding: 12px;
            border-radius: 8px;
            border: none;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #45a049;
        }
        .message {
            margin-top: 15px;
            text-align: center;
            font-size: 15px;
            color: #333;
        }
    </style>
</head>
<body>

<div class="upload-card">
    <h2>Upload Resume</h2>

    <!-- Optional: Message after upload -->
    <?php if(isset($message)) echo "<div class='message'>$message</div>"; ?>

    <form action="save_resume.php" method="POST" enctype="multipart/form-data">
        <label>Full Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Upload Resume (PDF/DOC/DOCX):</label>
        <input type="file" name="resume" accept=".pdf,.doc,.docx" required>

        <label>Job Keywords (comma separated):</label>
        <input type="text" name="job_keywords" placeholder="e.g. Python, PHP, SQL, ML" required>

        <button type="submit">Upload & Score</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
