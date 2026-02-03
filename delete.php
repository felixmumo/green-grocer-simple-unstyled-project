<?php
$conn = mysqli_connect("localhost", "root", "", "green_grocerdb");
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM products WHERE id=$id");

header("Location: view.php");
?>