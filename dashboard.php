<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
require 'php/db.php';

// Get some basic stats
$empCount = $pdo->query("SELECT COUNT(*) FROM employees WHERE status='Active'")->fetchColumn();
$recentHires = $pdo->query("SELECT COUNT(*) FROM employees WHERE date_joined >= DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetchColumn();

// Get AI metrics summary (average prediction stuff)
// In a real scenario, this would aggregate `predictions` table, but we will mock a few aggregated stats visually
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - HR AI System</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="app-container">
        <?php include 'php/sidebar.php'; ?>

        <main class="main-content">
            <header>
                <h1 class="page-title">Dashboard Overview</h1>
                <div class="user-info">
                    <span class="badge badge-success">Admin</span>
                </div>
            </header>

            <div class="dashboard-cards animate-fade-in delay-1">
                <div class="stat-card glass-panel">
                    <div class="stat-title">Active Employees</div>
                    <div class="stat-value text-primary">
                        <?= htmlspecialchars($empCount) ?>
                    </div>
                </div>
                <div class="stat-card glass-panel">
                    <div class="stat-title">New Hires (30 Days)</div>
                    <div class="stat-value text-success">
                        <?= htmlspecialchars($recentHires) ?>
                    </div>
                </div>
                <!-- Static placeholders for UI display -->
                <div class="stat-card glass-panel">
                    <div class="stat-title">High Attrition Risk Employees</div>
                    <div class="stat-value" style="color: var(--warning);">View AI</div>
                </div>
                <div class="stat-card glass-panel">
                    <div class="stat-title">Top Performers</div>
                    <div class="stat-value text-primary">View AI</div>
                </div>
            </div>

            <div class="glass-panel animate-fade-in delay-2" style="padding: 1.5rem; margin-top: 2rem;">
                <h2 style="margin-bottom: 1rem;">System Overview</h2>
                <p style="color: var(--text-muted); line-height: 1.6;">
                    Welcome to the AI-Driven Intelligent Employee Remuneration & Attrition Prediction System.
                    Use the sidebar to navigate through employee management, track attendance and salary,
                    and leverage the Flask Machine Learning API to predict salaries, attrition risks, and intelligent
                    categorizations.
                </p>
                <div style="margin-top: 1.5rem;">
                    <a href="prediction.php" class="btn btn-primary">Run AI Predictions</a>
                </div>
            </div>
        </main>
    </div>
</body>

</html>