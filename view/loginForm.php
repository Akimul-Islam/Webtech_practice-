<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <!-- The page's embedded CSS was moved out of the markup into its own stylesheet. -->
    <link rel="stylesheet" href="../css/loginForm.css">
</head>
<body>

<?php

    // Error colors used to be inline; CSS classes keep presentation in the stylesheet.
    if(isset($_GET['error']))
        {
            if($_GET['error']=="empty")
                {
                    echo "<span class='error-message'>All fields are required</span>";
                }
            if($_GET['error']=="invalidemail")
                {
                    echo "<span class='error-message'>Invalid email format</span>";
                }
            if($_GET['error']=="invalidpassword")
                {
                    echo "<span class='error-message'>Password must be at least 8 characters long</span>";
                }
            if($_GET['error']=="invalidcredentials")
                {
                    echo "<span class='error-message'>Invalid email or password</span>";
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
