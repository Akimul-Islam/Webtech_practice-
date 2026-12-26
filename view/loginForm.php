<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; }
        form { width: 250px; margin: 100px auto; padding: 20px; background: white; }
        input { width: 100%; margin: 8px 0; padding: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 8px; }
    </style>
</head>
<body>

<?php

    if(isset($_GET['error']))
        {
            if($_GET['error']=="empty")
                {
                    echo "<span style='color: red;'>All fields are required</span>";
                }
            if($_GET['error']=="invalidemail")
                {
                    echo "<span style='color: red;'>Invalid email format</span>";
                }
            if($_GET['error']=="invalidpassword")
                {
                    echo "<span style='color: red;'>Password must be at least 8 characters long</span>";
                }
            if($_GET['error']=="invalidcredentials")
                {
                    echo "<span style='color: red;'>Invalid email or password</span>";
                }
        }

?>

    <form action="../controller/loginController.php" method="post">
        <h2>Login</h2>
        Email:<input type="email" name="email" placeholder="email" ><br>

        Password:<input type="password" name="password" placeholder="Password" ><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>
