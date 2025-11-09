<?php
session_start();
include 'db.php';

// Only logged-in admins can access
if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit;
}

// =====================================
// Handle Secure Delete
// =====================================
if(isset($_GET['delete_id'])){
    $del_id = intval($_GET['delete_id']);
    
    // Use Prepared Statement for safe deletion
    if ($del_id > 0) {
        $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
        $stmt->bind_param("i", $del_id);
        $stmt->execute();
        $stmt->close();
    }
    
    // Add success status for feedback (optional)
    header("Location: view_students.php?status=deleted");
    exit;
}

// =====================================
// Fetch Students
// =====================================
// Using object-oriented style for consistency
$sql = "SELECT id, name, email, course, created_at FROM students ORDER BY id ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students List - UMS Admin</title>
    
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
            --success-color: #28a745;
            --danger-color: #dc3545;
        }
        body {
            background-color: var(--background-color); 
            font-family: 'Inter', sans-serif; 
            color: var(--text-dark);
            padding: 30px;
        }
        .container {
            max-width: 1200px;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-light);
        }
        h3 {
            font-weight: 700;
            color: var(--text-dark);
            font-size: 2rem;
            margin-bottom: 25px;
        }
        
        /* Custom Table Styling */
        .table-students {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .table-students thead th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
            vertical-align: middle;
            border: none;
            padding: 15px 12px;
        }
        .table-students tbody td {
            vertical-align: middle;
            border-top: 1px solid var(--border-light);
            padding: 12px;
            font-size: 0.9rem;
        }
        .table-students tbody tr:nth-child(even) {
            background-color: #f7f7f7;
        }
        .table-students tbody tr:hover {
            background-color: #e9ecef;
        }

        /* Button Styling */
        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 8px 14px;
            font-size: 0.9rem;
            transition: opacity 0.2s;
        }
        .btn-add {
            background-color: var(--success-color);
            border-color: var(--success-color);
            color: white;
        }
        .btn-edit {
            background-color: #0d6efd;
            border-color: #0d6efd;
            color: white;
        }
        .btn-delete {
            background-color: var(--danger-color);
            border-color: var(--danger-color);
            color: white;
        }
        .btn-back-ums {
            background-color: #6c757d;
            border-color: #6c757d;
            color: white;
        }
        .btn-back-ums:hover {
            background-color: #545b62;
        }
        .btn-add:hover, .btn-edit:hover, .btn-delete:hover { opacity: 0.85; }

        /* Status Alert */
        .alert-success {
            background-color: #e0f6e6; 
            color: #0c8a32;
            border: 1px solid #c9e9d1;
            font-weight: 600;
            border-radius: 8px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-people-fill me-2" style="color: var(--primary-color);"></i> Registered Students</h3>
        <div class="d-flex gap-2">
            <a href="add_student.php" class="btn btn-add">
                <i class="bi bi-person-plus-fill me-1"></i> Add New Student
            </a>
            <a href="dashboard.php" class="btn btn-back-ums">
                <i class="bi bi-arrow-left-circle me-1"></i> Dashboard
            </a>
        </div>
    </div>

    <?php if(isset($_GET['status']) && $_GET['status'] == 'added'): ?>
        <div class="alert alert-success mt-3" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i> New student added successfully!
        </div>
    <?php elseif(isset($_GET['status']) && $_GET['status'] == 'deleted'): ?>
        <div class="alert alert-success mt-3" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i> Student deleted successfully!
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-students table-striped">
            <thead>
                <tr>
                    <th style="width: 5%;">ID</th>
                    <th style="width: 20%;">Name</th>
                    <th style="width: 25%;">Email</th>
                    <th style="width: 20%;">Course</th>
                    <th style="width: 15%;">Registered Date</th>
                    <th style="width: 15%;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if($result && $result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
                        echo "<tr>
                            <td>{$row['id']}</td>
                            <td>".htmlspecialchars($row['name'])."</td>
                            <td>".htmlspecialchars($row['email'])."</td>
                            <td>".htmlspecialchars($row['course'])."</td>
                            <td>".date('Y-m-d', strtotime($row['created_at']))."</td>
                            <td>
                                <a href='edit_student.php?id={$row['id']}' class='btn btn-sm btn-edit me-1' title='Edit'>
                                    <i class='bi bi-pencil-square'></i>
                                </a>
                                <a href='view_students.php?delete_id={$row['id']}' class='btn btn-sm btn-delete' title='Delete' onclick='return confirm(\"Are you sure you want to delete the student: ".addslashes(htmlspecialchars($row['name']))." (ID: {$row['id']})?\")'>
                                    <i class='bi bi-trash3-fill'></i>
                                </a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center py-4 text-muted'>
                        <i class='bi bi-info-circle me-1'></i> No students currently registered.
                    </td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>