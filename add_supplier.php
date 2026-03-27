<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}
include 'db.php';

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];

    mysqli_query($conn,"INSERT INTO suppliers (name, contact, email) VALUES ('$name','$contact','$email')");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Suppliers</title>
<link rel="stylesheet" href="assets/css/style.css">

<style>
.main-content{
    margin-left:240px;
    padding:20px;
}

.form-box{
    background:white;
    padding:20px;
    border-radius:10px;
    margin-bottom:20px;
}

.form-box input{
    width:100%;
    padding:10px;
    margin:8px 0;
    border-radius:6px;
    border:1px solid #ccc;
}

.form-box button{
    padding:10px 15px;
    border:none;
    border-radius:6px;
    background:#111827;
    color:white;
    cursor:pointer;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:10px;
    overflow:hidden;
}

th,td{
    padding:12px;
    border-bottom:1px solid #eee;
}

th{
    background:#111827;
    color:white;
}
</style>

</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

<h2>Suppliers</h2>

<div class="form-box">
<form method="POST">
<input type="text" name="name" placeholder="Supplier Name" required>
<input type="text" name="contact" placeholder="Contact Number" required>
<input type="email" name="email" placeholder="Email" required>
<button name="add">Add Supplier</button>
</form>
</div>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Contact</th>
<th>Email</th>
</tr>

<?php
$res = mysqli_query($conn,"SELECT * FROM suppliers ORDER BY id DESC");
while($row = mysqli_fetch_assoc($res)){
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['contact']}</td>
        <td>{$row['email']}</td>
    </tr>";
}
?>

</table>

</div>

</body>
</html>