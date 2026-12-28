<?php

require_once __DIR__ . "/../database/DBconnect.php";

class studentDataModel
{
    private $connection;

    function __construct()
    {
        global $conn;
        $this->connection = $conn;
    }

    function addStudent($student_ID, $full_name, $student_email, $date_of_birth, $course)
    {
        // Bind student fields with MySQLi so the insert remains parameterized after replacing PDO.
        $stmt = mysqli_prepare(
            $this->connection,
            "INSERT INTO students (student_id, first_name, email, date_of_birth, Course)
             VALUES (?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param(
            $stmt,
            "sssss",
            $student_ID,
            $full_name,
            $student_email,
            $date_of_birth,
            $course
        );
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    function getAllStudents()
    {
        $result = mysqli_query(
            $this->connection,
            "SELECT student_id, first_name, email, date_of_birth, Course, created_at
             FROM students
             ORDER BY created_at DESC"
        );

        $students = [];
        while ($student = mysqli_fetch_assoc($result)) {
            $students[] = $student;
        }
        mysqli_free_result($result);

        return $students;
    }
}
