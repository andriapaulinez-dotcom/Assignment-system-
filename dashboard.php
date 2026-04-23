<?php
session_start();
include "db.php";

if(!isset($_SESSION['username'])){
header("Location: login.php");
exit();
}

/* DASHBOARD DATA */
$total_products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc();
$total_stock = $conn->query("SELECT SUM(quantity) as stock FROM products")->fetch_assoc();

/* GRAPH DATA */
$product_query = $conn->query("SELECT product_name, quantity FROM products");

$product_names = [];
$product_qty = [];

while($row = $product_query->fetch_assoc()){
$product_names[] = $row['product_name'];
$product_qty[] = $row['quantity'];
}

$category_query = $conn->query("SELECT category, COUNT(*) as total FROM products GROUP BY category");

$categories = [];
$category_count = [];

while($row = $category_query->fetch_assoc()){
$categories[] = $row['category'];
$category_count[] = $row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Inventory Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

/* BODY */
body{
margin:0;
font-family:Arial;
background:#E05194;
overflow:hidden; /* prevents whole page scroll */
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
transition:0.3s;
}

.sidebar a:hover{
background:#158FAD;
}

/* MAIN CONTENT (SCROLLABLE ONLY) */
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
color:#2e7d32;
}

.card p{
font-size:28px;
font-weight:bold;
}

/* CHARTS */
.charts{
display:flex;
gap:20px;
flex-wrap:wrap;
}

.chart-box{
background:white;
padding:20px;
flex:1;
min-width:300px;
border-radius:12px;
box-shadow:0 6px 15px rgba(0,0,0,0.1);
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
padding:30px;
border-radius:15px;
width:350px;
text-align:center;
box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

/* BUTTONS */
.btn{
padding:10px 18px;
border:none;
border-radius:6px;
cursor:pointer;
margin:5px;
}

.logout-btn{
background:#c62828;
color:white;
}

.cancel-btn{
background:#ccc;
}

</style>

</head>

<body>

<!-- HEADER -->

<div class="header">
<h2>Inventory System</h2>

<div>
Welcome <?php echo $_SESSION['username']; ?> 
</div>
</div>

<!-- SIDEBAR -->

<div class="sidebar">
<a href="dashboard.php" style="background:#158FAD;">Dashboard</a>
<a href="products.php">Products</a>
<a href="suppliers.php">Suppliers</a>
<a href="reports.php">Reports</a>
<a href="#" onclick="openLogout()">Logout</a>
</div>

<!-- MAIN -->

<div class="main">

<h2>Dashboard Overview</h2>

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

<div class="charts">

<div class="chart-box">
<h3>Product Quantity</h3>
<canvas id="barChart"></canvas>
</div>

<div class="chart-box">
<h3>Category Distribution</h3>
<canvas id="pieChart"></canvas>
</div>

</div>

</div>

<!-- LOGOUT MODAL -->

<div id="logoutModal" class="modal">

<div class="modal-content">

<h3>Logout Confirmation</h3>
<p>Are you sure you want to logout?</p>

<a href="logout.php">
<button class="btn logout-btn">Yes, Logout</button>
</a>

<button class="btn cancel-btn" onclick="closeLogout()">Cancel</button>

</div>

</div>

<!-- SCRIPT -->

<script>

// CHARTS
new Chart(document.getElementById('barChart'), {
type: 'bar',
data: {
labels: <?php echo json_encode($product_names); ?>,
datasets: [{
label: 'Quantity',
data: <?php echo json_encode($product_qty); ?>
}]
}
});

new Chart(document.getElementById('pieChart'), {
type: 'pie',
data: {
labels: <?php echo json_encode($categories); ?>,
datasets: [{
data: <?php echo json_encode($category_count); ?>
}]
}
});

// LOGOUT MODAL
function openLogout(){
document.getElementById("logoutModal").style.display="flex";
}

function closeLogout(){
document.getElementById("logoutModal").style.display="none";
}

</script>

</body>
</html>