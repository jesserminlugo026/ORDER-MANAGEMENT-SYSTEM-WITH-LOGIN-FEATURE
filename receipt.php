<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$order = $_POST['order'];
$quantity = $_POST['quantity'];
$cash = $_POST['cash'];
$price = 0;

if ($order == "Fishball") {
    $price = 30;
} elseif ($order == "Kikiam") {
    $price = 40;
} elseif ($order == "Corndog") {
    $price = 50;
}

$total_cost = $price * $quantity;

$change = $cash - $total_cost;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Receipt</title>
    <style>
        body { font-weight: bold; font-family: sans-serif; margin-top: 50px;}
    </style>
</head>
<body>

    <div>
        The total cost is <?php echo $total_cost; ?>
    </div>
    <br>
    <div>
        Your change is <?php echo $change; ?>
    </div>
    <br>
    <div>
        Thanks for the order! <?php echo $_SESSION['username']; ?>
    </div>

</body>
</html>