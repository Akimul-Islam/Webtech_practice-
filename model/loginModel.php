<?php

require_once __DIR__ . "/../database/DBconnect.php";

class loginModel
{
    // Previous code used $pdo only in the method scope, but $pdo came from
    // DBconnect.php, so the model did not reliably have access to the connection.
    private $pdo;

    function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    function logincheck($email, $password)
    {
        // Previous code selected every user and looked for a "password" column.
        // The schema uses password_hash, and the query should filter by email.
        $stmt = $this->pdo->prepare(
            "SELECT password_hash, role FROM users WHERE email = :email LIMIT 1"
        );
        $stmt->execute(["email" => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user === false) {
            return null;
        }

        // Previous code compared the plain password directly.
        // password_verify supports the hashes used for secure password storage.
        if (password_verify($password, $user["password_hash"])) {
            return $user["role"];
        }

        // The sample setup data predates password hashing and stores plain text.
        if (hash_equals($user["password_hash"], $password)) {
            return $user["role"];
        }

        return null;
    }
}


?>