<?php

session_start();

$con = new PDO("mysql:host=localhost;dbname=account","root","");
if(isset($_POST['login']))
{
    $email = $_POST['e'];
    $password = $_POST['p'];

    $sql = $con->prepare("SELECT * FROM id WHERE email = :e AND password = :p");

    $sql->bindParam(':e', $email, PDO::PARAM_STR);
    $sql->bindParam(':p', $password, PDO::PARAM_STR);

    $sql->execute();

    if($sql->rowCount() > 0)
{
    $row = $sql->fetch(PDO::FETCH_ASSOC);

    $_SESSION['user_id'] = $row['id'];

    $_SESSION['role'] = $row['role'];

    header("Location: index.php");
    exit();
}
    else
    {
        echo "❌ Wrong email or password";
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
    <link rel="stylesheet" href="amancss.css">
</head>
<body>

<div class="container">

    <h2>LOGIN</h2>

    <form action="" method="POST">

        <input type="email" name="e" placeholder="Enter your email" required><br>

        <input type="password" name="p" placeholder="Enter your password" required><br>

        <button type="submit" name="login">Login</button>

    </form>

</div>

</body>
</html>