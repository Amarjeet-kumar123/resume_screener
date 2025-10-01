<?php
include("php/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $job_keywords = $_POST['job_keywords']; // New input

    $targetDir = "uploads/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = basename($_FILES["resume"]["name"]);
    $targetFilePath = $targetDir . time() . "_" . $fileName;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
    $allowedTypes = array("pdf", "doc", "docx");

    if (in_array($fileType, $allowedTypes)) {
        if (move_uploaded_file($_FILES["resume"]["tmp_name"], $targetFilePath)) {

            // Insert basic info into DB
            $sql = "INSERT INTO resumes (name, email, file_path) VALUES ('$name', '$email', '$targetFilePath')";
            if ($conn->query($sql) === TRUE) {
                $resume_id = $conn->insert_id;

                // Call Python script with file path + job keywords
                $job_keywords_esc = escapeshellarg($job_keywords); // safe
                $pythonScript = escapeshellcmd("python python/resume_parser_score.py \"$targetFilePath\" $job_keywords_esc");
                $score = shell_exec($pythonScript);
                $score = intval($score);

                // Update DB with score
                $update = "UPDATE resumes SET score=$score WHERE id=$resume_id";
                $conn->query($update);

                // Attractive message
                echo '
                <div style="
                    max-width: 600px;
                    margin: 50px auto;
                    padding: 30px;
                    border-radius: 15px;
                    background: #e0f7fa;
                    text-align: center;
                    font-family: Arial, sans-serif;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                ">
                    <h2 style="color: #00796b; font-size: 28px; margin-bottom: 20px;">
                        🎉 Resume Uploaded Successfully! 🎉
                    </h2>
                    <p style="font-size: 22px; color: #004d40; margin-bottom: 10px;">
                        Score: <strong>' . $score . '</strong>
                    </p>
                    <a href="upload_resume.php" style="
                        display: inline-block;
                        margin-top: 20px;
                        padding: 10px 20px;
                        background: #00796b;
                        color: #fff;
                        text-decoration: none;
                        border-radius: 8px;
                        font-size: 18px;
                    ">Upload Another Resume</a>
                </div>
                ';

            } else {
                echo '<p style="color:red;">Error: ' . $conn->error . '</p>';
            }

        } else {
            echo '<p style="color:red;">Error uploading file.</p>';
        }
    } else {
        echo '<p style="color:red;">Only PDF, DOC, DOCX allowed.</p>';
    }
}
?>
