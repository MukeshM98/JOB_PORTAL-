<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$success = '';
$error = '';

require_once 'header.php';
?>

<div class="dashboard-header">
    <div>
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <p style="color: var(--text-muted); margin-top: 0.5rem;">
            <?php echo $role === 'employer' ? 'Manage your job postings below.' : 'Track your job applications below.'; ?>
        </p>
    </div>
    <?php if ($role === 'employer'): ?>
        <a href="post_job.php" class="btn btn-primary">Post a New Job</a>
    <?php endif; ?>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
<?php endif; ?>

<?php if ($role === 'employer'): ?>
    <?php
    // Employer view
    if (isset($_GET['delete'])) {
        $delete_id = $_GET['delete'];
        $stmt = $pdo->prepare("DELETE FROM jobs WHERE id = ? AND user_id = ?");
        if ($stmt->execute([$delete_id, $user_id])) {
            echo '<div class="alert alert-success" style="margin-bottom: 1.5rem;">Job deleted successfully.</div>';
        }
    }
    
    // Analytics Queries
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM jobs WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $total_jobs = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE job_id IN (SELECT id FROM jobs WHERE user_id = ?)");
    $stmt->execute([$user_id]);
    $total_apps = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE status = 'pending' AND job_id IN (SELECT id FROM jobs WHERE user_id = ?)");
    $stmt->execute([$user_id]);
    $pending_apps = $stmt->fetchColumn();
    ?>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
        <div style="background: var(--card-bg); padding: 1.5rem; border-radius: 0.5rem; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <div style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem; font-weight: 500;">Total Jobs Posted</div>
            <div style="font-size: 2rem; font-weight: 700; color: var(--primary);"><?php echo $total_jobs; ?></div>
        </div>
        <div style="background: var(--card-bg); padding: 1.5rem; border-radius: 0.5rem; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <div style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem; font-weight: 500;">Total Applications Received</div>
            <div style="font-size: 2rem; font-weight: 700; color: #10b981;"><?php echo $total_apps; ?></div>
        </div>
        <div style="background: var(--card-bg); padding: 1.5rem; border-radius: 0.5rem; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <div style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.5rem; font-weight: 500;">Pending Applications</div>
            <div style="font-size: 2rem; font-weight: 700; color: #f59e0b;"><?php echo $pending_apps; ?></div>
        </div>
    </div>
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h3 style="font-size: 1.25rem;">Your Posted Jobs</h3>
    </div>

    <?php
    $stmt = $pdo->prepare("
        SELECT j.*, 
        (SELECT COUNT(*) FROM applications WHERE job_id = j.id) as app_count 
        FROM jobs j WHERE j.user_id = ? ORDER BY j.posted_at DESC
    ");
    $stmt->execute([$user_id]);
    $jobs = $stmt->fetchAll();
    ?>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Job Title</th>
                    <th>Location</th>
                    <th>Type</th>
                    <th>Applicants</th>
                    <th>Posted On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($jobs) > 0): ?>
                    <?php foreach ($jobs as $job): ?>
                        <tr>
                            <td style="font-weight: 500; font-size: 1.1rem;"><?php echo htmlspecialchars($job['title']); ?></td>
                            <td><?php echo htmlspecialchars($job['location']); ?></td>
                            <td><span class="badge"><?php echo htmlspecialchars($job['type']); ?></span></td>
                            <td>
                                <a href="applicants.php?job_id=<?php echo $job['id']; ?>" class="badge" style="background: var(--primary); color: white; text-decoration: none; padding: 0.4rem 0.8rem;">
                                    <?php echo $job['app_count']; ?> Applicants
                                </a>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($job['posted_at'])); ?></td>
                            <td>
                                <a href="jobs.php?id=<?php echo $job['id']; ?>" class="btn btn-outline" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">View</a>
                                <a href="dashboard.php?delete=<?php echo $job['id']; ?>" class="btn btn-danger" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; margin-left: 0.5rem;" onclick="return confirm('Are you sure you want to delete this job?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align: center; padding: 2rem;">You haven't posted any jobs yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

<?php else: ?>
    <?php
    // Seeker view
    $stmt = $pdo->prepare("
        SELECT a.*, j.title, j.company, j.location 
        FROM applications a 
        JOIN jobs j ON a.job_id = j.id 
        WHERE a.user_id = ? ORDER BY a.applied_at DESC
    ");
    $stmt->execute([$user_id]);
    $applications = $stmt->fetchAll();
    ?>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Job Title</th>
                    <th>Company</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Applied On</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($applications) > 0): ?>
                    <?php foreach ($applications as $app): ?>
                        <tr>
                            <td style="font-weight: 500; font-size: 1.1rem;"><?php echo htmlspecialchars($app['title']); ?></td>
                            <td><?php echo htmlspecialchars($app['company']); ?></td>
                            <td><?php echo htmlspecialchars($app['location']); ?></td>
                            <td>
                                <?php 
                                $statusColor = ['pending' => '#f59e0b', 'reviewed' => '#3b82f6', 'accepted' => '#10b981', 'rejected' => '#ef4444'];
                                ?>
                                <span class="badge" style="background-color: <?php echo $statusColor[$app['status']]; ?>20; color: <?php echo $statusColor[$app['status']]; ?>;">
                                    <?php echo ucfirst($app['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($app['applied_at'])); ?></td>
                            <td>
                                <a href="jobs.php?id=<?php echo $app['job_id']; ?>" class="btn btn-outline" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">View Job</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align: center; padding: 2rem;">You haven't applied to any jobs yet. Browse <a href="jobs.php">Jobs</a> to get started.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once 'footer.php'; ?>
