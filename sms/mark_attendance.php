<?php
session_start();
include "db.php"; // database connection

// Optional: Admin Check
if(!isset($_SESSION['admin_id'])){
    // header("Location: index.php"); 
    // exit;
}

// ===================================
// 1. Get Students (Non-user input, safe)
// ===================================
$students_result = $conn->query("SELECT id, name FROM students ORDER BY name ASC");
$students_data = [];
if ($students_result) {
    while ($row = $students_result->fetch_assoc()) {
        $students_data[] = $row;
    }
} else {
    // Handle error if students table query fails
    die("<div class='alert alert-danger'>Error fetching student list: " . htmlspecialchars($conn->error) . "</div>");
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // ===================================
    // 2. Handle Attendance Submission (SECURELY)
    // ===================================
    
    // Check for date and status array
    if (empty($_POST['date']) || empty($_POST['status'])) {
        $message = "<div class='alert alert-danger'>❌ Please select a date and mark all students.</div>";
    } else {
        $date = trim($_POST['date']);
        $success_count = 0;
        
        // Prepare statement outside the loop for efficiency
        $stmt = $conn->prepare("INSERT INTO attendance (student_id, date, status) VALUES (?, ?, ?)");

        if ($stmt) {
            // Bind parameters once, execute multiple times
            $stmt->bind_param("iss", $student_id_val, $date_val, $status_val);
            $date_val = $date; // Date is constant for this batch

            foreach ($_POST['status'] as $student_id => $status) {
                // Assign dynamic values
                $student_id_val = intval($student_id);
                $status_val = trim($status);

                // Execute the insertion
                if ($stmt->execute()) {
                    $success_count++;
                }
            }
            $stmt->close();
            
            if ($success_count > 0) {
                $message = "<div class='alert alert-success'>✅ Attendance for **$success_count** students saved successfully for **" . date('F j, Y', strtotime($date)) . "**!</div>";
            } else {
                $message = "<div class='alert alert-danger'>❌ Error saving attendance for all students.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>❌ Database Error: Failed to prepare statement.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take Attendance - UMS Admin</title>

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
            --success-bg: #e0f6e6;
            --success-text: #0c8a32;
            --danger-bg: #fce4e4;
            --danger-text: #a02030;
        }
        body {
            background-color: var(--background-color); 
            font-family: 'Inter', sans-serif; 
            color: var(--text-dark);
            min-height: 100vh;
            padding: 30px;
        }
        .attendance-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-light);
        }
        h2 {
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 30px;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: separate; /* Use separate for rounded corners */
            border-spacing: 0;
            margin-top: 20px;
        }
        th, td { 
            padding: 15px 10px; 
            border: none;
            text-align: center;
            vertical-align: middle;
            font-size: 0.95rem;
        }
        th { 
            background: var(--primary-color); 
            color: white; 
            font-weight: 600;
        }
        tr:nth-child(even) {
            background-color: #f1f1f1;
        }
        tr:hover {
            background-color: #e9ecef;
        }
        /* Rounded corners for the table header */
        th:first-child { border-top-left-radius: 8px; }
        th:last-child { border-top-right-radius: 8px; }

        .btn-submit {
            padding: 12px 25px; 
            background: #28a745; 
            color: white; 
            border: none; 
            cursor: pointer;
            font-weight: 600;
            border-radius: 8px;
            transition: background 0.3s;
        }
        .btn-submit:hover {
            background: #1e7e34;
        }

        /* Input styling */
        input[type="date"] {
            padding: 8px;
            border-radius: 6px;
            border: 1px solid var(--border-light);
            transition: border-color 0.2s;
        }
        input[type="date"]:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 0.15rem rgba(0, 188, 212, 0.25);
        }

        /* Alert styling */
        .alert-success, .alert-danger {
            border-radius: 8px; 
            padding: 15px;
            margin-bottom: 20px;
            font-weight: 500;
            font-size: 1rem;
        }
        .alert-success { background-color: var(--success-bg); color: var(--success-text); border: 1px solid #c9e9d1; }
        .alert-danger { background-color: var(--danger-bg); color: var(--danger-text); border: 1px solid #f7d2d2; }
    </style>
</head>
<body>
    <div class="attendance-container">
        <h2><i class="bi bi-calendar-check me-2" style="color: var(--primary-color);"></i> Mark Daily Attendance</h2>
        
        <?= $message ?>

        <form method="post">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <label for="date" class="form-label fw-bold mb-0">Attendance Date:</label>
                <input type="date" id="date" name="date" class="form-control w-auto" required value="<?= date('Y-m-d') ?>">
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width: 50%; text-align: left; padding-left: 20px;">Student Name</th>
                        <th><i class="bi bi-check-circle-fill me-1"></i> Present</th>
                        <th><i class="bi bi-x-circle-fill me-1"></i> Absent</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students_data)): ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted">No students found in the database.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($students_data as $row): ?>
                            <tr>
                                <td style="text-align: left; font-weight: 500; padding-left: 20px;"><?= htmlspecialchars($row['name']) ?></td>
                                <td>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status[<?= $row['id'] ?>]" id="present_<?= $row['id'] ?>" value="Present" required>
                                    </div>
                                </td>
                                <td>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status[<?= $row['id'] ?>]" id="absent_<?= $row['id'] ?>" value="Absent">
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <div class="d-grid mt-4">
                <input type="submit" value="Save Attendance" class="btn-submit">
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>