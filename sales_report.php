<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}
include 'db.php';

$from = isset($_GET['from']) ? $_GET['from'] : date('Y-m-01');
$to = isset($_GET['to']) ? $_GET['to'] : date('Y-m-d');

$query = mysqli_query($conn,"
SELECT s.id, s.date, m.name AS medicine_name, si.quantity, si.price
FROM sales s
JOIN sales_items si ON s.id = si.sale_id
JOIN medicines m ON si.medicine_id = m.id
WHERE DATE(s.date) BETWEEN '$from' AND '$to'
ORDER BY s.date DESC
");

$total = mysqli_query($conn,"
SELECT SUM(si.quantity * si.price) as total_sales
FROM sales s
JOIN sales_items si ON s.id = si.sale_id
WHERE DATE(s.date) BETWEEN '$from' AND '$to'
");

$totalRow = mysqli_fetch_assoc($total);
$totalSales = $totalRow['total_sales'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Sales Report</title>
<link rel="stylesheet" href="assets/css/style.css">

<style>
.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    flex-wrap:wrap;
}
.filter-box input{
    padding:8px;
    margin-right:10px;
    border-radius:6px;
    border:1px solid #ccc;
}
.summary{
    background:#e0f2fe;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
    font-size:18px;
    font-weight:bold;
}
</style>

</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

<div class="top-bar">
    <h1>Sales Report</h1>

    <form method="GET" class="filter-box">
        <input type="date" name="from" value="<?php echo $from; ?>">
        <input type="date" name="to" value="<?php echo $to; ?>">
        <button type="submit" class="submit-btn">Filter</button>
    </form>
</div>

<div class="summary">
    Total Sales: Rs. <?php echo number_format($totalSales,2); ?>
</div>

<div class="table-container">

<table>
<thead>
<tr>
<th>Sale ID</th>
<th>Date</th>
<th>Medicine</th>
<th>Quantity</th>
<th>Price</th>
<th>Total</th>
</tr>
</thead>

<tbody>

<?php
while($row = mysqli_fetch_assoc($query)){
    $rowTotal = $row['quantity'] * $row['price'];
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['date']}</td>
        <td>{$row['medicine_name']}</td>
        <td>{$row['quantity']}</td>
        <td>{$row['price']}</td>
        <td>{$rowTotal}</td>
    </tr>";
}
?>

</tbody>
</table>

</div>

</div>

</body>
</html>