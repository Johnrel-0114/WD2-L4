<?php
session_start();

$users = [
    "admin" => "1234",
    "jhonrel" => "1234",
];

$username = $_POST['username'];
$password = $_POST['password'];

if(isset($users[$username]) && $users[$username] == $password){

    $_SESSION['username'] = $username;
    $_SESSION['login_time'] = date("Y-m-d H:i:s");

    header("Location: landing.php");
    exit();

} else {

    echo "
    <script>
        alert('Invalid Username or Password');
        window.location.href='index.php';
    </script>
    ";
}
?>
