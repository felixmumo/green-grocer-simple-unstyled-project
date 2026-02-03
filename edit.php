<?php
$conn = mysqli_connect("localhost", "root", "", "green_grocerdb");
$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<h3>Edit Product</h3>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    Product Name:<br>
    <input type="text" name="name" value="<?php echo $row['product_name']; ?>"><br><br>

    Quantity:<br>
    <input type="number" name="qty" value="<?php echo $row['quantity']; ?>"><br><br>

    Price:<br>
    <input type="text" name="price" value="<?php echo $row['price']; ?>"><br><br>

    <input type="submit" value="Update Product">
</form>