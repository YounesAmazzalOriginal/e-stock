
<?php
    session_start();

    $page_title = "Home";

    require_once "../config/database.php";

    require_once "../app/models/Auth.php";
    require_once "../app/models/Product.php";
    require_once "../app/models/Stock.php";
    require_once "../app/models/User.php";

    require_once "../app/controllers/AuthController.php";
    require_once "../app/controllers/ProductController.php";
    require_once "../app/controllers/StockController.php";
    require_once "../app/controllers/UserController.php";

    require_once "../app/helpers/Permission.php";
    Permission::load();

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
    let category_stats = <?php echo json_encode($productController->getCategoryStats()); ?>;
</script>

<!DOCTYPE html>
<html lang="fr">
<head>
    <?php require_once "../includes/head.php"; ?>
    <script defer src="assets/js/dashboard.js"></script>
</head>
<body class="bg-background text-text">
    <?php include_once "../includes/nav.php"; ?>


    <section class="flex flex-wrap items-center justify-center gap-6 md:gap-10 mt-6 md:mt-10 px-4 md:px-10 pb-10">

        <div class="bg-surface w-full sm:w-80 px-6 py-4 flex flex-col gap-6 rounded-xl border-l-2 border-primary">
            <h1>
                Total Products: <?php echo count($productController->index()); ?>
            </h1>
        </div>

        <div class="bg-surface w-full sm:w-80 px-6 py-4 flex flex-col gap-6 rounded-xl border-l-2 border-primary">
            <h1>
                Total Stock: <?php
                                 echo array_sum(array_column($stockController->index(), "quantity"));
                             ?>
            </h1>
        </div>

        <div class="bg-surface w-full sm:w-80 px-6 py-4 flex flex-col gap-6 rounded-xl border-l-2 border-primary">
            <h1>
                Total Users: <?php echo count($userController->index()); ?>
            </h1>
        </div>

        <div class="bg-surface basis-full lg:basis-[80%] px-4 sm:px-5 md:px-10 py-4 flex flex-col gap-6 rounded-xl">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h1>Categories & quantities</h1>
                <select
                    id="graph_type"
                    class="bg-background w-full sm:w-fit border border-border rounded-lg px-4 py-3 text-sm outline-none"
                >
                    <option value="bar">Bar</option>
                    <option value="line">Line</option>
                    <option value="pie">Pie</option>
                    <option value="doughnut">Doughnut</option>
                    <option value="polarArea">Polar Area</option>
                    <option value="radar">Radar</option>
                </select>
            </div>

            <div class="relative w-full h-64 md:h-80">
                <canvas id="category_stats"></canvas>
            </div>
        </div>

    </section>


</body>
</html>