<?php
session_start();
include 'db.php';
$message = '';
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn,$query);
    if(mysqli_num_rows($result) == 1){
        $_SESSION['user'] = $username;
        header("Location: dashboard.php");
        exit();
    }else{
        $message = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PharmaTrack Login</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
body{
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    background:#f1f5f9;
    font-family: Arial, sans-serif;
}
.login-container{
    background:white;
    padding:40px;
    border-radius:12px;
    box-shadow:0 4px 20px rgba(0,0,0,0.1);
    width:350px;
    text-align:center;
}
.login-container h2{
    margin-bottom:25px;
    color:#1e293b;
}
.login-container input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:8px;
    outline:none;
    transition:0.3s;
}
.login-container input:focus{
    border-color:#2563eb;
}
.login-container button{
    width:100%;
    padding:12px;
    margin-top:15px;
    background:#2563eb;
    border:none;
    color:white;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s;
}
.login-container button:hover{
    background:#1d4ed8;
}
.message{
    color:red;
    margin-bottom:10px;
    font-weight:bold;
}
</style>
</head>
<body>

<div class="login-container">
    <h2>PharmaTrack Login</h2>
    <?php if($message != ''){ echo '<div class="message">'.$message.'</div>'; } ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
</div>

</body>
</html>