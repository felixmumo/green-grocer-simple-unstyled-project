<?php
$conn = mysqli_connect("localhost", "root", "", "green_grocerdb");

$id = $_POST['id'];
$name = $_POST['name'];
$qty = $_POST['qty'];
$price = $_POST['price'];

$sql = "UPDATE products SET
        product_name='$name',
        quantity='$qty',
        price='$price'
        WHERE id=$id";

mysqli_query($conn, $sql);

header("Location: view.php");
?>