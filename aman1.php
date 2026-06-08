<?php
$con = new PDO("mysql:host=localhost;dbname=account", "root", "");

if (isset($_POST['signin'])) {

    $name     = $_POST['n'];
    $email    = $_POST['e'];
    $password = $_POST['p'];

    // Cookies
    if (isset($_POST['remind'])) {

        setcookie('saved_name', $name, time() + (7 * 24 * 60 * 60), "/");
        setcookie('saved_email', $email, time() + (7 * 24 * 60 * 60), "/");

    } else {

        setcookie('saved_name', '', time() - 3600, "/");
        setcookie('saved_email', '', time() - 3600, "/");
    }

    
    if (strlen($password) < 8) {

        echo "❌ Password must be at least 8 characters";

    } elseif (!preg_match("/[A-Z]/", $password)) {

        echo "❌ Password must contain a capital letter";

    } elseif (!preg_match("/[0-9]/", $password)) {

        echo "❌ Password must contain a number";

    } else {

        $sql = $con->prepare("INSERT INTO id (name, email, password) VALUES (:n, :e, :p)");

        $sql->bindParam(':n', $name, PDO::PARAM_STR);
        $sql->bindParam(':e', $email, PDO::PARAM_STR);
        $sql->bindParam(':p', $password, PDO::PARAM_STR);

        $sql->execute();

        echo "✅ Account created successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGN IN</title>
    <link rel="stylesheet" href="amancss.css">
</head>

<body>

<div class="container">

    <h2>CREATE YOUR ACCOUNT</h2>

    <form action="aman1.php" method="POST">

        <input type="text" 
               name="n" 
               placeholder="Enter your name"
               value="<?php echo isset($_COOKIE['saved_name']) ? htmlspecialchars($_COOKIE['saved_name']) : ''; ?>" 
               required><br>

        <input type="email" 
               name="e" 
               placeholder="Enter your email"
               value="<?php echo isset($_COOKIE['saved_email']) ? htmlspecialchars($_COOKIE['saved_email']) : ''; ?>" 
               required><br>

        <input type="password" 
               name="p" 
               placeholder="Enter your password" 
               required><br>

        <button type="submit" name="signin">Sign In</button>

        <input type="checkbox" 
               id="remind" 
               name="remind"
               <?php echo isset($_COOKIE['saved_name']) ? 'checked' : ''; ?>>

        <label for="remind">Remind me later</label>

        <p>Already have an account?</p>

        <a href="login.php">Login here</a>

    </form>

</div>

</body>
</html>