<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
}
include 'db.php';

$id = $_GET['id'];
$message = '';

$query = "SELECT * FROM suppliers WHERE id='$id'";
$result = mysqli_query($conn,$query);
$supplier = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];

    $update = "UPDATE suppliers SET name='$name', contact='$contact', email='$email' WHERE id='$id'";
    if(mysqli_query($conn,$update)){
        $message = "Supplier updated successfully";
    }else{
        $message = "Error updating supplier";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Supplier</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
.form-container{
    background:white;
    padding:30px;
    border-radius:12px;
    max-width:600px;
    margin:50px auto;
    box-shadow:0 4px 20px rgba(0,0,0,0.1);
}
.form-container h2{
    text-align:center;
    color:#1e293b;
    margin-bottom:25px;
}
.form-group{
    margin-bottom:15px;
}
.form-group input{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
    outline:none;
    transition:0.3s;
}
.form-group input:focus{
    border-color:#2563eb;
}
.submit-btn{
    width:100%;
    padding:12px;
    background:#2563eb;
    border:none;
    color:white;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s;
}
.submit-btn:hover{
    background:#1d4ed8;
}
.message{
    text-align:center;
    margin-bottom:15px;
    color:green;
    font-weight:bold;
}
</style>
</head>
<body>

<?php include 'sidebar.php'; ?>
<?php include 'header.php'; ?>

<div class="main-content">
    <div class="form-container">
        <h2>Edit Supplier</h2>
        <?php if($message != ''){ echo '<div class="message">'.$message.'</div>'; } ?>
        <form method="POST">
            <div class="form-group">
                <input type="text" name="name" value="<?php echo $supplier['name']; ?>" required>
            </div>
            <div class="form-group">
                <input type="text" name="contact" value="<?php echo $supplier['contact']; ?>" required>
            </div>
            <div class="form-group">
                <input type="email" name="email" value="<?php echo $supplier['email']; ?>" required>
            </div>
            <button type="submit" name="update" class="submit-btn">Update Supplier</button>
        </form>
    </div>
</div>

</body>
</html>