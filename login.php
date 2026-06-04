<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
</head>
<body>

<h2>Admin Login</h2>

<form method="post">

    <p>Username</p>
    <input type="text" name="username">

    <p>Password</p>
    <input type="password" name="password">

    <br><br>

    <button type="submit" name="login">
        Login
    </button>

</form>

<?php

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username=="admin" && $password=="admin123")
    {
        header("Location: dashboard.php");
        exit();
    }
    else
    {
        echo "<p>Wrong Username or Password</p>";
    }
}

?>

</body>
</html>