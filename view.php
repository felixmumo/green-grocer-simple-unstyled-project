<?php
$conn = mysqli_connect("localhost", "root", "", "green_grocerdb");
$result = mysqli_query($conn, "SELECT * FROM products");
?>

<h3>Product List</h3>

<table border="1" cellpadding="5">
<tr>
    <th>Name</th>
    <th>Quantity</th>
    <th>Price</th>
    <th>Actions</th>
</tr>

<?php
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
        <td>{$row['product_name']}</td>
        <td>{$row['quantity']}</td>
        <td>{$row['price']}</td>
        <td>
            <a href='edit.php?id={$row['id']}'>Edit</a> |
            <a href='delete.php?id={$row['id']}'>Delete</a>
        </td>
    </tr>";
}
?>
</table>