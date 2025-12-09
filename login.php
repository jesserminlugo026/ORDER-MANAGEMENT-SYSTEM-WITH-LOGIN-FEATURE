<?php

session_start();
include "db_conn.php";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];


    $sql = "SELECT * FROM grapefruit WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) === 1){
        $row = mysqli_fetch_assoc($result);
        $_SESSION['username'] = $row['username'];
        header("Location: index.php");
        exit();
    } else {
        echo "Incorrect username or password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <form method="post" action="login.php">
        <input type="text" name="username" placeholder="username here" required><br><br>
        <input type="password" name="password" placeholder="password here" required><br><br>
        <button type="submit" name="login">Login</button>
    </form>
    <a href="register.php">Go to Register</a>
</body>
</html>