<?php
require_once 'config.php';

// Check if viewing a single job
if (isset($_GET['id'])) {
    $job_id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT jobs.*, users.email as employer_email FROM jobs JOIN users ON jobs.user_id = users.id WHERE jobs.id = ?");
    $stmt->execute([$job_id]);
    $job = $stmt->fetch();

    if (!$job) {
        redirect('jobs.php');
    }

    require_once 'header.php';
    ?>
    <div style="max-width: 800px; margin: 0 auto; background: var(--card-bg); padding: 2.5rem; border-radius: 0.5rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
        <h1 style="margin-bottom: 0.5rem; font-size: 2.5rem;"><?php echo htmlspecialchars($job['title']); ?></h1>
        <div style="font-size: 1.25rem; color: var(--text-muted); margin-bottom: 1.5rem;">
            <?php echo htmlspecialchars($job['company']); ?>
        </div>
        
        <div style="display: flex; gap: 1rem; flex-wrap: wrap; margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--border);">
            <div style="background: var(--bg-color); padding: 1rem; border-radius: 0.5rem; flex: 1; min-width: 150px;">
                <div style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Location</div>
                <div style="font-weight: 600;"><?php echo htmlspecialchars($job['location']); ?></div>
            </div>
            <div style="background: var(--bg-color); padding: 1rem; border-radius: 0.5rem; flex: 1; min-width: 150px;">
                <div style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Job Type</div>
                <div style="font-weight: 600;"><?php echo htmlspecialchars($job['type']); ?></div>
            </div>
            <div style="background: var(--bg-color); padding: 1rem; border-radius: 0.5rem; flex: 1; min-width: 150px;">
                <div style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Salary</div>
                <div style="font-weight: 600;"><?php echo $job['salary'] ? htmlspecialchars($job['salary']) : 'Not specified'; ?></div>
            </div>
        </div>

        <div style="margin-bottom: 2.5rem;">
            <h3 style="margin-bottom: 1rem; font-size: 1.5rem;">Job Description</h3>
            <div style="line-height: 1.7; color: var(--text-main); white-space: pre-line;">
                <?php echo htmlspecialchars($job['description']); ?>
            </div>
        </div>

        <div style="text-align: center; padding-top: 2rem; border-top: 1px solid var(--border);">
            <?php if (!isLoggedIn()): ?>
                <a href="login.php" class="btn btn-primary" style="font-size: 1.25rem; padding: 1rem 3rem;">Login to Apply</a>
            <?php elseif ($_SESSION['role'] === 'employer'): ?>
                <div class="alert alert-danger" style="display: inline-block;">Employers cannot apply for jobs.</div>
            <?php else: ?>
                <?php
                // Check if already applied
                $check = $pdo->prepare("SELECT id FROM applications WHERE job_id = ? AND user_id = ?");
                $check->execute([$job['id'], $_SESSION['user_id']]);
                if ($check->rowCount() > 0):
                ?>
                    <button class="btn btn-outline" style="font-size: 1.25rem; padding: 1rem 3rem;" disabled>Already Applied</button>
                <?php else: ?>
                    <form method="POST" action="apply.php" style="display:inline;">
                        <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                        <button type="submit" class="btn btn-primary" style="font-size: 1.25rem; padding: 1rem 3rem;">Apply Now</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
    <?php
    require_once 'footer.php';
    exit;
}

// Handling filtering
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$location = isset($_GET['location']) ? trim($_GET['location']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$type = isset($_GET['type']) ? trim($_GET['type']) : '';

$query = "SELECT * FROM jobs WHERE 1=1";
$params = [];

if ($search !== '') {
    $query .= " AND (title LIKE ? OR company LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($location !== '') {
    $query .= " AND location LIKE ?";
    $params[] = "%$location%";
}
if ($category !== '') {
    $query .= " AND category = ?";
    $params[] = $category;
}
if ($type !== '') {
    $query .= " AND type = ?";
    $params[] = $type;
}

$query .= " ORDER BY posted_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$jobs = $stmt->fetchAll();

require_once 'header.php';
?>

<div class="section-title" style="margin-bottom: 2rem;">
    <h2>Browse Jobs</h2>
    <p style="color: var(--text-muted); margin-top: 0.5rem;">Find the best jobs that match your skills.</p>
</div>

<!-- Filter Section -->
<div class="filter-section">
    <form method="GET" action="jobs.php" class="filter-form" style="flex-wrap: wrap;">
        <div class="form-group" style="flex: 1; min-width: 200px;">
            <label class="form-label">Search Keyword</label>
            <input type="text" name="search" class="form-control" placeholder="Job title or company..." value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <div class="form-group" style="flex: 1; min-width: 200px;">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control" placeholder="City, state, or Remote" value="<?php echo htmlspecialchars($location); ?>">
        </div>
        <div class="form-group" style="flex: 1; min-width: 200px;">
            <label class="form-label">Category</label>
            <select name="category" class="form-control">
                <option value="">All Categories</option>
                <option value="IT & Software" <?php echo $category === 'IT & Software' ? 'selected' : ''; ?>>IT & Software</option>
                <option value="Design & Creative" <?php echo $category === 'Design & Creative' ? 'selected' : ''; ?>>Design & Creative</option>
                <option value="Sales & Marketing" <?php echo $category === 'Sales & Marketing' ? 'selected' : ''; ?>>Sales & Marketing</option>
                <option value="Finance" <?php echo $category === 'Finance' ? 'selected' : ''; ?>>Finance</option>
                <option value="Healthcare" <?php echo $category === 'Healthcare' ? 'selected' : ''; ?>>Healthcare</option>
                <option value="Other" <?php echo $category === 'Other' ? 'selected' : ''; ?>>Other</option>
            </select>
        </div>
        <div class="form-group" style="flex: 1; min-width: 200px;">
            <label class="form-label">Job Type</label>
            <select name="type" class="form-control">
                <option value="">All Types</option>
                <option value="Full-time" <?php echo $type === 'Full-time' ? 'selected' : ''; ?>>Full-time</option>
                <option value="Part-time" <?php echo $type === 'Part-time' ? 'selected' : ''; ?>>Part-time</option>
                <option value="Contract" <?php echo $type === 'Contract' ? 'selected' : ''; ?>>Contract</option>
                <option value="Internship" <?php echo $type === 'Internship' ? 'selected' : ''; ?>>Internship</option>
            </select>
        </div>
        <div class="form-group" style="flex: 0 0 auto;">
            <button type="submit" class="btn btn-primary" style="height: 42px; padding: 0 1.5rem;">Filter</button>
            <?php if ($search || $location || $category || $type): ?>
                <a href="jobs.php" class="btn btn-outline" style="height: 42px; line-height: 42px; padding: 0 1.5rem; display: inline-block; vertical-align: top;">Clear</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Job Listings -->
<div class="job-grid">
    <?php if (count($jobs) > 0): ?>
        <?php foreach ($jobs as $job): ?>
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
        <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; background: var(--card-bg); border-radius: 0.5rem; border: 1px solid var(--border);">
            <h3 style="margin-bottom: 0.5rem;">No jobs found</h3>
            <p style="color: var(--text-muted);">Try adjusting your search filters to find what you're looking for.</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>
