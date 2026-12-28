<?php
session_start();

$userEmail = $_SESSION["user_email"] ?? "User";

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "user") {
    header("Location: loginForm.php");
    exit();
}

require_once __DIR__ . "/../model/themeModel.php";
$currentTheme = themeModel::getCurrentTheme($_SESSION["user_email"]);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information</title>
    <link rel="stylesheet" href="../css/userDashboard.css">
    <link rel="stylesheet" href="../css/common-<?= htmlspecialchars($currentTheme, ENT_QUOTES, "UTF-8") ?>.css">
</head>
<body>
    <main>
        <h1>Welcome to the User Dashboard, <?php echo htmlspecialchars($userEmail, ENT_QUOTES, 'UTF-8'); ?></h1>
        <?php if (isset($_GET["error"]) && $_GET["error"] === "empty"): ?>
            <p class="error-message" role="alert">All fields are required.</p>
        <?php elseif (isset($_GET["error"]) && $_GET["error"] === "invalidemail"): ?>
            <p class="error-message" role="alert">Enter a valid student email address.</p>
        <?php elseif (isset($_GET["error"]) && $_GET["error"] === "duplicate"): ?>
            <p class="error-message" role="alert">That student ID or email is already in use. Use a new one.</p>
        <?php endif; ?>
        <?php if (isset($_GET["success"]) && $_GET["success"] === "studentadded"): ?>
            <p class="success-message" role="status">Student details submitted successfully.</p>
        <?php endif; ?>
        <p>Enter the student's details and upload a photo.</p>
        <form action="../controller/themeController.php" method="post">
            <button type="submit" name="theme" value="<?= $currentTheme === "dark" ? "light" : "dark" ?>">
                Switch to <?= $currentTheme === "dark" ? "light" : "dark" ?> mode
            </button>
        </form>

        <form action="../controller/studentDataController.php" method="post" enctype="multipart/form-data">
            <label for="student-id">
                Student ID
                <input type="text" id="student-id" name="student_id" required>
            </label>

            <label for="full-name">
                Full name
                <input type="text" id="full-name" name="full_name" autocomplete="name" required>
            </label>

            <label for="student-email">
                Email
                <input type="email" id="student-email" name="student_email" autocomplete="email" required>
            </label>

            <label for="date-of-birth">
                Date of birth
                <input type="date" id="date-of-birth" name="date_of_birth" required>
            </label>

            <label for="course">
                Course
                <input type="text" id="course" name="course" required>
            </label>

            <label for="photo">
                Student photo
                <input type="file" id="photo" name="photo" accept="image/*" >
            </label>

            <button type="submit">Submit student details</button>

          
        </form>
    </main>
</body>
</html>