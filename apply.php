<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['job_id'])) {
    if (!isLoggedIn() || $_SESSION['role'] !== 'seeker') {
        redirect('login.php');
    }
    
    $job_id = $_POST['job_id'];
    $user_id = $_SESSION['user_id'];
    
    // Check if already applied
    $check = $pdo->prepare("SELECT id FROM applications WHERE job_id = ? AND user_id = ?");
    $check->execute([$job_id, $user_id]);
    
    if ($check->rowCount() == 0) {
        $stmt = $pdo->prepare("INSERT INTO applications (job_id, user_id) VALUES (?, ?)");
        $stmt->execute([$job_id, $user_id]);
    }
    
    redirect("dashboard.php?success=" . urlencode("Application submitted successfully!"));
} else {
    redirect('jobs.php');
}
