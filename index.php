<?php
session_start();

if(isset($_SESSION['username'])){
    header("Location: landing.php");
    exit();
}
?>

<!DOCTYPE html>

<html>
<head>
    <title>Login Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">


<h2>Login Page</h2>

<form action="login.php" method="POST">

    <input type="text"
           name="username"
           placeholder="Enter Username"
           required>

    <input type="password"
           name="password"
           placeholder="Enter Password"
           required>

    <button type="submit">Login</button>

</form>


</div>

</body>
</html>
