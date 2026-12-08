
<?php

    // Load configuration and classes
    require_once "../config/database.php";

    require_once "../app/models/Auth.php";
    require_once "../app/models/Product.php";
    require_once "../app/models/Stock.php";
    require_once "../app/models/User.php";

    require_once "../app/controllers/AuthController.php";
    require_once "../app/controllers/ProductController.php";
    require_once "../app/controllers/StockController.php";
    require_once "../app/controllers/UserController.php";

    // Database connection
    $database = new Database(
    "localhost",
    "root",
    "",
    3306,
    "stock_db",
    "utf8mb4"
    );

    $conn = $database->getConnection();

    // Controllers
    $authController    = new AuthController($conn);
    $productController = new ProductController($conn);
    $stockController   = new StockController($conn);
    $userController    = new UserController($conn);

?>

<script>
    let total_products = <?php echo count($productController->index()); ?>;
    let total_stock = <?php echo array_sum(array_column($stockController->index(), "quantity")); ?>;
    let total_users = <?php echo count($userController->index()); ?>;
</script>

<!DOCTYPE html>
<html lang="fr">
<head>
    <?php require_once "../includes/head.php"; ?>
</head>
<body class="bg-background">
    <?php include_once "../includes/nav.php"; ?>

    <section>
        <div>
            <h1>
                Total Products: <?php echo count($productController->index()); ?>
            </h1>
            <div class="w-64 h-40">
                <canvas id="total_products"></canvas>
            </div>
        </div>

        <div>
            <h1>
                Total Stock: <?php
                                 echo array_sum(array_column($stockController->index(), "quantity"));
                             ?>
            </h1>
            <div class="w-64 h-40">
                <canvas id="total_stock"></canvas>
            </div>

        </div>

        <div>
            <h1>
                Total Users: <?php echo count($userController->index()); ?>
            </h1>
            </div>
            <div class="w-64 h-40">
                <canvas id="total_users"></canvas>
            </div>

        </div>
    </section>


</body>
</html>