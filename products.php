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

/* PRODUCTS */
$p = $con->query("SELECT * FROM products");
$products = $p->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Products</title>

    <link rel="stylesheet" href="admin.css">

    <style>
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
            padding: 30px;
        }
        .product-card {
            background: #1e1e1e;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-bottom: 16px;
        }
        .product-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .product-card h2 {
            font-size: 16px;
            margin: 12px 12px 4px;
            color: white;
            text-align: center;
        }
        .product-card p {
            font-size: 13px;
            color: #aaa;
            margin: 0 12px 8px;
            text-align: center;
        }
        .product-card h3 {
            color: red;
            margin: 4px 0 12px;
        }
        .product-card button {
            background: red;
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }
        .product-card button:hover {
            background: darkred;
        }
        .page-title {
            padding: 30px 30px 0;
            font-size: 24px;
            color: white;
        }
    </style>

</head>
<body>

<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <h2>Just Ask</h2>

        <a href="index.php">Dashboard</a>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>

        <?php if($_SESSION['role'] == 'admin'){ ?>
            <a href="admin.php">Admin Panel</a>
            <a href="addproduct.php">Add Product</a>
        <?php } ?>

        <a href="logout.php">Logout</a>

    </div>

    <!-- MAIN -->
    <div class="main">

        <div class="topbar">
            <h1>Products</h1>
            <h3>Welcome, <?php echo $user['name']; ?> 👋</h3>
        </div>

        <div class="products-grid">

            <?php if(count($products) === 0){ ?>
                <p style="color:#aaa; padding:20px;">No products found.</p>
            <?php } ?>

            <?php foreach($products as $row){ ?>

                <div class="product-card">

                    <img src="images/<?= $row['image']; ?>" alt="<?= $row['name']; ?>">

                    <h2><?= $row['name']; ?></h2>

                    <p><?= $row['description']; ?></p>

                    <h3>$<?= number_format($row['price'], 2); ?></h3>

                    <form method="POST" action="add_to_cart.php">

                        <input type="hidden" name="product_id" value="<?= $row['id']; ?>">

                        <button type="submit">Add To Cart</button>

                    </form>

                </div>

            <?php } ?>

        </div>

    </div>

</div>

</body>
</html>