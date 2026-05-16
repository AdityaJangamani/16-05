<?php
session_name('emp_sess');
session_start();
if (!isset($_SESSION['employee_id'])) {
    header("Location: employee_login.php");
    exit();
}
require 'php/db.php';

$emp_id = $_SESSION['employee_id'];

// Handle Sign In / Sign Off toggle
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['toggle_status'])) {
    $current_status = $_POST['current_status'];
    $new_status = ($current_status === 'Active') ? 'Inactive' : 'Active';
    $stmt_update = $pdo->prepare("UPDATE employees SET status = ? WHERE id = ?");
    $stmt_update->execute([$new_status, $emp_id]);

    if ($new_status === 'Active') {
        $today = date('Y-m-d');
        // Insert today as present — IGNORE if already signed in today
        $pdo->prepare("
            INSERT IGNORE INTO attendance_daily (employee_id, date, status)
            VALUES (?, ?, 'present')
        ")->execute([$emp_id, $today]);
    }

    header("Location: employee_dashboard.php");
    exit();
}

// Handle Job Satisfaction update
$sat_msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_satisfaction'])) {
    $new_sat = (int) $_POST['job_satisfaction'];
    if ($new_sat >= 1 && $new_sat <= 5) {
        $stmt_sat = $pdo->prepare("UPDATE employees SET job_satisfaction = ? WHERE id = ?");
        $stmt_sat->execute([$new_sat, $emp_id]);
        $sat_msg = 'success';
        header("Location: employee_dashboard.php?sat=updated");
        exit();
    } else {
        $sat_msg = 'error';
    }
}
if (isset($_GET['sat']) && $_GET['sat'] === 'updated') {
    $sat_msg = 'success';
}

