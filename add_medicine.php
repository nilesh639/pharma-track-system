<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}
include 'db.php';

$message = '';
$type = '';

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $batch = $_POST['batch_no'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $expiry = $_POST['expiry_date'];

    $check = mysqli_query($conn,"SELECT * FROM medicines WHERE name='$name' AND batch_no='$batch'");

    if(mysqli_num_rows($check) > 0){
        $message = "Duplicate medicine with same batch";
        $type = "error";
    }elseif($price <= 0 || $quantity <= 0){
        $message = "Invalid price or quantity";
        $type = "error";
    }else{
        mysqli_query($conn,"INSERT INTO medicines(name,batch_no,price,quantity,expiry_date)
        VALUES('$name','$batch','$price','$quantity','$expiry')");
        $message = "Medicine added successfully";
        $type = "success";
    }
}

$recent = mysqli_query($conn,"SELECT * FROM medicines ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Medicine</title>
<link rel="stylesheet" href="assets/css/style.css">

<style>
.wrapper{display:flex;gap:20px;flex-wrap:wrap;}
.left{flex:2;}
.right{flex:1;}
.warning{background:#fef3c7;color:#92400e;padding:10px;border-radius:8px;margin-bottom:10px;}
</style>

<script>
function checkExpiry(){
    let d = document.getElementById('expiry').value;
    let msg = document.getElementById('expMsg');
    let today = new Date();
    let exp = new Date(d);
    let diff = (exp - today)/(1000*60*60*24);
    if(diff < 30 && diff > 0){
        msg.innerHTML = "⚠ Expiring soon";
        msg.className = "warning";
    }else{
        msg.innerHTML = "";
    }
}
</script>

</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

<h1>Add Medicine</h1>

<div class="wrapper">

<div class="left">
<div class="form-container">

<h2>New Medicine</h2>

<?php if($message!=''){ ?>
<div class="message-box <?php echo $type; ?>"><?php echo $message; ?></div>
<?php } ?>

<div id="expMsg"></div>

<form method="POST">

<div class="form-group">
<label>Medicine Name</label>
<input type="text" name="name" required>
</div>

<div class="form-group">
<label>Batch No</label>
<input type="text" name="batch_no" required>
</div>

<div class="form-group">
<label>Price</label>
<input type="number" step="0.01" name="price" required>
</div>

<div class="form-group">
<label>Quantity</label>
<input type="number" name="quantity" required>
</div>

<div class="form-group">
<label>Expiry Date</label>
<input type="date" name="expiry_date" id="expiry" onchange="checkExpiry()" required>
</div>

<button type="submit" name="add" class="submit-btn">Add Medicine</button>

</form>

</div>
</div>

<div class="right">
<div class="table-container">
<h2>Recent Medicines</h2>

<table>
<tr>
<th>Name</th>
<th>Qty</th>
</tr>

<?php
while($r = mysqli_fetch_assoc($recent)){
    echo "<tr>
        <td>".$r['name']."</td>
        <td>".$r['quantity']."</td>
    </tr>";
}
?>

</table>

</div>
</div>

</div>

</div>

</body>
</html>