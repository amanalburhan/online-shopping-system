<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<h1>Welcome to Dashboard</h1>

<a href="logout.php">Logout</a> 
 
 
 
 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="amancss.css">
</head>
<body>

<div class="container">

    <h2>WELCOME TO DASHBOARD 🎉</h2>

    <p>You logged in successfully.</p>

    <br>

    <a href="login.php">
        <button>Logout</button>
    </a>

</div>

</body>
</html>