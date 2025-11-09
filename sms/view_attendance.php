<?php
// Database connection include
include "db.php";

// Correct SQL query (use actual column name from attendance table)
// Note: Assuming 'attendance_date' is the correct column name for the date.
$sql = "SELECT s.name, a.date, a.status 
        FROM attendance a 
        JOIN students s ON a.student_id = s.id
        ORDER BY a.date DESC, s.name ASC"; // Sorted by date, then name

$result = $conn->query($sql);

// Error handling
if(!$result){
    die("Query Failed: " . htmlspecialchars($conn->error));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Attendance - UMS Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">

    <style>
        /* --- UMS Light Pro Variables & Global --- */
        :root {
            --primary-color: #00bcd4; /* Vibrant Aqua Blue */
            --background-color: #f8f9fa; /* Very light gray background */
            --text-dark: #212529; /* Dark text */
            --border-light: #dee2e6; /* Light border/separator color */
            --info-card-bg: #ffffff;
            --present-green: #28a745;
            --absent-red: #dc3545;
        }
        body {
            background-color: var(--background-color); 
            font-family: 'Inter', sans-serif; 
            color: var(--text-dark);
            padding: 30px 20px;
        }
        .main-card {
            background: var(--info-card-bg);
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 30px;
            max-width: 900px;
            margin: auto;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }
        h2 {
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 25px;
            font-size: 2rem;
            text-align: center;
        }
        /* Custom Table Styling */
        .table-attendance {
            border-radius: 10px;
            overflow: hidden; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .table-attendance thead th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
            vertical-align: middle;
            border: none;
            padding: 15px 12px;
        }
        .table-attendance tbody td {
            vertical-align: middle;
            border-top: 1px solid var(--border-light);
            padding: 12px;
        }
        .table-attendance tbody tr:nth-child(even) {
            background-color: #f7f7f7;
        }
        .table-attendance tbody tr:hover {
            background-color: #e9ecef;
        }

        /* Status Colors */
        .status-present {
            color: var(--present-green);
            font-weight: 600;
        }
        .status-absent {
            color: var(--absent-red);
            font-weight: 600;
        }
        .btn-back-ums {
            background-color: #6c757d;
            border-color: #6c757d;
            color: white;
            font-weight: 500;
            border-radius: 8px;
            padding: 8px 16px;
            text-decoration: none;
        }
        .btn-back-ums:hover {
            background-color: #545b62;
            border-color: #545b62;
        }
    </style>
</head>
<body>
    <div class="main-card">
        <h2 class="mb-4">
            <i class="bi bi-calendar-range me-2" style="color: var(--primary-color);"></i> All Attendance Records
        </h2>
        
        <div class="table-responsive">
            <table class="table table-hover table-attendance">
                <thead>
                    <tr>
                        <th style="width: 40%; text-align: left;">Student Name</th>
                        <th style="width: 30%;">Date</th>
                        <th style="width: 30%;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()) { 
                            $status_lower = strtolower($row['status']);
                            $status_class = $status_lower === 'present' ? 'status-present' : ($status_lower === 'absent' ? 'status-absent' : '');
                            $status_icon = $status_lower === 'present' ? '<i class="bi bi-check-circle-fill me-1"></i>' : ($status_lower === 'absent' ? '<i class="bi bi-x-circle-fill me-1"></i>' : '');
                        ?>
                            <tr>
                                <td style="text-align: left;"><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= date('F j, Y', strtotime(htmlspecialchars($row['date']))) ?></td>
                                <td class="<?= $status_class ?>">
                                    <?= $status_icon . htmlspecialchars($row['status']) ?>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">
                                <i class="bi bi-info-circle me-1"></i> No attendance records found in the database.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="text-center mt-4">
            <a href="dashboard.php" class="btn-back-ums">
                <i class="bi bi-arrow-left me-1"></i> Return to Dashboard
            </a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>