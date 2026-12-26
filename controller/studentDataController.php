<?php

require_once __DIR__ . "/../model/studentDataModel.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_ID = isset($_POST["student_id"]) && is_string($_POST["student_id"])
        ? trim($_POST["student_id"])
        : "";
    $full_name = isset($_POST["full_name"]) && is_string($_POST["full_name"])
        ? trim($_POST["full_name"])
        : "";
    $student_email = isset($_POST["student_email"]) && is_string($_POST["student_email"])
        ? trim($_POST["student_email"])
        : "";
    $date_of_birth = isset($_POST["date_of_birth"]) && is_string($_POST["date_of_birth"])
        ? trim($_POST["date_of_birth"])
        : "";
    $course = isset($_POST["course"]) && is_string($_POST["course"])
        ? trim($_POST["course"])
        : "";

    // The old controller inserted before checking required fields, so invalid
    // submissions could reach the database before the redirect.
    if ($student_ID === "" || $full_name === "" || $student_email === "" || $date_of_birth === "" || $course === "") {
        header("Location: ../view/userDashboard.php?error=empty");
        exit();
    }
    if (filter_var($student_email, FILTER_VALIDATE_EMAIL) === false) {
        header("Location: ../view/userDashboard.php?error=invalidemail");
        exit();
    }

    $studentDataModel = new studentDataModel();
    try {
        $studentDataModel->addStudent($student_ID, $full_name, $student_email, $date_of_birth, $course);
    } catch (PDOException $exception) {
        // The schema makes student IDs and emails unique; a repeat submission
        // previously caused an uncaught duplicate-key exception and HTTP 500.
        if ((int) ($exception->errorInfo[1] ?? 0) !== 1062) {
            throw $exception;
        }

        header("Location: ../view/userDashboard.php?error=duplicate");
        exit();
    }

    // The success flag must match the user dashboard, where the form submitter
    // receives confirmation; exit prevents further output after the redirect.
    header("Location: ../view/userDashboard.php?success=studentadded");
    exit();
}

?>