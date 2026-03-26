<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">JobPortal.</a>
            <div class="nav-links">
                <?php if(!isLoggedIn()): ?>
                    <a href="index.php">Home</a>
                    <a href="jobs.php">Jobs</a>
                    <a href="contact.php">Contact</a>
                    <a href="login.php" class="btn btn-outline" style="border: none;">Login</a>
                    <a href="register.php" class="btn btn-primary">Register</a>
                <?php elseif(isset($_SESSION['role']) && $_SESSION['role'] === 'employer'): ?>
                    <a href="index.php">Home</a>
                    <a href="dashboard.php">Employer Dashboard</a>
                    <a href="post_job.php" class="btn btn-primary">Post a Job</a>
                    <a href="logout.php" class="btn btn-outline" style="border: none;">Logout</a>
                <?php else: ?>
                    <a href="index.php">Home</a>
                    <a href="jobs.php">Browse Jobs</a>
                    <a href="dashboard.php">My Applications</a>
                    <a href="contact.php">Contact Support</a>
                    <a href="logout.php" class="btn btn-outline" style="border: none;">Logout</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main class="main-content">
