<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}
include 'db.php';

$id = $_GET['id'];

$query = mysqli_query($conn,"SELECT * FROM medicines WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

$message = '';
$type = '';

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $batch = $_POST['batch_no'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $expiry = $_POST['expiry_date'];

    if($price <= 0 || $quantity <= 0){
        $message = "Invalid price or quantity";
        $type = "error";
    }else{
        $update = "UPDATE medicines SET 
            name='$name',
            batch_no='$batch',
            price='$price',
            quantity='$quantity',
            expiry_date='$expiry'
            WHERE id='$id'";

        if(mysqli_query($conn,$update)){
            $message = "Medicine updated successfully";
            $type = "success";
        }else{
            $message = "Update failed";
            $type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Medicine</title>

<link rel="stylesheet" href="assets/css/style.css">

<style>
.form-wrapper{
    max-width:700px;
    margin:auto;
}

.warning{
    background:#fef3c7;
    color:#92400e;
    padding:10px;
    border-radius:8px;
    margin-bottom:10px;
}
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

<div class="form-wrapper">
<div class="form-container">

<h2>Edit Medicine</h2>

<?php if($message!=''){ ?>
<div class="message-box <?php echo $type; ?>">
    <?php echo $message; ?>
</div>
<?php } ?>

<div id="expMsg"></div>

<form method="POST">

<div class="form-group">
<label>Medicine Name</label>
<input type="text" name="name" value="<?php echo $data['name']; ?>" required>
</div>

<div class="form-group">
<label>Batch No</label>
<input type="text" name="batch_no" value="<?php echo $data['batch_no']; ?>" required>
</div>

<div class="form-group">
<label>Price</label>
<input type="number" step="0.01" name="price" value="<?php echo $data['price']; ?>" required>
</div>

<div class="form-group">
<label>Quantity</label>
<input type="number" name="quantity" value="<?php echo $data['quantity']; ?>" required>
</div>

<div class="form-group">
<label>Expiry Date</label>
<input type="date" name="expiry_date" id="expiry" 
value="<?php echo $data['expiry_date']; ?>" 
onchange="checkExpiry()" required>
</div>

<button type="submit" name="update" class="submit-btn">Update Medicine</button>

</form>

</div>
</div>

</div>

</body>
</html>