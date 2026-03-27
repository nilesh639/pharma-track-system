<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
}
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Suppliers</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
.table-container{
    margin:50px auto;
    width:90%;
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 20px rgba(0,0,0,0.1);
}
.table-container h2{
    text-align:center;
    color:#1e293b;
    margin-bottom:20px;
}
table{
    width:100%;
    border-collapse:collapse;
}
table th, table td{
    padding:12px;
    text-align:left;
    border-bottom:1px solid #ddd;
}
table th{
    background:#2563eb;
    color:white;
    border-radius:8px;
}
.action-btn{
    padding:6px 12px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    margin-right:5px;
    transition:0.3s;
}
.edit-btn{
    background:#f59e0b;
    color:white;
}
.edit-btn:hover{
    background:#d97706;
}
.delete-btn{
    background:#ef4444;
    color:white;
}
.delete-btn:hover{
    background:#b91c1c;
}
</style>
</head>
<body>

<?php include 'sidebar.php'; ?>
<?php include 'header.php'; ?>

<div class="main-content">
    <div class="table-container">
        <h2>Manage Suppliers</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT * FROM suppliers";
                $result = mysqli_query($conn,$query);
                while($row = mysqli_fetch_assoc($result)){
                    echo "<tr>
                        <td>".$row['id']."</td>
                        <td>".$row['name']."</td>
                        <td>".$row['contact']."</td>
                        <td>".$row['email']."</td>
                        <td>
                            <a href='edit_supplier.php?id=".$row['id']."' class='action-btn edit-btn'>Edit</a>
                            <a href='delete_supplier.php?id=".$row['id']."' class='action-btn delete-btn'>Delete</a>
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