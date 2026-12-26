<?php
require_once __DIR__ . "/../model/studentDataModel.php";

// The old dashboard rendered $students without querying the database, so it
// had no submitted records to display.
$studentDataModel = new studentDataModel();
$students = $studentDataModel->getAllStudents();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 32px 16px;
        }
        main {
            max-width: 1100px;
            margin: 0 auto;
            padding: 24px;
            background: #fff;
            border-radius: 8px;
        }
        .table-container {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #1769aa;
            color: #fff;
        }
    </style>
</head>
<body>
    <main>
        <h1>Welcome to the Admin Dashboard</h1>
        <h2>Student Records</h2>
        <?php if (isset($_GET["success"])): ?>
            <p role="status">Student details submitted successfully.</p>
        <?php endif; ?>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Date of Birth</th>
                        <th>Course</th>
                        <th>Added</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($students) === 0): ?>
                        <tr>
                            <td colspan="6">No student records found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><?= htmlspecialchars($student["student_id"], ENT_QUOTES, "UTF-8") ?></td>
                                <td><?= htmlspecialchars($student["first_name"], ENT_QUOTES, "UTF-8") ?></td>
                                <td><?= htmlspecialchars($student["email"], ENT_QUOTES, "UTF-8") ?></td>
                                <td><?= htmlspecialchars($student["date_of_birth"], ENT_QUOTES, "UTF-8") ?></td>
                                <td><?= htmlspecialchars($student["Course"], ENT_QUOTES, "UTF-8") ?></td>
                                <td><?= htmlspecialchars($student["created_at"], ENT_QUOTES, "UTF-8") ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
