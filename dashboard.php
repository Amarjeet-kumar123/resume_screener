<?php
session_start();
if(!isset($_SESSION['hr_logged_in'])){
    header("Location: login.php");
    exit;
}

include("php/db.php");

// Get search query from GET request
$search = "";
if(isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT * FROM resumes 
            WHERE name LIKE '%$search%' 
               OR email LIKE '%$search%' 
               OR file_path LIKE '%$search%' 
            ORDER BY score DESC, upload_date DESC";
} else {
    $sql = "SELECT * FROM resumes ORDER BY score DESC, upload_date DESC";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>HR Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; padding: 20px; }
        .card { border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); padding: 20px; background: #fff; }
        .table th, .table td { vertical-align: middle; }
        .score-high { color: green; font-weight: bold; }
        .score-medium { color: orange; font-weight: bold; }
        .score-low { color: red; font-weight: bold; }
        .search-form { display: flex; gap: 10px; flex-wrap: wrap; }
        .btn-reset { background: #6c757d; color: #fff; }
        .btn-reset:hover { background: #5a6268; color: #fff; }
        .badge-selected { background-color: green; color: #fff; }
        h2 { margin-bottom: 20px; }
    </style>
</head>
<body>
<div class="container">
    <h2 class="text-center mb-4">HR Dashboard - Uploaded Resumes</h2>

    <!-- Search Form -->
    <form method="GET" action="dashboard.php" class="search-form mb-4">
        <input type="text" name="search" class="form-control" style="max-width: 300px;" placeholder="Search by Name, Email, Keyword..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="dashboard.php" class="btn btn-reset">Reset</a>
       
    </form>

    <div class="card">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Resume</th>
                    <th>Score</th>
                    <th>Status</th>
                    <th>Upload Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php if($result->num_rows > 0){ ?>
                <?php while($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row["id"]; ?></td>
                        <td><?php echo $row["name"]; ?></td>
                        <td><?php echo $row["email"]; ?></td>
                        <td><a href="<?php echo $row["file_path"]; ?>" target="_blank" class="btn btn-sm btn-outline-primary">Download</a></td>
                        <td class="<?php
                            if($row['score']>80) echo 'score-high';
                            elseif($row['score']>=50) echo 'score-medium';
                            else echo 'score-low';
                        ?>"><?php echo $row["score"]; ?></td>
                        <td>
                            <?php 
                                if($row['status'] == 'shortlisted'){
                                    echo '<span class="badge badge-selected">Selected</span>';
                                } else {
                                    echo ucfirst($row['status']);
                                }
                            ?>
                        </td>
                        <td><?php echo $row["upload_date"]; ?></td>
                        <td>
                            <?php if($row['status'] != 'shortlisted'){ ?>
                                <form method="POST" action="select_candidate.php" style="margin:0;">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" class="btn btn-success btn-sm">Select</button>
                                </form>
                            <?php } else {
                                echo '-';
                            } ?>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr><td colspan="8" class="text-center">No resumes found.</td></tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
