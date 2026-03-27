<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
}
include 'db.php';

$id = $_GET['id'];
$delete = "DELETE FROM medicines WHERE id='$id'";
mysqli_query($conn,$delete);

header("Location: manage_medicine.php");
exit();
?>