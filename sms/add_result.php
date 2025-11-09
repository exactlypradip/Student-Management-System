<?php
session_start();
include 'db.php';

// Only allow admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

$output_message = ""; // Initialize message variable

if (isset($_POST['submit'])) {
    $student_id = intval($_POST['student_id']);
    $subject    = trim($_POST['subject']);
    $marks      = intval($_POST['marks']);
    $total      = intval($_POST['total_marks']);

    if (!$conn) {
        $output_message = "<div class='alert alert-danger' role='alert'><i class='bi bi-x-octagon-fill me-2'></i> Database connection not established!</div>";
    } else {
        // --- SECURE IMPLEMENTATION: Prepared Statements ---
        $stmt = $conn->prepare("INSERT INTO results (student_id, subject, marks, total_marks) VALUES (?, ?, ?, ?)");
        
        if ($stmt) {
            // Bind parameters: 'i' (int), 's' (string), 'i' (int), 'i' (int)
            $stmt->bind_param("isii", $student_id, $subject, $marks, $total);

            if ($stmt->execute()) {
                $output_message = "<div class='alert alert-success' role='alert'><i class='bi bi-check-circle-fill me-2'></i> Result for Student ID **$student_id** added successfully!</div>";
            } else {
                $output_message = "<div class='alert alert-danger' role='alert'><i class='bi bi-x-octagon-fill me-2'></i> Error adding result. Please check Student ID.</div>";
            }
            $stmt->close();
        } else {
            $output_message = "<div class='alert alert-danger' role='alert'><i class='bi bi-x-octagon-fill me-2'></i> Database Error: Failed to prepare statement.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Result - UMS Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">

    <style>
        /* --- UMS Light Pro Variables & Global --- */
        :root {
            --primary-color: #00bcd4; /* Vibrant Aqua Blue */
            --sidebar-bg: #ffffff; /* White background for card */
            --background-color: #f8f9fa; /* Very light gray background */
            --text-dark: #212529; /* Dark text */
            --border-light: #dee2e6; /* Light border/separator color */
        }
        body {
            background-color: var(--background-color); 
            font-family: 'Inter', sans-serif; 
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center; /* Center the entire content block */
        }

        .main-container {
            width: 100%;
            max-width: 500px; /* Constrain width for a clean look */
            padding: 20px;
        }

        /* --- Form Card (Reusing the stylish container) --- */
        .form-card {
            background: var(--sidebar-bg);
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        /* --- Custom Button and Form Control Styling --- */
        .btn-primary-ums {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 8px;
            transition: background-color 0.2s;
        }
        .btn-primary-ums:hover {
            background-color: #0097a7;
            border-color: #0097a7;
        }
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(0, 188, 212, 0.25);
        }
        
        /* Alert customization for UMS theme */
        .alert-success {
            color: #0c8a32;
            background-color: #e0f6e6;
            border-color: #c9e9d1;
        }
        .alert-danger {
            color: #a02030;
            background-color: #fce4e4;
            border-color: #f7d2d2;
        }
    </style>
</head>
<body>

<div class="main-container">
    
    <h2 class="text-dark mb-4 text-center fw-bold">
        <i class="bi bi-file-earmark-bar-graph-fill me-2" style="color: var(--primary-color);"></i> Add Student Result
    </h2>
    
    <div class="form-card">
        <?= $output_message; ?>
        
        <form method="POST" action="">
            <div class="mb-3">
                <label for="student_id" class="form-label fw-bold">Student ID:</label>
                <input type="number" id="student_id" name="student_id" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label for="subject" class="form-label fw-bold">Subject Name:</label>
                <input type="text" id="subject" name="subject" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label for="marks" class="form-label fw-bold">Marks Obtained:</label>
                <input type="number" id="marks" name="marks" class="form-control" required>
            </div>
            
            <div class="mb-4">
                <label for="total_marks" class="form-label fw-bold">Total Marks:</label>
                <input type="number" id="total_marks" name="total_marks" class="form-control" required>
            </div>
            
            <button type="submit" name="submit" class="btn btn-primary-ums w-100">
                <i class="bi bi-cloud-arrow-up-fill me-1"></i> Submit Result
            </button>
        </form>
    </div>
    
    <footer class="text-center mt-4 p-2 small" style="color: #adb5bd;">
        &copy; <?= date('Y') ?> UMS Portal - Admin Module.
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>