<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$con = new PDO("mysql:host=localhost;dbname=account","root","");

/* USER INFO */
$sql = $con->prepare("SELECT name FROM id WHERE id = :id");
$sql->bindParam(':id', $_SESSION['user_id'], PDO::PARAM_INT);
$sql->execute();

$user = $sql->fetch(PDO::FETCH_ASSOC);

/* TOTAL PRODUCTS */
$p = $con->query("SELECT COUNT(*) as total FROM products");
$products = $p->fetch(PDO::FETCH_ASSOC);

/* TOTAL USERS */
$u = $con->query("SELECT COUNT(*) as total FROM id");
$users = $u->fetch(PDO::FETCH_ASSOC);

/* TOTAL CART */
$c = $con->query("SELECT COUNT(*) as total FROM cart");
$cart = $c->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Dashboard</title>

    <link rel="stylesheet" href="indexcss.css">

</head>
<body>

<div class="container">

    <!-- MENU -->

    <div class="menu">

        <input type="checkbox" id="toggle">

        <label for="toggle" class="burger">
            ☰
        </label>

        <div class="dropdown">

            <a href="index.php">Dashboard</a>
            <a href="products.php">Products</a>

            <?php if($_SESSION['role'] == 'admin') { ?>

                <a href="admin.php">Admin Panel</a>

            <?php } ?>

            <a href="cart.php">Cart</a>

            <a href="logout.php">Logout</a>

        </div>

    </div>

    <!-- MAIN -->

    <div class="main">

        <div class="topbar">

            <h2>
                Welcome, <?php echo $user['name']; ?> 👋
            </h2>

        </div>

        <!-- ADMIN DASHBOARD -->

        <?php if($_SESSION['role'] == 'admin') { ?>

            <div class="cards">

                <div class="card">

                    <h1><?php echo $products['total']; ?></h1>

                    <p>Total Products</p>

                </div>

                <div class="card">

                    <h1><?php echo $users['total']; ?></h1>

                    <p>Total Users</p>

                </div>

                <div class="card">

                    <h1><?php echo $cart['total']; ?></h1>

                    <p>Cart Items</p>

                </div>

            </div>

        <!-- USER DASHBOARD -->

        <?php } else { ?>

            <div class="cards">

                <div class="card">

                    <h2>Cart</h2>

                    <p>Your Shopping Cart</p>

                </div>

                <div class="card">

                    <h2>Shop</h2>

                    <p>Browse Products</p>
                    <a href="products.php">Products</a>

                </div>

            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>