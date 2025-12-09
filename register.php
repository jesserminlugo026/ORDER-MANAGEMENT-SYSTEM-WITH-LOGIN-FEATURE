<?php 

include "db_conn.php";

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if(!empty($username) && !empty($password)){

        $sql = "INSERT INTO grapefruit (username, password) VALUES ('$username', '$password')";

        if(mysqli_query($conn, $sql)){
            echo "Registration successful! <a href='login.php'>Login here</a>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Please fill all fields.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
    <h2>Register here</h2>
    <form method="post" action="register.php">
        <input type="text" name="username" placeholder="username here" required><br><br>
        <input type="password" name="password" placeholder="password here" required><br><br>
        <button type="submit" name="register">Register</button>
    </form>
</body>
</html>
