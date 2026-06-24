<?php
session_start();

session_unset();
session_destroy();

header("Cache-Control: no-cache, must-revalidate");
header("Pragma: no-cache");
?>

<!DOCTYPE html>

<html>
<head>
    <title>Logout Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">


<h1>Thank you for Using!</h1>

<a href="index.php">
    <button>Log In Again</button>
</a>


</div>

</body>
</html>
