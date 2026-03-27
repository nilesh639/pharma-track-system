<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Stock</title>
<link rel="stylesheet" href="assets/css/style.css">

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#f4f6f9;
}

.main-content{
    margin-left:240px;
    padding:20px;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.header h2{
    margin:0;
}

.search-box input{
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
    width:250px;
}

.table-container{
    background:white;
    padding:15px;
    border-radius:10px;
    box-shadow:0 2px 6px rgba(0,0,0,0.1);
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:12px;
    text-align:left;
    border-bottom:1px solid #eee;
}

th{
    background:#111827;
    color:white;
}

.action-btn{
    padding:6px 10px;
    border-radius:5px;
    color:white;
    text-decoration:none;
    font-size:13px;
    margin-right:5px;
}

.edit-btn{
    background:#22c55e;
}

.delete-btn{
    background:#ef4444;
}

.low-stock{
    background:#fee2e2;
}

.low-stock td{
    color:#b91c1c;
    font-weight:bold;
}
</style>

</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

<div class="header">
    <h2>Stock</h2>
    <div class="search-box">
        <input type="text" id="search" placeholder="Search medicine">
    </div>
</div>

<div class="table-container">
<table>
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Quantity</th>
<th>Action</th>
</tr>
</thead>
<tbody id="tableBody">

<?php
$result = mysqli_query($conn,"SELECT * FROM medicines ORDER BY id DESC");
while($row = mysqli_fetch_assoc($result)){
    $qty = $row['quantity'];
    $class = ($qty < 10) ? "low-stock" : "";

    echo "<tr class='$class'>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['price']}</td>
        <td>{$qty}</td>
        <td>
            <a href='edit_medicine.php?id={$row['id']}' class='action-btn edit-btn'>Edit</a>
            <a href='delete_medicine.php?id={$row['id']}' class='action-btn delete-btn' onclick=\"return confirm('Delete this item?')\">Delete</a>
        </td>
    </tr>";
}
?>

</tbody>
</table>
</div>

</div>

<script>
document.getElementById("search").addEventListener("keyup", function(){
    let search = this.value;

    let xhr = new XMLHttpRequest();
    xhr.open("POST","search_medicine.php",true);
    xhr.setRequestHeader("Content-type","application/x-www-form-urlencoded");

    xhr.onload = function(){
        document.getElementById("tableBody").innerHTML = this.responseText;
    }

    xhr.send("search=" + search);
});
</script>

</body>
</html>