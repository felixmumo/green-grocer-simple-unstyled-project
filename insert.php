<?php
$conn = mysqli_connect("localhost", "root", "", "green_grocerdb");

$name = $_POST['name'];
$qty = $_POST['qty'];
$price = $_POST['price'];

$sql = "INSERT INTO products (product_name, quantity, price)
        VALUES ('$name', '$qty', '$price')";

mysqli_query($conn, $sql);

header("Location: view.php");
?>