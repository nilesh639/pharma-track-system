<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}
include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM medicines ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Medicines</title>

<link rel="stylesheet" href="assets/css/style.css">

<style>
.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.search-box input{
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
    width:250px;
}

.action-btn{
    display:inline-block;
    padding:6px 10px;
    font-size:13px;
    border-radius:6px;
    text-decoration:none;
    margin:2px;
    min-width:60px;
    text-align:center;
}

.edit-btn{
    background:#3b82f6;
    color:#fff;
}

.delete-btn{
    background:#ef4444;
    color:#fff;
}

.action-btn:hover{
    opacity:0.85;
}

.status-low{
    background:#fef3c7;
}

.status-expired{
    background:#fee2e2;
}
</style>

<script>
function searchMedicine(){
    let input = document.getElementById("search").value.toLowerCase();
    let rows = document.querySelectorAll("#medicineTable tbody tr");

    rows.forEach(row=>{
        let text = row.innerText.toLowerCase();
        if(text.indexOf(input) > -1){
            row.style.display = "";
        }else{
            row.style.display = "none";
        }
    });
}

function highlightStatus(){
    let rows = document.querySelectorAll("#medicineTable tbody tr");
    let today = new Date();

    rows.forEach(row=>{
        let qty = parseInt(row.children[4].innerText);
        let expDate = new Date(row.children[5].innerText);

        if(qty < 10){
            row.classList.add("status-low");
        }

        if(expDate < today){
            row.classList.add("status-expired");
        }
    });
}

window.onload = highlightStatus;
</script>

</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

<div class="top-bar">
    <h1>Manage Medicines</h1>

    <div class="search-box">
        <input type="text" id="search" onkeyup="searchMedicine()" placeholder="Search medicine...">
    </div>
</div>

<div class="table-container">

<table id="medicineTable">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Batch</th>
<th>Price</th>
<th>Qty</th>
<th>Expiry</th>
<th>Actions</th>
</tr>
</thead>

<tbody>

<?php
while($row = mysqli_fetch_assoc($result)){
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['batch_no']}</td>
        <td>{$row['price']}</td>
        <td>{$row['quantity']}</td>
        <td>{$row['expiry_date']}</td>
        <td>
            <a href='edit_medicine.php?id={$row['id']}' class='action-btn edit-btn'>Edit</a>
            <a href='delete_medicine.php?id={$row['id']}' class='action-btn delete-btn'>Delete</a>
        </td>
    </tr>";
}
?>

</tbody>
</table>

</div>

</div>

</body>
</html>