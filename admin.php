<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$con = new PDO("mysql:host=localhost;dbname=account","root","");

/* GET USER INFO */

$sql = $con->prepare("SELECT name, role FROM id WHERE id = :id");

$sql->bindParam(':id', $_SESSION['user_id']);

$sql->execute();

$user = $sql->fetch(PDO::FETCH_ASSOC);

$_SESSION['role'] = $user['role'];

/* ONLY ADMIN */

if($_SESSION['role'] != 'admin'){
    header("Location:index.php");
    exit();
}

/* DELETE USER */

if(isset($_GET['delete'])){

    $delete = $_GET['delete'];

    $del = $con->prepare("DELETE FROM id WHERE id=:id");

    $del->bindParam(':id', $delete);

    $del->execute();

    header("Location: admin.php");
}

/* MAKE ADMIN */

if(isset($_GET['admin'])){

    $admin = $_GET['admin'];

    $up = $con->prepare("UPDATE id SET role='admin' WHERE id=:id");

    $up->bindParam(':id', $admin);

    $up->execute();

    header("Location: admin.php");
}

/* PRODUCTS COUNT */

$p = $con->query("SELECT COUNT(*) as total FROM products");

$products = $p->fetch(PDO::FETCH_ASSOC);

/* USERS COUNT */

$u = $con->query("SELECT COUNT(*) as total FROM id");

$users = $u->fetch(PDO::FETCH_ASSOC);

/* CART COUNT */

$c = $con->query("SELECT COUNT(*) as total FROM cart");

$cart = $c->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="admin.css">

</head>

<body>

<div class="container">

    <!-- SIDEBAR -->

    <div class="sidebar">

        <h2>Just Ask</h2>

        <a href="index.php">Dashboard</a>

        <a href="addproduct.php">Add Product</a>

        <a href="admin.php">Manage Users</a>

        <a href="cart.php">Cart</a>

        <a href="logout.php">Logout</a>

    </div>

    <!-- MAIN -->

    <div class="main">

        <!-- TOPBAR -->

        <div class="topbar">

            <h1>Admin Dashboard</h1>

            <h3>
                Welcome, <?php echo $user['name']; ?> 👋
            </h3>

        </div>

        <!-- CARDS -->

        <div class="cards">

            <div class="card">

                <h2><?php echo $products['total']; ?></h2>

                <p>Total Products</p>

            </div>

            <div class="card">

                <h2><?php echo $users['total']; ?></h2>

                <p>Total Users</p>

            </div>

            <div class="card">

                <h2><?php echo $cart['total']; ?></h2>

                <p>Cart Items</p>

            </div>

        </div>

        <!-- USERS TABLE -->

        <div class="users-table">

            <h2>Manage Users</h2>

            <table>

                <tr>

                    <th>ID</th>

                    <th>Name</th>

                    <th>Email</th>

                    <th>Role</th>

                    <th>Actions</th>

                </tr>

<?php

$getusers = $con->query("SELECT * FROM id");

while($row = $getusers->fetch(PDO::FETCH_ASSOC)){

?>

<tr>

    <td><?php echo $row['id']; ?></td>

    <td><?php echo $row['name']; ?></td>

    <td><?php echo $row['email']; ?></td>

    <td><?php echo $row['role']; ?></td>

    <td>

        <a class="delete-btn"
           href="admin.php?delete=<?php echo $row['id']; ?>">
           Delete
        </a>

<?php if($row['role'] != 'admin'){ ?>

        <a class="admin-btn"
           href="admin.php?admin=<?php echo $row['id']; ?>">
           Make Admin
        </a>

<?php } ?>

    </td>

</tr>

<?php } ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>