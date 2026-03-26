<?php
require_once 'config.php';
require_once 'header.php';

if (!isLoggedIn() || $_SESSION['role'] !== 'employer') {
    redirect('dashboard.php');
}

if (!isset($_GET['job_id'])) {
    redirect('dashboard.php');
}

$job_id = $_GET['job_id'];
$user_id = $_SESSION['user_id'];

// Verify ownership
$stmt = $pdo->prepare("SELECT title FROM jobs WHERE id = ? AND user_id = ?");
$stmt->execute([$job_id, $user_id]);
$job = $stmt->fetch();

if (!$job) {
    redirect('dashboard.php');
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['app_id'], $_POST['status'])) {
    $stmt = $pdo->prepare("UPDATE applications SET status = ? WHERE id = ? AND job_id = ?");
    $stmt->execute([$_POST['status'], $_POST['app_id'], $job_id]);
    redirect("applicants.php?job_id=$job_id&success=" . urlencode("Status updated to " . ucfirst($_POST['status'])));
}

// Fetch applicants
$stmt = $pdo->prepare("
    SELECT a.*, u.username, u.email 
    FROM applications a 
    JOIN users u ON a.user_id = u.id 
    WHERE a.job_id = ? ORDER BY a.applied_at DESC
");
$stmt->execute([$job_id]);
$applicants = $stmt->fetchAll();
?>

<div class="dashboard-header">
    <div>
        <h2>Applicants for <?php echo htmlspecialchars($job['title']); ?></h2>
        <a href="dashboard.php" style="color: var(--primary); text-decoration: none; font-weight: 500;">&larr; Back to Dashboard</a>
    </div>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Applicant Name</th>
                <th>Email Contact</th>
                <th>Applied On</th>
                <th>Status</th>
                <th>Update Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($applicants) > 0): ?>
                <?php foreach ($applicants as $app): ?>
                    <tr>
                        <td style="font-weight: 500;"><?php echo htmlspecialchars($app['username']); ?></td>
                        <td><a href="mailto:<?php echo htmlspecialchars($app['email']); ?>" style="text-decoration: underline; color: var(--primary);"><?php echo htmlspecialchars($app['email']); ?></a></td>
                        <td><?php echo date('M d, Y', strtotime($app['applied_at'])); ?></td>
                        <td>
                            <?php 
                            $statusColor = ['pending' => '#f59e0b', 'reviewed' => '#3b82f6', 'accepted' => '#10b981', 'rejected' => '#ef4444'];
                            ?>
                            <span class="badge" style="background-color: <?php echo $statusColor[$app['status']]; ?>20; color: <?php echo $statusColor[$app['status']]; ?>;">
                                <?php echo ucfirst($app['status']); ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" style="display: flex; gap: 0.5rem; align-items: center;">
                                <input type="hidden" name="app_id" value="<?php echo $app['id']; ?>">
                                <select name="status" class="form-control" style="padding: 0.4rem; font-size: 0.875rem; width: auto; margin-bottom: 0;">
                                    <option value="pending" <?php echo $app['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="reviewed" <?php echo $app['status'] == 'reviewed' ? 'selected' : ''; ?>>Reviewed</option>
                                    <option value="accepted" <?php echo $app['status'] == 'accepted' ? 'selected' : ''; ?>>Accepted</option>
                                    <option value="rejected" <?php echo $app['status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                </select>
                                <button type="submit" class="btn btn-primary" style="padding: 0.4rem 0.75rem; font-size: 0.875rem;">Save</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" style="text-align: center; padding: 2rem;">No applicants yet for this job.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'footer.php'; ?>
