<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}
include 'db.php';

$medicines = mysqli_query($conn,"SELECT * FROM medicines");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Billing</title>
<link rel="stylesheet" href="assets/css/style.css">

<style>
.billing-wrapper{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
}

.billing-left{
    flex:2;
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 20px rgba(0,0,0,0.1);
}

.billing-right{
    flex:1;
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 20px rgba(0,0,0,0.1);
    height:fit-content;
}

.sale-row{
    display:flex;
    gap:10px;
    margin-bottom:10px;
}

.sale-row select, .sale-row input{
    flex:1;
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
}

.remove-btn{
    background:#ef4444;
    color:white;
    border:none;
    padding:8px 10px;
    border-radius:6px;
    cursor:pointer;
}

.total-box{
    font-size:1.5rem;
    font-weight:bold;
    margin-top:20px;
    color:#2563eb;
}
</style>

<script>
function addRow(){
    let container = document.getElementById('items');
    let row = document.createElement('div');
    row.className = 'sale-row';
    row.innerHTML = `
        <select name="medicine[]" onchange="calculateTotal()">
            <?php
            $med = mysqli_query($conn,"SELECT * FROM medicines");
            while($m = mysqli_fetch_assoc($med)){
                echo "<option value='".$m['id']."' data-price='".$m['price']."'>".$m['name']." ($".$m['price'].")</option>";
            }
            ?>
        </select>
        <input type="number" name="quantity[]" value="1" min="1" onchange="calculateTotal()">
        <button type="button" class="remove-btn" onclick="removeRow(this)">X</button>
    `;
    container.appendChild(row);
    calculateTotal();
}

function removeRow(btn){
    btn.parentElement.remove();
    calculateTotal();
}

function calculateTotal(){
    let rows = document.querySelectorAll('.sale-row');
    let total = 0;

    rows.forEach(row=>{
        let select = row.querySelector('select');
        let qty = row.querySelector('input').value;
        let price = select.options[select.selectedIndex].getAttribute('data-price');
        total += price * qty;
    });

    document.getElementById('total').innerText = total.toFixed(2);
}
</script>

</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

<h1>Billing System</h1>

<form method="POST" action="process_bill.php">

<div class="billing-wrapper">

<div class="billing-left">
    <h2>Add Items</h2>

    <div id="items">
        <div class="sale-row">
            <select name="medicine[]" onchange="calculateTotal()">
                <?php
                mysqli_data_seek($medicines,0);
                while($m = mysqli_fetch_assoc($medicines)){
                    echo "<option value='".$m['id']."' data-price='".$m['price']."'>".$m['name']." ($".$m['price'].")</option>";
                }
                ?>
            </select>
            <input type="number" name="quantity[]" value="1" min="1" onchange="calculateTotal()">
        </div>
    </div>

    <button type="button" class="add-btn" onclick="addRow()">+ Add Item</button>
</div>

<div class="billing-right">
    <h2>Summary</h2>
    <div class="total-box">
        Total: $<span id="total">0.00</span>
    </div>
    <button type="submit" class="submit-btn" style="margin-top:20px;width:100%;">Generate Bill</button>
</div>

</div>

</form>

</div>

</body>
</html>