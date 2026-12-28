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
    } catch (mysqli_sql_exception $exception) {
        // MySQLi exposes duplicate-key error 1062 through mysqli_sql_exception.
        if ((int) $exception->getCode() !== 1062) {
            throw $exception;
        }

        header("Location: ../view/userDashboard.php?error=duplicate");
        exit();
    }

    header("Location: ../view/userDashboard.php?success=studentadded");
    exit();
}

?>