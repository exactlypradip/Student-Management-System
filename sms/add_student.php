<?php
session_start();
include 'db.php';

// Only allow admin
if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit;
}

$msg = '';
if(isset($_POST['save'])){
    // Input sanitization and retrieval
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $course = trim($_POST['course'] ?? '');

    if($name === '' || $email === '' || $password === '' || $course === ''){
        $msg = 'All fields are required.';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $msg = 'Please enter a valid email address.';
    } else {
        // Securely hash the password
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        
        // Use prepared statements for secure database insertion
        $stmt = $conn->prepare("INSERT INTO students (name, email, password, course) VALUES (?, ?, ?, ?)");
        
        if ($stmt) {
            $stmt->bind_param("ssss", $name, $email, $hashed, $course);
            if($stmt->execute()){
                $stmt->close();
                // Successful redirection
                header('Location: view_students.php?status=added'); 
                exit;
            } else {
                // Check for duplicate entry error (e.g., duplicate email)
                $error_message = $stmt->error;
                if (strpos($error_message, 'Duplicate entry') !== false) {
                    $msg = "Error: This email address is already registered.";
                } else {
                    $msg = "A database error occurred: ".$error_message;
                }
                $stmt->close();
            }
        } else {
            $msg = "DB Error: Failed to prepare statement.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student - UMS Admin</title>
    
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
            --success-color: #28a745; /* Original Success Green */
        }
        body {
            background-color: var(--background-color); 
            font-family: 'Inter', sans-serif; 
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        /* --- Form Card (Consistent Styling) --- */
        .container {
            max-width: 550px;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08); /* Softened shadow */
            border: 1px solid var(--border-light);
        }
        h3 {
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 30px;
            text-align: center;
            font-size: 1.75rem;
        }
        .form-label {
            font-weight: 600;
            color: var(--text-dark);
        }
        .form-control {
            border-radius: 8px;
            padding: 10px;
            font-size: 15px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(0, 188, 212, 0.25);
        }

        /* --- Button Customization (Aqua Accent for Primary Action) --- */
        .btn {
            border-radius: 8px;
            padding: 10px 20px;
            font-size: 1rem;
            font-weight: 600;
        }
        .btn-add {
            /* Using the original success green for adding, but styled for UMS */
            background-color: var(--success-color);
            border-color: var(--success-color);
            color: white;
        }
        .btn-add:hover {
            background-color: #1e7e34;
            border-color: #1e7e34;
        }
        .btn-back {
            background-color: #6c757d;
            border-color: #6c757d;
            color: white;
        }
        .btn-back:hover {
            background-color: #545b62;
            border-color: #545b62;
        }
        .alert-danger {
            background-color: #fce4e4;
            color: #a02030;
            border: 1px solid #f7d2d2;
            border-radius: 8px;
            font-weight: 500;
        }
    </style>
</head>
<body>
<div class="container">
    <h3><i class="bi bi-person-plus-fill me-2" style="color: var(--primary-color);"></i> Add New Student</h3>
    
    <?php if($msg): ?>
        <div class="alert alert-danger mb-4"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?=htmlspecialchars($msg)?></div>
    <?php endif; ?>
    
    <form method="post">
        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input name="name" id="name" class="form-control" required 
                   value="<?=htmlspecialchars($_POST['name'] ?? '')?>">
        </div>
        
        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input name="email" id="email" type="email" class="form-control" required 
                   value="<?=htmlspecialchars($_POST['email'] ?? '')?>">
        </div>
        
        <div class="mb-3">
            <label for="password" class="form-label">Initial Password</label>
            <input name="password" id="password" type="password" class="form-control" required>
        </div>
        
        <div class="mb-4">
            <label for="course" class="form-label">Course/Program</label>
            <input name="course" id="course" class="form-control" required 
                   value="<?=htmlspecialchars($_POST['course'] ?? '')?>">
        </div>
        
        <div class="d-flex justify-content-between pt-2">
            <button class="btn btn-add" name="save" type="submit">
                <i class="bi bi-person-plus me-1"></i> Register Student
            </button>
            <a class="btn btn-back" href="view_students.php">
                <i class="bi bi-arrow-left me-1"></i> Back to Student List
            </a>
        </div>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>