<?php
session_start();
include "db.php";

if(!isset($_SESSION['username'])){
header("Location: login.php");
exit();
}

/* ADD PRODUCT */
if(isset($_POST['add_product'])){
$name=$_POST['product_name'];
$category=$_POST['category'];
$qty=$_POST['quantity'];
$price=$_POST['price'];

$conn->query("INSERT INTO products(product_name,category,quantity,price)
VALUES('$name','$category','$qty','$price')");
}

/* DELETE PRODUCT */
if(isset($_GET['delete'])){
$id=$_GET['delete'];
$conn->query("DELETE FROM products WHERE id=$id");
}

/* UPDATE PRODUCT */
if(isset($_POST['update_product'])){
$id=$_POST['id'];
$name=$_POST['product_name'];
$category=$_POST['category'];
$qty=$_POST['quantity'];
$price=$_POST['price'];

$conn->query("UPDATE products SET
product_name='$name',
category='$category',
quantity='$qty',
price='$price'
WHERE id=$id");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Products</title>

<style>

/* BODY */
body{
margin:0;
font-family:Arial;
background:#E05194;
overflow:hidden;
}

/* HEADER (FIXED) */
.header{
position:fixed;
top:0;
left:0;
right:0;
height:60px;
background:blue;
color:white;
display:flex;
justify-content:space-between;
align-items:center;
padding:0 25px;
z-index:1000;
}

/* SIDEBAR (FIXED) */
.sidebar{
position:fixed;
top:60px;
left:0;
width:220px;
bottom:0;
background:white;
overflow-y:auto;
}

.sidebar a{
display:block;
color:black;
padding:14px 20px;
text-decoration:none;
}

.sidebar a:hover{
background:#158FAD;
}

/* MAIN (SCROLL ONLY) */
.main{
position:fixed;
top:60px;
left:220px;
right:0;
bottom:0;
overflow-y:auto;
padding:30px;
background-color: #96C3EB;
}

/* FORM */
.form-box{
background:white;
padding:20px;
border-radius:12px;
margin-bottom:20px;
box-shadow:0 6px 15px rgba(0,0,0,0.1);
}

input{
padding:10px;
margin:5px;
border:1px solid #ccc;
border-radius:6px;
}

/* BUTTON */
button{
padding:10px 15px;
background:blue;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
background:white;
border-radius:12px;
overflow:hidden;
box-shadow:0 6px 15px rgba(0,0,0,0.1);
}

th,td{
padding:12px;
border-bottom:1px solid #ddd;
text-align:center;
}

th{
background:#158FAD;
color:white;
}

/* LINKS */
.edit{
color:blue;
cursor:pointer;
font-weight:bold;
}

.delete{
color:red;
cursor:pointer;
font-weight:bold;
}

/* LOW STOCK */
.lowstock{
background:#ffebee;
}

/* MODAL */
.modal{
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.5);
backdrop-filter:blur(5px);
justify-content:center;
align-items:center;
z-index:2000;
}

.modal-content{
background:white;
padding:25px;
border-radius:12px;
width:350px;
text-align:center;
box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

.close{
position:absolute;
top:10px;
right:15px;
cursor:pointer;
font-size:20px;
}

/* DELETE BUTTONS */
.confirm-btn{
background:#c62828;
margin-top:10px;
}

.cancel-btn{
background:gray;
margin-top:10px;
}

</style>

</head>

<body>

<!-- HEADER -->
<div class="header">
<h2>Product Management</h2>
<div>Welcome <?php echo $_SESSION['username']; ?></div>
</div>

<!-- SIDEBAR -->
<div class="sidebar">
<a href="dashboard.php">Dashboard</a>
<a href="products.php" style="background:#158FAD;">Products</a>
<a href="suppliers.php">Suppliers</a>
<a href="reports.php">Reports</a>
<a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<h2>Products</h2>

<!-- SEARCH -->
<form method="GET">
<input type="text" name="search" placeholder="Search...">
<button type="submit">Search</button>
</form>

<br>

<!-- ADD PRODUCT -->
<div class="form-box">
<h3>Add Product</h3>

<form method="POST">
<input type="text" name="product_name" placeholder="Name" required>
<input type="text" name="category" placeholder="Category" required>
<input type="number" name="quantity" placeholder="Quantity" required>
<input type="number" name="price" placeholder="Price" required>
<button name="add_product">Add</button>
</form>

</div>

<!-- TABLE -->
<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Category</th>
<th>Qty</th>
<th>Price</th>
<th>Action</th>
</tr>

<?php

if(isset($_GET['search'])){
$search=$_GET['search'];
$result=$conn->query("SELECT * FROM products WHERE product_name LIKE '%$search%'");
}else{
$result=$conn->query("SELECT * FROM products");
}

while($row=$result->fetch_assoc()){

$class = ($row['quantity'] <= 5) ? "lowstock" : "";

echo "<tr class='$class'>
<td>".$row['id']."</td>
<td>".$row['product_name']."</td>
<td>".$row['category']."</td>
<td>".$row['quantity']."</td>
<td>".$row['price']."</td>
<td>
<span class='edit' onclick='openEdit(
".$row['id'].",
\"".$row['product_name']."\",
\"".$row['category']."\",
".$row['quantity'].",
".$row['price']."
)'>Edit</span> |
<span class='delete' onclick='confirmDelete(".$row['id'].")'>Delete</span>
</td>
</tr>";

}
?>

</table>

</div>

<!-- EDIT MODAL -->
<div id="editModal" class="modal">
<div class="modal-content">

<h3>Edit Product</h3>

<form method="POST">
<input type="hidden" name="id" id="edit_id">
<input type="text" name="product_name" id="edit_name" required>
<input type="text" name="category" id="edit_category" required>
<input type="number" name="quantity" id="edit_quantity" required>
<input type="number" name="price" id="edit_price" required>
<button name="update_product">Update</button>
</form>

<br>
<button class="cancel-btn" onclick="closeEdit()">Cancel</button>

</div>
</div>

<!-- DELETE MODAL -->
<div id="deleteModal" class="modal">
<div class="modal-content">

<h3>Delete Product</h3>
<p>Are you sure you want to delete this?</p>

<a id="deleteLink">
<button class="confirm-btn">Yes, Delete</button>
</a>

<br>
<button class="cancel-btn" onclick="closeDelete()">Cancel</button>

</div>
</div>

<!-- SCRIPT -->
<script>

function openEdit(id,name,category,qty,price){
document.getElementById("editModal").style.display="flex";

document.getElementById("edit_id").value=id;
document.getElementById("edit_name").value=name;
document.getElementById("edit_category").value=category;
document.getElementById("edit_quantity").value=qty;
document.getElementById("edit_price").value=price;
}

function closeEdit(){
document.getElementById("editModal").style.display="none";
}

function confirmDelete(id){
document.getElementById("deleteModal").style.display="flex";
document.getElementById("deleteLink").href = "products.php?delete=" + id;
}

function closeDelete(){
document.getElementById("deleteModal").style.display="none";
}

</script>

</body>
</html>