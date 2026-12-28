<?php

require_once __DIR__ . "/../database/DBconnect.php";

class loginModel
{
    private $connection;

    function __construct()
    {
        global $conn;
        $this->connection = $conn;
    }

    function logincheck($email, $password)
    {
        // MySQLi placeholders keep the email parameterized after replacing PDO.
        $stmt = mysqli_prepare(
            $this->connection,
            "SELECT password_hash, role FROM users WHERE email = ? LIMIT 1"
        );
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $passwordHash, $role);
        $found = mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        if ($found !== true) {
            return null;
        }

        if (password_verify($password, $passwordHash)) {
            return $role;
        }

        if (hash_equals($passwordHash, $password)) {
            return $role;
        }

        return null;
    }
}