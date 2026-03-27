<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}
include 'db.php';

$medicine_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM medicines"))['total'];
$supplier_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM suppliers"))['total'];
$sales_count = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM sales"))['total'];
$total_sales = mysqli_fetch_assoc(mysqli_query($conn,"SELECT IFNULL(SUM(total_amount),0) as total FROM sales"))['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PharmaTrack Dashboard</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>PharmaTrack</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="add_medicine.php">Add Medicine</a>
    <a href="manage_medicine.php">Manage Medicines</a>
    <a href="billing.php">Billing</a>
    <a href="sales_report.php">Sales Report</a>
    <a href="stock.php">Stock</a>
    <a href="add_supplier.php">Add Supplier</a>
    <a href="manage_supplier.php">Manage Suppliers</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main-content">
    <h1>Welcome, <?php echo $_SESSION['user']; ?></h1>
    <div class="cards">
        <div class="card">
            <h3>Total Medicines</h3>
            <p><?php echo $medicine_count; ?></p>
        </div>
        <div class="card">
            <h3>Total Suppliers</h3>
            <p><?php echo $supplier_count; ?></p>
        </div>
        <div class="card">
            <h3>Total Sales</h3>
            <p><?php echo $sales_count; ?></p>
        </div>
        <div class="card">
            <h3>Total Sales Amount</h3>
            <p>$<?php echo $total_sales; ?></p>
        </div>
    </div>
</div>

</body>
</html>