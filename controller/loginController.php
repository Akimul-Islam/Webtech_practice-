<?php
require_once("../model/userModel.php");

    function data_test($data)
    {
        $data=trim($data);
        $data=stripslashes($data);
        $data=htmlspecialchars($data);
        return $data;
    }

    $email=$password="";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = data_test($_POST["email"]);
        $password = data_test($_POST["password"]);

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
        if (strlen($password) < 8) // PHP uses strlen() to get a string's length; . is concatenation, not a length property.
            {
                header("Location:../view/loginForm.php?error=invalidpassword");
                exit();
            }   

        $userModel=new userModel();
        $role=$userModel->logincheck($email,$password);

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