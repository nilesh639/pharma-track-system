<?php
include 'db.php';

$search = $_POST['search'];

$query = mysqli_query($conn,"SELECT * FROM medicines WHERE name LIKE '%$search%' ORDER BY id DESC");

while($row = mysqli_fetch_assoc($query)){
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