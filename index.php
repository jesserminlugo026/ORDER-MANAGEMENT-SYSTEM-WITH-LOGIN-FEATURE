<?php
session_start();


if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Canteen</title>
</head>
<body>
    <h1>Welcome to the canteen, <span style="color: red;"><?php echo $_SESSION['username']; ?></span></h1>

    <h2>Here are the prices:</h2>
    <a href="logout.php">Logout</a>

    <ul>
        <li>Fishball - 30 PHP</li>
        <li>Kikiam - 40 PHP</li>
        <li>Corndog - 50 PHP</li>
    </ul>

    <form action="receipt.php" method="POST">
        <label>Choose your order:</label>
        <select name="order">
            <option value="Fishball">Fishball</option>
            <option value="Kikiam">Kikiam</option>
            <option value="Corndog">Corndog</option>
        </select>
        <br><br>

        <label>Quantity:</label>
        <input type="number" name="quantity" required>
        <br><br>

        <label>Cash:</label>
        <input type="number" name="cash" required>
        <br><br>

        <button type="submit">Submit</button>
    </form>
</body>
</html>