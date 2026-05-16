<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
require 'php/db.php';

// FIX: Use POST for delete to prevent accidental/malicious GET-triggered deletes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $del_id = (int) $_POST['delete_id'];
    $pdo->prepare("DELETE FROM employees WHERE id = ?")->execute([$del_id]);
    header("Location: view_employee.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password_id'])) {
    $emp_id = (int) $_POST['change_password_id'];
    $new_plain_pw = $_POST['new_password'];
    $new_hashed_pw = password_hash($new_plain_pw, PASSWORD_BCRYPT);
    $pdo->prepare("UPDATE employees SET password = ?, plain_password = ? WHERE id = ?")->execute([$new_hashed_pw, $new_plain_pw, $emp_id]);
    header("Location: view_employee.php?msg=pw_updated");
    exit();
}

$employees = $pdo->query("SELECT * FROM employees ORDER BY date_joined DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Employees - HR AI System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="app-container">
        <?php include 'php/sidebar.php'; ?>
        <main class="main-content">
            <header>
                <h1 class="page-title">Employee Directory</h1>
                <a href="add_employee.php" class="btn btn-primary">+ New Employee</a>
            </header>
            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'pw_updated'): ?>
                <div style="background: rgba(16,185,129,0.2); color: #34D399; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                    ✅ Password updated successfully!
                </div>
            <?php endif; ?>
            <div class="glass-panel table-container animate-fade-in delay-1">
                <table>
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Department</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($employees as $emp): ?>
                            <tr>
                                <td>#<?= htmlspecialchars($emp['employee_id']) ?></td>
                                <td><?= htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']) ?></td>
                                <td><?= htmlspecialchars($emp['email']) ?></td>
                                <td>
                                    <span class="password-field" style="font-family: monospace; background: rgba(255,255,255,0.05); padding: 2px 8px; border-radius: 4px; cursor: pointer;" onclick="this.textContent = this.dataset.revealed === 'true' ? '••••••••' : this.dataset.pw; this.dataset.revealed = this.dataset.revealed === 'true' ? 'false' : 'true';" data-pw="<?= htmlspecialchars($emp['plain_password'] ?? 'N/A') ?>" data-revealed="false">••••••••</span>
                                </td>
                                <td><?= htmlspecialchars($emp['department']) ?></td>
                                <td><?= htmlspecialchars($emp['job_role']) ?></td>
                                <td>
                                    <?php if ($emp['status'] == 'Active'): ?>
                                        <span class="badge badge-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="prediction.php?id=<?= $emp['id'] ?>" class="btn btn-primary"
                                       style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">AI Insight</a>
                                    <!-- FIX: delete via POST form, not a bare GET link -->
                                    <form method="POST" action="" style="display:inline;"
                                          onsubmit="return confirm('Are you sure you want to delete this employee?');">
                                        <input type="hidden" name="delete_id" value="<?= $emp['id'] ?>">
                                        <button type="submit" class="btn btn-danger"
                                                style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">Delete</button>
                                    </form>
                                    <form method="POST" action="" style="display:inline; margin-left: 0.5rem;"
                                          onsubmit="return confirm('Change password for this employee?');">
                                        <input type="hidden" name="change_password_id" value="<?= $emp['id'] ?>">
                                        <input type="text" name="new_password" placeholder="New Password" required
                                               style="padding: 0.25rem; font-size: 0.75rem; width: 100px; border: 1px solid var(--border); border-radius: 4px; background: rgba(255,255,255,0.05); color: var(--text);">
                                        <button type="submit" class="btn btn-primary"
                                                style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">Change</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (count($employees) == 0): ?>
                            <tr>
                                <td colspan="8" class="text-center" style="padding: 2rem;">No employees found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
