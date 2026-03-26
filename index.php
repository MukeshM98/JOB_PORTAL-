<?php
require_once 'config.php';
require_once 'header.php';

// Fetch recent jobs
$stmt = $pdo->query("SELECT * FROM jobs ORDER BY posted_at DESC LIMIT 6");
$jobs = $stmt->fetchAll();
?>

<?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'employer'): ?>
    <div class="hero">
        <h1>Employer Portal</h1>
        <p>Manage your job postings and find the best candidates.</p>
        <a href="dashboard.php" class="btn btn-primary" style="font-size: 1.25rem; padding: 0.75rem 2rem;">Go to Dashboard</a>
    </div>
<?php else: ?>
    <div class="hero">
        <h1>Find Your Dream Job Today</h1>
        <p>Discover thousands of job opportunities to take your career to the next level.</p>
        <a href="jobs.php" class="btn btn-primary" style="font-size: 1.25rem; padding: 0.75rem 2rem;">Browse All Jobs</a>
    </div>
<?php endif; ?>

<div class="section-title" style="margin-bottom: 2rem;">
    <h2>Latest Job Postings</h2>
</div>

<div class="job-grid">
    <?php if(count($jobs) > 0): ?>
        <?php foreach($jobs as $job): ?>
            <div class="job-card">
                <h3 class="job-title"><?php echo htmlspecialchars($job['title']); ?></h3>
                <div class="job-company"><?php echo htmlspecialchars($job['company']); ?></div>
                <div class="job-meta">
                    <span class="badge"><?php echo htmlspecialchars($job['location']); ?></span>
                    <span class="badge" style="background-color: #fce7f3; color: #db2777;"><?php echo htmlspecialchars($job['type']); ?></span>
                    <span class="badge" style="background-color: #d1fae5; color: #059669;"><?php echo htmlspecialchars($job['category']); ?></span>
                </div>
                <p style="color: var(--text-muted); margin-bottom: 1.5rem; font-size: 0.9rem; line-height: 1.5;">
                    <?php echo htmlspecialchars(substr($job['description'], 0, 100)) . '...'; ?>
                </p>
                <div class="job-actions">
                    <a href="jobs.php?id=<?php echo $job['id']; ?>" class="btn btn-outline btn-full">View Details</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No jobs found. Be the first to <a href="post_job.php">post a job</a>!</p>
    <?php endif; ?>
</div>

<div style="text-align: center; margin-top: 3rem;">
    <a href="jobs.php" class="btn btn-outline" style="padding: 0.75rem 2rem;">View All Jobs</a>
</div>

<?php require_once 'footer.php'; ?>