$stmt = $pdo->prepare("
    SELECT e.*, 
           p.productivity_score, p.manager_rating, p.projects_completed,
           s.base_salary, s.net_salary, s.bonus, s.deductions, s.month, s.year, s.id as salary_id
    FROM employees e
    LEFT JOIN performance p ON e.id = p.employee_id
    LEFT JOIN (
        SELECT s1.* FROM salary s1
        INNER JOIN (SELECT employee_id, MAX(id) as max_id FROM salary GROUP BY employee_id) s2
        ON s1.id = s2.max_id
    ) s ON e.id = s.employee_id
    WHERE e.id = ?
");
$stmt->execute([$emp_id]);
$emp = $stmt->fetch();

// Auto-compute years at company from date_joined and keep DB fresh
$joined_dt = new DateTime($emp['date_joined']);
$now_dt = new DateTime();
$diff = $joined_dt->diff($now_dt);
$years_at_company = round($diff->y + ($diff->m / 12), 2);
try {
    $pdo->prepare("UPDATE employees SET years_at_company = ? WHERE id = ?")->execute([$years_at_company, $emp_id]);
} catch (PDOException $e) {
    // Column may not exist yet — run migrate_years.php first
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - HR AI System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="app-container" style="justify-content: center; padding: 2rem;">
        <main class="main-content" style="max-width: 900px; width: 100%;">
            <header style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
                <h1 class="page-title">Welcome, <?= htmlspecialchars($emp['first_name']) ?></h1>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </header>

            <!-- Profile -->
            <div class="glass-panel animate-fade-in" style="padding: 1.5rem; margin-bottom: 1.5rem;">
                <h2 style="margin-bottom: 1rem;">My Profile</h2>
                <p><strong>Name:</strong> <?= htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($emp['email']) ?></p>
                <p><strong>Department:</strong> <?= htmlspecialchars($emp['department']) ?></p>
                <p><strong>Role:</strong> <?= htmlspecialchars($emp['job_role']) ?></p>
                <p><strong>Date Joined:</strong> <?= htmlspecialchars($emp['date_joined']) ?></p>
                <p><strong>Years at Company:</strong> <?= $years_at_company ?> years</p>
                <div style="display: flex; align-items: center; gap: 1rem; margin-top: 10px;">
                    <p style="margin: 0;"><strong>Shift Status:</strong> 
                        <span class="badge <?= $emp['status'] === 'Active' ? 'badge-success' : 'badge-danger' ?>">
                            <?= htmlspecialchars($emp['status']) ?>
                        </span>
                    </p>
                    <form method="POST" action="" style="margin: 0;">
                        <input type="hidden" name="current_status" value="<?= htmlspecialchars($emp['status']) ?>">
                        <button type="submit" name="toggle_status" class="btn <?= $emp['status'] === 'Active' ? 'btn-danger' : 'btn-success' ?>" style="padding: 0.4rem 1rem; font-size: 0.85rem;">
                            <?= $emp['status'] === 'Active' ? 'Sign Off for the Day' : 'Sign In to Job' ?>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Job Satisfaction (Employee Self-Service) -->
            <?php
                $sat_labels = [1 => 'Very Dissatisfied', 2 => 'Dissatisfied', 3 => 'Neutral', 4 => 'Satisfied', 5 => 'Very Satisfied'];
                $current_sat = (int)($emp['job_satisfaction'] ?? 3);
                $sat_colors  = [1 => '#F87171', 2 => '#FB923C', 3 => '#FBBF24', 4 => '#34D399', 5 => '#818CF8'];
                $sat_color   = $sat_colors[$current_sat] ?? '#FBBF24';
            ?>
            <div class="glass-panel animate-fade-in delay-1" style="padding: 1.5rem; margin-bottom: 1.5rem;">
                <h2 style="margin-bottom: 1rem;">My Job Satisfaction</h2>

                <?php if ($sat_msg === 'success'): ?>
                    <div style="background: rgba(16,185,129,0.2); color: #34D399; padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1rem; font-size: 0.9rem;">
                        ✅ Job satisfaction updated successfully!
                    </div>
                <?php elseif ($sat_msg === 'error'): ?>
                    <div style="background: rgba(239,68,68,0.2); color: #F87171; padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1rem; font-size: 0.9rem;">
                        ❌ Invalid value. Please select a rating between 1 and 5.
                    </div>
                <?php endif; ?>

                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                    <span style="font-size: 0.95rem;"><strong>Current Rating:</strong></span>
                    <span style="font-size: 1.5rem; font-weight: 700; color: <?= $sat_color ?>;">
                        <?= $current_sat ?> / 5
                    </span>
                    <span style="font-size: 0.85rem; color: var(--text-muted);">
                        — <?= $sat_labels[$current_sat] ?? 'Unknown' ?>
                    </span>
                </div>

                <!-- Visual bar -->
                <div style="width: 100%; height: 8px; background: var(--surface-light); border-radius: 4px; overflow: hidden; margin-bottom: 1.25rem;">
                    <div style="height: 100%; width: <?= ($current_sat / 5) * 100 ?>%; background: <?= $sat_color ?>; border-radius: 4px; transition: width 0.5s;"></div>
                </div>

                <form method="POST" action="" style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
                    <label style="font-size: 0.9rem; font-weight: 500;">Update your satisfaction:</label>
                    <select name="job_satisfaction" class="form-control" style="width: auto; min-width: 220px;" required>
                        <option value="">-- Select --</option>
                        <option value="1" <?= $current_sat === 1 ? 'selected' : '' ?>>1 — Very Dissatisfied</option>
                        <option value="2" <?= $current_sat === 2 ? 'selected' : '' ?>>2 — Dissatisfied</option>
                        <option value="3" <?= $current_sat === 3 ? 'selected' : '' ?>>3 — Neutral</option>
                        <option value="4" <?= $current_sat === 4 ? 'selected' : '' ?>>4 — Satisfied</option>
                        <option value="5" <?= $current_sat === 5 ? 'selected' : '' ?>>5 — Very Satisfied</option>
                    </select>
                    <button type="submit" name="update_satisfaction" class="btn btn-primary" style="padding: 0.5rem 1.25rem; font-size: 0.85rem;">
                        Save
                    </button>
                </form>
            </div>

            <!-- Salary -->
            <div class="glass-panel animate-fade-in delay-1" style="padding: 1.5rem; margin-bottom: 1.5rem;">
                <h2 style="margin-bottom: 1rem;">My Salary — <?= htmlspecialchars(($emp['month'] ?? 'N/A') . ' ' . ($emp['year'] ?? '')) ?></h2>
                <div class="dashboard-cards">
                    <div class="stat-card glass-panel">
                        <div class="stat-title">Base Salary</div>
                        <div class="stat-value text-primary">₹<?= number_format($emp['base_salary'] ?? 0, 2) ?></div>
                    </div>
                    <div class="stat-card glass-panel">
                        <div class="stat-title">Bonus</div>
                        <div class="stat-value text-success">₹<?= number_format($emp['bonus'] ?? 0, 2) ?></div>
                    </div>
                    <div class="stat-card glass-panel">
                        <div class="stat-title">Deductions</div>
                        <div class="stat-value" style="color:var(--danger)">₹<?= number_format($emp['deductions'] ?? 0, 2) ?></div>
                    </div>
                    <div class="stat-card glass-panel">
                        <div class="stat-title">Net Salary</div>
                        <div class="stat-value text-success">₹<?= number_format($emp['net_salary'] ?? 0, 2) ?></div>
                    </div>
                </div>
                <?php if ($emp['salary_id']): ?>
                    <a href="payslip.php?id=<?= $emp['salary_id'] ?>" class="btn btn-primary" style="margin-top:1rem; display:inline-block;">View Payslip</a>
                <?php endif; ?>
            </div>

            <!-- Attendance History -->
            <?php
            $att_stmt = $pdo->prepare("
                SELECT date, status, signed_in_at
                FROM attendance_daily
                WHERE employee_id = ?
                ORDER BY date DESC
                LIMIT 30
            ");
            $att_stmt->execute([$emp_id]);
            $attendance_records = $att_stmt->fetchAll();
            ?>
            <div class="glass-panel animate-fade-in delay-2" style="padding: 1.5rem; margin-bottom: 1.5rem;">
                <h2 style="margin-bottom: 1rem;">My Attendance History</h2>
                    <?php if (count($attendance_records) > 0): ?>
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr>
                                <th style="padding: 0.75rem; text-align: left; border-bottom: 1px solid var(--border); color: var(--text-muted); font-size: 0.85rem;">Date</th>
                                <th style="padding: 0.75rem; text-align: left; border-bottom: 1px solid var(--border); color: var(--text-muted); font-size: 0.85rem;">Day</th>
                                <th style="padding: 0.75rem; text-align: left; border-bottom: 1px solid var(--border); color: var(--text-muted); font-size: 0.85rem;">Status</th>
                                <th style="padding: 0.75rem; text-align: left; border-bottom: 1px solid var(--border); color: var(--text-muted); font-size: 0.85rem;">Signed In At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($attendance_records as $att): ?>
                                <tr>
                                    <td style="padding: 0.75rem; border-bottom: 1px solid var(--border); font-weight: 600;">
                                        <?= date('d M Y', strtotime($att['date'])) ?>
                                    </td>
                                    <td style="padding: 0.75rem; border-bottom: 1px solid var(--border); color: var(--text-muted); font-size: 0.85rem;">
                                        <?= date('l', strtotime($att['date'])) ?>
                                    </td>
                                    <td style="padding: 0.75rem; border-bottom: 1px solid var(--border);">
                                        <?php if ($att['status'] === 'present'): ?>
                                            <span style="background: rgba(16,185,129,0.15); color: #34D399; padding: 0.2rem 0.6rem; border-radius: 6px; font-size: 0.8rem; font-weight: 700;">✓ Present</span>
                                        <?php else: ?>
                                            <span style="background: rgba(239,68,68,0.15); color: #F87171; padding: 0.2rem 0.6rem; border-radius: 6px; font-size: 0.8rem; font-weight: 700;">✗ Absent</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="padding: 0.75rem; border-bottom: 1px solid var(--border); font-size: 0.85rem; color: var(--text-muted);">
                                        <?= date('h:i A', strtotime($att['signed_in_at'])) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="color: var(--text-muted); text-align: center; padding: 1rem;">No attendance records available yet.</p>
                <?php endif; ?>
            </div>

            <!-- Performance -->
            <div class="glass-panel animate-fade-in delay-3" style="padding: 1.5rem;">
                <h2 style="margin-bottom: 1rem;">My Performance</h2>
                <div class="dashboard-cards">
                    <div class="stat-card glass-panel">
                        <div class="stat-title">Productivity Score</div>
                        <div class="stat-value text-primary"><?= htmlspecialchars($emp['productivity_score'] ?? 'N/A') ?></div>
                    </div>
                    <div class="stat-card glass-panel">
                        <div class="stat-title">Manager Rating</div>
                        <div class="stat-value text-primary"><?= htmlspecialchars($emp['manager_rating'] ?? 'N/A') ?> / 5</div>
                    </div>
                    <div class="stat-card glass-panel">
                        <div class="stat-title">Projects Completed</div>
                        <div class="stat-value text-success"><?= htmlspecialchars($emp['projects_completed'] ?? 'N/A') ?></div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

