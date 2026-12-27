<?php
require_once __DIR__ . "/../model/loginModel.php";

    session_start();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Previous code used $_POST directly and could process missing fields;
        // it also HTML-escaped passwords, which can change the actual password.
        $email = isset($_POST["email"]) && is_string($_POST["email"])
            ? trim($_POST["email"])
            : "";
        $password = isset($_POST["password"]) && is_string($_POST["password"])
            ? $_POST["password"]
            : "";

        if($email==""||$password=="")
            {
                header("Location:../view/loginForm.php?error=empty");
                exit();
            }
        if(filter_var($email,FILTER_VALIDATE_EMAIL)==false)
            {
                header("Location:../view/loginForm.php?error=invalidemail");
                exit();
            }
        $loginModel=new loginModel();
        $role=$loginModel->logincheck($email,$password);

        // Admins previously had no session identity, so theme preferences could not be scoped to their account.
        if ($role === "user" || $role === "admin") {
            $_SESSION["user_email"] = $email;
            $_SESSION["role"] = $role;
        }

        if($role=="user")
            {
                header("Location:../view/userDashboard.php");
                exit();
            }
        else if($role=="admin")
            {
                header("Location:../view/adminDashboard.php");
                exit();
            }
        else
            {
                header("Location:../view/loginForm.php?error=invalidcredentials");
                exit();
            }


    }

   




    



?>