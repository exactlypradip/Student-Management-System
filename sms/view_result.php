<?php
include 'db.php';
session_start();

// --- SECURITY FIX: Use Prepared Statements for user input ---
$student_details = null;
$result_data = [];
$error_message = '';

if (isset($_GET['student_id']) && !empty($_GET['student_id'])) {
    // 1. Sanitize and Validate Input
    $id = intval($_GET['student_id']);

    if ($id <= 0) {
        $error_message = 'Please enter a valid Student ID.';
    } else {
        // --- 2. Fetch Student Details (Secure) ---
        $stmt_student = $conn->prepare("SELECT name, course FROM students WHERE id = ?");
        if ($stmt_student) {
            $stmt_student->bind_param("i", $id);
            $stmt_student->execute();
            $student_res = $stmt_student->get_result();
            $student_details = $student_res->fetch_assoc();
            $stmt_student->close();
        } else {
            $error_message = "Database error fetching student details.";
        }

        // --- 3. Fetch Results (Secure) ---
        if ($student_details) {
            $stmt_result = $conn->prepare("SELECT subject, marks, total_marks FROM results WHERE student_id = ?");
            if ($stmt_result) {
                $stmt_result->bind_param("i", $id);
                $stmt_result->execute();
                $result = $stmt_result->get_result();
                
                while ($row = $result->fetch_assoc()) {
                    $result_data[] = $row;
                }
                $stmt_result->close();
                
                if (empty($result_data)) {
                    $error_message = "No results found for student ID: " . htmlspecialchars($id);
                }
            } else {
                $error_message = "Database error fetching results.";
            }
        } else {
            $error_message = "Student ID " . htmlspecialchars($id) . " not found.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Result - UMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #00bcd4; /* Vibrant Aqua Blue */
            --background-color: #f8f9fa; 
            --text-dark: #212529;
            --border-light: #dee2e6;
        }
        body {
            background-color: var(--background-color); 
            font-family: 'Inter', sans-serif; 
            color: var(--text-dark);
        }
        .container {
            max-width: 900px;
        }
        .search-form-card {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-light);
            max-width: 500px;
            margin: auto;
        }
        .card-result {
            border: 1px solid var(--primary-color);
            border-radius: 12px !important;
            box-shadow: 0 6px 20px rgba(0, 188, 212, 0.15);
        }
        .card-header-ums {
            background-color: var(--primary-color);
            color: white;
            border-bottom: none;
            border-top-left-radius: 11px !important;
            border-top-right-radius: 11px !important;
            padding: 15px;
            font-weight: 700;
        }
        .input-group .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 600;
            transition: background-color 0.2s;
        }
        .input-group .btn-primary:hover {
            background-color: #0097a7;
            border-color: #0097a7;
        }
        .table-result thead th {
            background-color: var(--text-dark);
            color: white;
        }
        .summary-box {
            background-color: #e3f7fa; /* Light aqua background */
            border: 1px solid var(--primary-color);
            color: var(--text-dark);
            font-size: 1.05rem;
        }
        .summary-box strong {
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h2 class="mb-5 text-center fw-bold">
            <i class="bi bi-graph-up-arrow me-2" style="color: var(--primary-color);"></i> Student Result Viewer
        </h2>

        <div class="search-form-card mb-5">
            <form method="GET">
                <div class="input-group">
                    <input type="number" name="student_id" class="form-control rounded-start-pill" placeholder="Enter Student ID..." required value="<?= htmlspecialchars($_GET['student_id'] ?? '') ?>">
                    <button type="submit" class="btn btn-primary rounded-end-pill">
                        <i class="bi bi-search me-1"></i> View Result
                    </button>
                </div>
            </form>
        </div>

        <?php if ($error_message): ?>
            <div class="alert alert-warning text-center fw-bold mt-4">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($error_message) ?>
            </div>
        <?php elseif ($student_details && !empty($result_data)): ?>
            
            <?php
            // CALCULATIONS (Moved here for better separation)
            $sum_marks = 0;
            $sum_total = 0;
            foreach ($result_data as $row) {
                $sum_marks += $row['marks'];
                $sum_total += $row['total_marks'];
            }

            $overall_percent = ($sum_total > 0) ? ($sum_marks / $sum_total) * 100 : 0;
            $cgpa = round($overall_percent / 9.5, 2);

            // Grade logic
            if ($overall_percent >= 90) { $grade = "A+"; $grade_color = "success"; } 
            elseif ($overall_percent >= 80) { $grade = "A"; $grade_color = "success"; } 
            elseif ($overall_percent >= 70) { $grade = "B+"; $grade_color = "info"; } 
            elseif ($overall_percent >= 60) { $grade = "B"; $grade_color = "primary"; } 
            elseif ($overall_percent >= 50) { $grade = "C"; $grade_color = "warning"; } 
            else { $grade = "Fail"; $grade_color = "danger"; }
            ?>
            
            <div class="card card-result shadow-lg rounded-3">
                <div class="card-header-ums text-center">
                    <h4><i class="bi bi-award me-2"></i> Final Examination Results</h4>
                </div>
                <div class="card-body p-4">

                    <div class="p-3 mb-4 border rounded">
                        <div class="row fw-semibold">
                            <div class="col-md-4"><strong>Student ID:</strong> <?= htmlspecialchars($id) ?></div>
                            <div class="col-md-4"><strong>Name:</strong> <?= htmlspecialchars($student_details['name']) ?></div>
                            <div class="col-md-4"><strong>Course:</strong> <?= htmlspecialchars($student_details['course']) ?></div>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center table-result">
                            <thead class="table-dark">
                                <tr>
                                    <th>Subject</th>
                                    <th>Marks Secured</th>
                                    <th>Max. Marks</th>
                                    <th>Subject Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($result_data as $row): ?>
                                    <?php
                                        $percent = ($row['total_marks'] > 0) ? ($row['marks'] / $row['total_marks']) * 100 : 0;
                                        $marks_color = $percent < 50 ? 'text-danger fw-bold' : '';
                                    ?>
                                    <tr>
                                        <td class="text-start"><?= htmlspecialchars($row['subject']) ?></td>
                                        <td class="<?= $marks_color ?>"><?= htmlspecialchars($row['marks']) ?></td>
                                        <td><?= htmlspecialchars($row['total_marks']) ?></td>
                                        <td><?= round($percent, 2) ?>%</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 p-3 summary-box rounded text-center">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <div>Total Marks:</div> <strong><?= $sum_marks; ?> / <?= $sum_total; ?></strong>
                            </div>
                            <div class="col-md-3">
                                <div>Percentage:</div> <strong class="text-primary"><?= round($overall_percent, 2); ?>%</strong>
                            </div>
                            <div class="col-md-3">
                                <div>CGPA:</div> <strong class="text-secondary"><?= $cgpa; ?></strong>
                            </div>
                            <div class="col-md-3">
                                <div>Final Grade:</div> <span class="badge bg-<?= $grade_color ?> p-2 fs-6"><i class="bi bi-star-fill me-1"></i> <?= $grade; ?></span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>