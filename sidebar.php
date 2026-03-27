<?php
$current = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
    <h2>PharmaTrack</h2>

    <a href="dashboard.php" class="<?php if($current=='dashboard.php') echo 'active'; ?>">Dashboard</a>
    <a href="add_medicine.php" class="<?php if($current=='add_medicine.php') echo 'active'; ?>">Add Medicine</a>
    <a href="manage_medicine.php" class="<?php if($current=='manage_medicine.php') echo 'active'; ?>">Manage Medicines</a>
    <a href="billing.php" class="<?php if($current=='billing.php') echo 'active'; ?>">Billing</a>
    <a href="sales_report.php" class="<?php if($current=='sales_report.php') echo 'active'; ?>">Sales Report</a>
    <a href="stock.php" class="<?php if($current=='stock.php') echo 'active'; ?>">Stock</a>
    <a href="add_supplier.php" class="<?php if($current=='add_supplier.php') echo 'active'; ?>">Add Supplier</a>
    <a href="manage_supplier.php" class="<?php if($current=='manage_supplier.php') echo 'active'; ?>">Manage Suppliers</a>
    <a href="logout.php">Logout</a>
</div>