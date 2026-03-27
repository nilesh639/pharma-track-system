<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}
include 'db.php';

$medicines = $_POST['medicine'];
$quantities = $_POST['quantity'];

$total = 0;
$items = [];

foreach($medicines as $key => $med_id){
    $qty = $quantities[$key];

    $med = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM medicines WHERE id='$med_id'"));
    $price = $med['price'];
    $amount = $price * $qty;

    $total += $amount;

    $items[] = [
        'id'=>$med_id,
        'name'=>$med['name'],
        'qty'=>$qty,
        'price'=>$price
    ];

    $new_qty = $med['quantity'] - $qty;
    mysqli_query($conn,"UPDATE medicines SET quantity='$new_qty' WHERE id='$med_id'");
}

mysqli_query($conn,"INSERT INTO sales(date,total_amount) VALUES(NOW(),'$total')");
$sale_id = mysqli_insert_id($conn);

foreach($items as $item){
    mysqli_query($conn,"INSERT INTO sales_items(sale_id,medicine_id,quantity,price) 
    VALUES('$sale_id','".$item['id']."','".$item['qty']."','".$item['price']."')");
}

header("Location: invoice.php?id=".$sale_id);
exit();
?>