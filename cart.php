<?php

session_start();
$con = new PDO("mysql:host=localhost;dbname=account","root","");
/*
=========================
CREATE CART SESSION
=========================
*/

if(!isset($_SESSION['cart'])){

    $_SESSION['cart'] = [];
}

/*
=========================
REMOVE PRODUCT
=========================
*/

if(isset($_GET['remove'])){

    $id = $_GET['remove'];

    unset($_SESSION['cart'][$id]);

    header("Location: cart.php");

    exit();
}

/*
=========================
INCREASE QUANTITY
=========================
*/

if(isset($_GET['increase'])){

    $id = $_GET['increase'];

    $_SESSION['cart'][$id]++;

    header("Location: cart.php");

    exit();
}

/*
=========================
DECREASE QUANTITY
=========================
*/

if(isset($_GET['decrease'])){

    $id = $_GET['decrease'];

    if($_SESSION['cart'][$id] > 1){

        $_SESSION['cart'][$id]--;

    }else{

        unset($_SESSION['cart'][$id]);
    }

    header("Location: cart.php");

    exit();
    if(isset($_POST['checkout'])){

    if(isset($_SESSION['user_id'])){

        $user_id = $_SESSION['user_id'];

        $total = 0;

        /*
        =========================
        CALCULATE TOTAL
        =========================
        */

        foreach($_SESSION['cart'] as $id => $qty){

            $sql = $con->prepare(
                "SELECT * FROM products WHERE id=?"
            );

            $sql->execute([$id]);

            $product = $sql->fetch();

            $subtotal =
            $product['price'] * $qty;

            $total += $subtotal;
        }

        /*
        =========================
        INSERT ORDER
        =========================
        */

        $insertOrder = $con->prepare(
            "INSERT INTO orders
            (user_id,total_price)

            VALUES(?,?)"
        );

        $insertOrder->execute([
            $user_id,
            $total
        ]);

        /*
        =========================
        GET ORDER ID
        =========================
        */

        $order_id = $con->lastInsertId();

        /*
        =========================
        INSERT ORDER ITEMS
        =========================
        */

        foreach($_SESSION['cart']
        as $id => $qty){

            $sql = $con->prepare(
                "SELECT * FROM products
                 WHERE id=?"
            );

            $sql->execute([$id]);

            $product = $sql->fetch();

            $insertItems = $con->prepare(

                "INSERT INTO order_items

                (order_id,product_id,
                 quantity,price)

                 VALUES(?,?,?,?)"
            );

            $insertItems->execute([

                $order_id,

                $id,

                $qty,

                $product['price']
            ]);
        }

        /*
        =========================
        CLEAR CART
        =========================
        */

        unset($_SESSION['cart']);

        echo "
        <script>

        alert('Order Placed Successfully');

        window.location='products.php';

        </script>
        ";
    }
}
}

?>
<!DOCTYPE html>
<html>

<head>

    <title>Cart Page</title>

    <link rel="stylesheet"
          href="cart.css">

</head>

<body>

<div class="cart-container">

    <h1>
        Shopping Cart
    </h1>

<?php

if(empty($_SESSION['cart'])){

    echo "<h2 class='empty'>
            Cart Is Empty
          </h2>";

}else{

$total = 0;

foreach($_SESSION['cart'] as $id => $qty){

    $sql = $con->prepare("SELECT * FROM products WHERE id=?"  );

    $sql->execute([$id]);

    $product = $sql->fetch();

    $subtotal = $product['price'] * $qty;

    $total += $subtotal;

?>

<div class="cart-box">

    <div class="left">

        <img src="images/<?= $product['image']; ?>">

    </div>

    <div class="right">

        <h2>
            <?= $product['name']; ?>
        </h2>

        <p>
            <?= $product['description']; ?>
        </p>

        <h3>
            Price:
            $<?= $product['price']; ?>
        </h3>

        <h3>
            Quantity:
            <?= $qty; ?>
        </h3>

        <h3>
            Subtotal:
            $<?= $subtotal; ?>
        </h3>

        <div class="buttons">

            <a class="increase"
               href="cart.php?increase=<?= $id; ?>">
               +
            </a>

            <a class="decrease"
               href="cart.php?decrease=<?= $id; ?>">
               -
            </a>

            <a class="remove"
               href="cart.php?remove=<?= $id; ?>">
               Remove
            </a>

        </div>

    </div>

</div>

<?php } ?>

<div class="total-box">

    <h1>
        Total:
        $<?= $total; ?>
    </h1>

  <form method="POST">

    <button class="checkout"
            name="checkout">

        Checkout

    </button>

</form>

</div>

<?php } ?>

</div>

</body>
</html>