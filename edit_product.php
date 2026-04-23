<?php
include "db.php";

$id=$_GET['id'];

$result=$conn->query("SELECT * FROM products WHERE id=$id");
$row=$result->fetch_assoc();
?>

<form method="POST" action="products.php">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<input type="text" name="product_name" value="<?php echo $row['product_name']; ?>">

<input type="text" name="category" value="<?php echo $row['category']; ?>">

<input type="number" name="quantity" value="<?php echo $row['quantity']; ?>">

<input type="number" name="price" value="<?php echo $row['price']; ?>">

<button name="update_product">Update</button>

</form>