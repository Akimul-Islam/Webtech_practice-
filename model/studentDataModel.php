<?php

require_once __DIR__ . "/../database/DBconnect.php";

class studentDataModel
{
    private $pdo;

    function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    function addStudent($student_ID, $full_name, $student_email, $date_of_birth, $course)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO students (student_id, first_name, email, date_of_birth, Course)
             VALUES (:student_id, :first_name, :email, :date_of_birth, :course)"
        );
        $stmt->execute([
            "student_id" => $student_ID,
            "first_name" => $full_name,
            "email" => $student_email,
            "date_of_birth" => $date_of_birth,
            "course" => $course
        ]);
    }
    function getAllStudents()
    {
        $stmt = $this->pdo->query(
            "SELECT student_id, first_name, email, date_of_birth, Course, created_at
             FROM students
             ORDER BY created_at DESC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
