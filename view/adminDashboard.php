<?php
session_start();

// This page previously had no role check or session identity for an account-specific theme.
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: loginForm.php");
    exit();
}

require_once __DIR__ . "/../model/themeModel.php";
$currentTheme = themeModel::getCurrentTheme($_SESSION["user_email"]);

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
    <link rel="stylesheet" href="../css/adminDashboard.css">
    <!-- Apply the saved shared theme after page-specific styles so it can override their colors. -->
    <link rel="stylesheet" href="../css/common-<?= htmlspecialchars($currentTheme, ENT_QUOTES, "UTF-8") ?>.css">
</head>
<body>
    <main>
        <h1>Welcome to the Admin Dashboard</h1>
        <!-- The dashboard previously had no control for changing the signed-in admin's theme. -->
        <form action="../controller/themeController.php" method="post">
            <button type="submit" name="theme" value="<?= $currentTheme === "dark" ? "light" : "dark" ?>">
                Switch to <?= $currentTheme === "dark" ? "light" : "dark" ?> mode
            </button>
        </form>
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
