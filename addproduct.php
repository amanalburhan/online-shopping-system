<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if($_SESSION['role'] !== 'admin'){
    header("Location: index.php");
    exit();
}

$con = new PDO("mysql:host=localhost;dbname=account","root","");

$success = "";
$error = "";

if(isset($_POST['add_product'])){

    $name        = trim($_POST['name']);
    $price       = trim($_POST['price']);
    $description = trim($_POST['description']);
    $image_name  = "";

    /* HANDLE IMAGE UPLOAD */
    if(isset($_FILES['image']) && $_FILES['image']['error'] === 0){

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if(in_array($ext, $allowed)){

            $image_name = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], "images/" . $image_name);

        } else {
            $error = "❌ Only JPG, PNG, and WEBP images are allowed.";
        }
    }

    if(empty($error)){

        $sql = $con->prepare("INSERT INTO products (name, price, description, image) VALUES (:name, :price, :description, :image)");
        $sql->bindParam(':name',        $name,        PDO::PARAM_STR);
        $sql->bindParam(':price',       $price,       PDO::PARAM_STR);
        $sql->bindParam(':description', $description, PDO::PARAM_STR);
        $sql->bindParam(':image',       $image_name,  PDO::PARAM_STR);
        $sql->execute();

        $success = "✅ Product added successfully!";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Add Product</title>

    <link rel="stylesheet" href="admin.css">

    <style>
        .form-box {
            background: #1e1e1e;
            padding: 30px;
            border-radius: 12px;
            max-width: 600px;
            margin: 30px auto;
        }
        .form-box input,
        .form-box textarea {
            width: 100%;
            padding: 10px 14px;
            margin: 8px 0 16px;
            border-radius: 8px;
            border: none;
            background: #2a2a2a;
            color: white;
            font-size: 15px;
            box-sizing: border-box;
        }
        .form-box textarea {
            height: 100px;
            resize: vertical;
        }
        .form-box label {
            color: #aaa;
            font-size: 14px;
        }
        .form-box button {
            background: red;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
            width: 100%;
        }
        .form-box button:hover {
            background: darkred;
        }
        .msg {
            text-align: center;
            margin-bottom: 10px;
            font-size: 15px;
        }
    </style>

</head>
<body>

<div class="container">

    <!-- SIDEBAR -->

    <div class="sidebar">

        <h2>Just Ask</h2>

        <a href="index.php">Dashboard</a>
        <a href="admin.php">Manage Products</a>
        <a href="addproduct.php">Add Product</a>
        <a href="#">Orders</a>
        <a href="#">Users</a>
        <a href="cart.php">Cart</a>
        <a href="logout.php">Logout</a>

    </div>

    <!-- MAIN -->

    <div class="main">

        <div class="topbar">
            <h1>Add Product</h1>
        </div>

        <div class="form-box">

            <?php if($success): ?>
                <p class="msg"><?php echo $success; ?></p>
            <?php endif; ?>

            <?php if($error): ?>
                <p class="msg"><?php echo $error; ?></p>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data">

                <label>Product Name</label>
                <input type="text" name="name" placeholder="Enter product name" required>

                <label>Price ($)</label>
                <input type="number" name="price" placeholder="Enter price" step="0.01" min="0" required>

                <label>Description</label>
                <textarea name="description" placeholder="Enter product description" required></textarea>

                <label>Product Image</label>
                <input type="file" name="image" accept="image/*">

                <br><br>

                <button type="submit" name="add_product">Add Product</button>

            </form>

        </div>

    </div>

</div>

</body>
</html>