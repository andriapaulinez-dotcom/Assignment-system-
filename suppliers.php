<?php
session_start();
include "db.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

/* ADD SUPPLIER */
if(isset($_POST['add_supplier'])){
    $name = $_POST['supplier_name'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $conn->query("INSERT INTO suppliers(supplier_name,contact,email,address)
    VALUES('$name','$contact','$email','$address')");
}

/* DELETE SUPPLIER */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM suppliers WHERE id=$id");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Suppliers</title>

<style>
/* BODY */
body{
    margin:0;
    font-family:Arial;
    background:#eef7f1;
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
}

/* FORM */
.form-box{
    background:white;
    padding:20px;
    border-radius:12px;
    margin-bottom:25px;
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

button:hover{
    background:#1b5e20;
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

.delete{
    color:red;
    font-weight:bold;
    cursor:pointer;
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

.confirm-btn{
    background:#c62828;
    color:white;
    padding:10px 15px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    margin:5px;
}

.cancel-btn{
    background:gray;
    color:white;
    padding:10px 15px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    margin:5px;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <h2>Inventory Management System</h2>
    <div>Welcome <?php echo $_SESSION['username']; ?></div>
</div>

<!-- SIDEBAR -->
<div class="sidebar">
    <a href="dashboard.php">Dashboard</a>
    <a href="products.php">Products</a>
    <a href="suppliers.php" style="background:#158FAD;">Suppliers</a>
    <a href="reports.php">Reports</a>
    <a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<h2>Suppliers</h2>

<!-- ADD SUPPLIER FORM -->
<div class="form-box">
<h3>Add Supplier</h3>
<form method="POST">
<input type="text" name="supplier_name" placeholder="Supplier Name" required>
<input type="text" name="contact" placeholder="Contact Number">
<input type="email" name="email" placeholder="Email">
<input type="text" name="address" placeholder="Address">
<button type="submit" name="add_supplier">Add Supplier</button>
</form>
</div>

<!-- SUPPLIER TABLE -->
<h3>Supplier List</h3>
<table>
<tr>
<th>ID</th>
<th>Supplier Name</th>
<th>Contact</th>
<th>Email</th>
<th>Address</th>
<th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM suppliers");
while($row = $result->fetch_assoc()){
    echo "<tr>
    <td>".$row['id']."</td>
    <td>".$row['supplier_name']."</td>
    <td>".$row['contact']."</td>
    <td>".$row['email']."</td>
    <td>".$row['address']."</td>
    <td><span class='delete' onclick='confirmDelete(".$row['id'].")'>Delete</span></td>
    </tr>";
}
?>
</table>

</div>

<!-- DELETE MODAL -->
<div id="deleteModal" class="modal">
<div class="modal-content">
<h3>Delete Supplier</h3>
<p>Are you sure you want to delete this supplier?</p>

<a id="deleteLink"><button class="confirm-btn">Yes, Delete</button></a>
<button class="cancel-btn" onclick="closeDelete()">Cancel</button>
</div>
</div>

<!-- SCRIPT -->
<script>
function confirmDelete(id){
    document.getElementById("deleteModal").style.display="flex";
    document.getElementById("deleteLink").href = "suppliers.php?delete=" + id;
}

function closeDelete(){
    document.getElementById("deleteModal").style.display="none";
}
</script>

</body>
</html>