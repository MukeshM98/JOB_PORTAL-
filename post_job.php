<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if ($_SESSION['role'] !== 'employer') {
    redirect('dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $company = trim($_POST['company']);
    $location = trim($_POST['location']);
    $category = trim($_POST['category']);
    $type = trim($_POST['type']);
    $salary = trim($_POST['salary']);

    if (empty($title) || empty($description) || empty($company) || empty($location) || empty($category) || empty($type)) {
        $error = 'Please fill in all required fields.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO jobs (user_id, title, description, company, location, category, type, salary) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$_SESSION['user_id'], $title, $description, $company, $location, $category, $type, $salary])) {
            $success = 'Job posted successfully!';
        } else {
            $error = 'Failed to post the job. Please try again.';
        }
    }
}

require_once 'header.php';
?>

<div style="max-width: 800px; margin: 0 auto; background: var(--card-bg); padding: 2.5rem; border-radius: 0.5rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
    <h2 style="margin-bottom: 2rem; border-bottom: 1px solid var(--border); padding-bottom: 1rem;">Post a New Job</h2>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?> <a href="dashboard.php" style="text-decoration: underline;">Go to Dashboard</a></div>
    <?php endif; ?>

    <form method="POST" action="post_job.php">
        <div class="form-group">
            <label class="form-label" for="title">Job Title *</label>
            <input type="text" id="title" name="title" class="form-control" required placeholder="e.g. Senior Software Engineer">
        </div>
        
        <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem;">
            <div style="flex: 1;">
                <label class="form-label" for="company">Company Name *</label>
                <input type="text" id="company" name="company" class="form-control" required>
            </div>
            <div style="flex: 1;">
                <label class="form-label" for="location">Location *</label>
                <input type="text" id="location" name="location" class="form-control" required placeholder="e.g. New York, NY or Remote">
            </div>
        </div>

        <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem;">
            <div style="flex: 1;">
                <label class="form-label" for="category">Category *</label>
                <select id="category" name="category" class="form-control" required>
                    <option value="">Select Category</option>
                    <option value="IT & Software">IT & Software</option>
                    <option value="Design & Creative">Design & Creative</option>
                    <option value="Sales & Marketing">Sales & Marketing</option>
                    <option value="Finance">Finance</option>
                    <option value="Healthcare">Healthcare</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div style="flex: 1;">
                <label class="form-label" for="type">Job Type *</label>
                <select id="type" name="type" class="form-control" required>
                    <option value="">Select Type</option>
                    <option value="Full-time">Full-time</option>
                    <option value="Part-time">Part-time</option>
                    <option value="Contract">Contract</option>
                    <option value="Internship">Internship</option>
                </select>
            </div>
            <div style="flex: 1;">
                <label class="form-label" for="salary">Salary Range</label>
                <input type="text" id="salary" name="salary" class="form-control" placeholder="e.g. $80k - $100k">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="description">Job Description *</label>
            <textarea id="description" name="description" class="form-control" rows="8" required placeholder="Describe the responsibilities, requirements, and benefits..."></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="font-size: 1.1rem; padding: 0.75rem 2rem;">Post Job</button>
    </form>
</div>

<?php require_once 'footer.php'; ?>
