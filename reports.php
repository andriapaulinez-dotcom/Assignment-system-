<?php
session_start();
include "db.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

/* REPORT DATA */
$total_products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc();
$total_stock = $conn->query("SELECT SUM(quantity) as stock FROM products")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Inventory Reports</title>

<style>
/* BODY */
body{
    margin:0;
    font-family:Arial;
    background:#eef7f1;
    overflow:hidden;
}

/* HEADER */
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

/* SIDEBAR */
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

/* MAIN */
.main{
    position:fixed;
    top:60px;
    left:220px;
    right:0;
    bottom:0;
    overflow-y:auto;
    padding:30px;
}

/* CARDS */
.cards{
    display:flex;
    gap:20px;
    margin-bottom:30px;
}

.card{
    background:white;
    padding:20px;
    flex:1;
    border-radius:12px;
    box-shadow:0 6px 15px rgba(0,0,0,0.1);
    text-align:center;
}

.card h3{
    color:#158FAD;
    margin-bottom:10px;
}

.card p{
    font-size:28px;
    font-weight:bold;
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

th, td{
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

th{
    background:#158FAD;
    color:white;
}

.lowstock{
    background:#ffebee;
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
    <a href="suppliers.php">Suppliers</a>
    <a href="reports.php" style="background:#158FAD;">Reports</a>
    <a href="logout.php">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">

<h2>Inventory Summary</h2>

<!-- SUMMARY CARDS -->
<div class="cards">
    <div class="card">
        <h3>Total Products</h3>
        <p><?php echo $total_products['total']; ?></p>
    </div>

    <div class="card">
        <h3>Total Stock</h3>
        <p><?php echo $total_stock['stock']; ?></p>
    </div>
</div>

<h2>Inventory Report</h2>

<!-- PRODUCTS TABLE -->
<table>
<tr>
<th>ID</th>
<th>Product</th>
<th>Category</th>
<th>Quantity</th>
<th>Price</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM products");
while($row = $result->fetch_assoc()){
    $class = ($row['quantity'] <= 5) ? "lowstock" : "";
    echo "<tr class='$class'>
    <td>".$row['id']."</td>
    <td>".$row['product_name']."</td>
    <td>".$row['category']."</td>
    <td>".$row['quantity']."</td>
    <td>".$row['price']."</td>
    </tr>";
}
?>
</table>

</div>
</body>
</html>