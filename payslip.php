<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
require 'php/db.php';

// Validate input — cast to integer immediately
$salary_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$salary_id) {
    header("Location: salary.php?error=invalid_id");
    exit();
}

$stmt = $pdo->prepare("
    SELECT e.first_name, e.last_name, e.email, e.department, e.job_role, s.*
    FROM salary s
    JOIN employees e ON s.employee_id = e.id
    WHERE s.id = ?
");
$stmt->execute([$salary_id]);
$data = $stmt->fetch();

if (!$data) {
    header("Location: salary.php?error=not_found");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payslip — <?= htmlspecialchars($data['first_name'] . ' ' . $data['last_name']) ?></title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .payslip-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            color: #333;
            padding: 3rem;
            border-radius: 8px;
        }

        .payslip-header {
            text-align: center;
            margin-bottom: 2rem;
            border-bottom: 2px solid #ccc;
            padding-bottom: 1rem;
        }

        .payslip-header h2 {
            color: #4F46E5;
        }

        .payslip-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .payslip-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
            color: #333;
        }

        .payslip-table th,
        .payslip-table td {
            padding: 10px;
            text-align: left;
            color: #333;
        }

        .payslip-table th {
            text-align: left;
            border-bottom: 1px solid #ccc;
        }

        .payslip-table .amount {
            text-align: right;
        }

        .payslip-table .deduction {
            text-align: right;
            color: red;
        }

        .payslip-table .total-row {
            border-top: 2px solid #ccc;
            font-weight: bold;
            font-size: 1.2rem;
        }
    </style>
</head>

<body>
    <div class="app-container">
        <?php include 'php/sidebar.php'; ?>

        <main class="main-content">
            <header class="page-header">
                <h1 class="page-title">Generate Payslip</h1>
                <button onclick="window.print()" class="btn btn-primary">Print Payslip</button>
            </header>

            <div class="payslip-container animate-fade-in delay-1">
                <div class="payslip-header">
                    <h2>HR AI System Inc.</h2>
                    <p>Payslip for the month of
                        <?= htmlspecialchars($data['month'] . ' ' . $data['year']) ?>
                    </p>
                </div>

                <div class="payslip-row">
                    <div>
                        <strong>Employee Name:</strong>
                        <?= htmlspecialchars($data['first_name'] . ' ' . $data['last_name']) ?><br>
                        <strong>Department:</strong>
                        <?= htmlspecialchars($data['department']) ?><br>
                        <strong>Role:</strong>
                        <?= htmlspecialchars($data['job_role']) ?>
                    </div>
                </div>

                <table class="payslip-table">
                    <tr>
                        <th>Description</th>
                        <th class="amount">Amount (INR)</th>
                    </tr>
                    <tr>
                        <td>Base Salary</td>
                        <td class="amount">₹<?= number_format($data['base_salary'], 2) ?></td>
                    </tr>
                    <tr>
                        <td>Bonus</td>
                        <td class="amount">₹<?= number_format($data['bonus'], 2) ?></td>
                    </tr>
                    <tr>
                        <td>Deductions</td>
                        <td class="deduction">-₹<?= number_format($data['deductions'], 2) ?></td>
                    </tr>
                    <tr class="total-row">
                        <td>Net Salary</td>
                        <td class="amount">₹<?= number_format($data['net_salary'], 2) ?></td>
                    </tr>
                </table>
            </div>
        </main>
    </div>
</body>

</html>