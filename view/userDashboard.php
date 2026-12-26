<?php
session_start();

// Previous code read $_POST['email'], but the login controller redirects
// with a GET request, so the login form data is no longer in $_POST.
$userEmail = $_SESSION["user_email"] ?? "User";

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "user") {
    header("Location: loginForm.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 32px 16px;
        }
        main {
            max-width: 560px;
            margin: 0 auto;
            padding: 24px;
            background: #fff;
            border-radius: 8px;
        }
        form {
            display: grid;
            gap: 14px;
        }
        label {
            display: grid;
            gap: 6px;
        }
        input, select, textarea, button {
            box-sizing: border-box;
            width: 100%;
            padding: 10px;
            font: inherit;
        }
        button {
            border: 0;
            border-radius: 4px;
            color: #fff;
            background: #1769aa;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <main>
        <h1>Welcome to the User Dashboard, <?php echo htmlspecialchars($userEmail, ENT_QUOTES, 'UTF-8'); ?></h1>
        <?php if (isset($_GET["error"]) && $_GET["error"] === "empty"): ?>
            <p role="alert" style="color: red;">All fields are required.</p>
        <?php elseif (isset($_GET["error"]) && $_GET["error"] === "invalidemail"): ?>
            <p role="alert" style="color: red;">Enter a valid student email address.</p>
        <?php elseif (isset($_GET["error"]) && $_GET["error"] === "duplicate"): ?>
            <p role="alert" style="color: red;">That student ID or email is already in use. Use a new one.</p>
        <?php endif; ?>
        <?php if (isset($_GET["success"]) && $_GET["success"] === "studentadded"): ?>
            <p role="status" style="color: green;">Student details submitted successfully.</p>
        <?php endif; ?>
        <p>Enter the student's details and upload a photo.</p>

        <!-- The old action posted back to this page, so studentDataController.php never saved the form. -->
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