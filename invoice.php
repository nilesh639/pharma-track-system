<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}
include 'db.php';

$id = $_GET['id'];

$sale = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM sales WHERE id='$id'"));
$items = mysqli_query($conn,"SELECT si.*, m.name FROM sales_items si 
JOIN medicines m ON si.medicine_id=m.id WHERE sale_id='$id'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Invoice</title>
<link rel="stylesheet" href="assets/css/style.css">

<style>
.invoice{
    max-width:800px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 4px 20px rgba(0,0,0,0.1);
}
.invoice-header{
    display:flex;
    justify-content:space-between;
    margin-bottom:20px;
}
.invoice h2{
    margin-bottom:10px;
}
.print-btn{
    background:#2563eb;
    color:white;
    padding:10px 15px;
    border:none;
    border-radius:8px;
    cursor:pointer;
}
@media print{
    .print-btn{
        display:none;
    }
}
</style>

</head>
<body>

<div class="invoice">

<div class="invoice-header">
    <div>
        <h2>PharmaTrack</h2>
        <p>Pharmacy Billing System</p>
    </div>
    <div>
        <p><strong>Invoice ID:</strong> <?php echo $sale['id']; ?></p>
        <p><strong>Date:</strong> <?php echo $sale['date']; ?></p>
    </div>
</div>

<table>
<thead>
<tr>
<th>Medicine</th>
<th>Qty</th>
<th>Price</th>
<th>Total</th>
</tr>
</thead>

<tbody>
<?php
while($row = mysqli_fetch_assoc($items)){
    $amount = $row['quantity'] * $row['price'];
    echo "<tr>
        <td>".$row['name']."</td>
        <td>".$row['quantity']."</td>
        <td>$".$row['price']."</td>
        <td>$".$amount."</td>
    </tr>";
}
?>
</tbody>
</table>

<h2 style="text-align:right;margin-top:20px;">
    Total: $<?php echo $sale['total_amount']; ?>
</h2>

<button class="print-btn" onclick="window.print()">Print Invoice</button>

</div>

</body>
</html>