
<?php
    session_start();
    $page_title = "Add product";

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

    require_once "../app/helpers/Permission.php";
    Permission::load();
    //

    if ($_SESSION["role"] !== "Admin") {
    header("Location: index.php");
    exit;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST" && $_SESSION["role"] == "Admin") {
    $name     = htmlspecialchars(ucfirst($_POST["name"]));
    $category = htmlspecialchars(ucfirst($_POST["category"]));
    $price    = (int) htmlspecialchars($_POST["price"]);
    $quantity = (int) htmlspecialchars($_POST["quantity"]);

    $productController->create($name, $category, $price, $quantity);

    header("Location: stock.php");
    exit;
    }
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


    <form action="" method="post"
        class="w-full max-w-md mx-auto mt-10 bg-surface border border-border rounded-2xl p-8 flex flex-col gap-5">

        <div class="flex flex-col gap-2 mb-3">
            <h1 class="text-2xl font-bold text-text">Add Product</h1>
            <p class="text-muted text-sm">Add a new product to your inventory.</p>
        </div>

        <div class="flex flex-col gap-2">
            <label for="name" class="text-sm font-medium text-text">Product Name</label>
            <input type="text" id="name" name="name"
                placeholder="Enter product name"
                class="w-full bg-background border border-border rounded-lg px-4 py-3 text-text text-sm outline-none transition-all placeholder:text-muted/50 user-invalid:border-danger user-valid:border-success focus:border-primary focus:ring-2 focus:ring-primary/20"
                required />
        </div>

        <div class="flex flex-col gap-2">
            <label for="category" class="text-sm font-medium text-text">Category</label>
            <input type="text" id="category" name="category"
                placeholder="Enter category"
                class="w-full bg-background border border-border rounded-lg px-4 py-3 text-text text-sm outline-none transition-all placeholder:text-muted/50 user-invalid:border-danger user-valid:border-success focus:border-primary focus:ring-2 focus:ring-primary/20"
                required />
        </div>

        <div class="flex flex-col gap-2">
            <label for="price" class="text-sm font-medium text-text">Price (MAD)</label>
            <input type="number" id="price" name="price"
                placeholder="Enter product price"
                min="0.01" step="0.01"
                class="w-full bg-background border border-border rounded-lg px-4 py-3 text-text text-sm outline-none transition-all placeholder:text-muted/50 user-invalid:border-danger user-valid:border-success focus:border-primary focus:ring-2 focus:ring-primary/20"
                required />
        </div>

        <div class="flex flex-col gap-2">
            <label for="quantity" class="text-sm font-medium text-text">Quantity</label>
            <input type="number" id="quantity" name="quantity"
                placeholder="Enter available quantity"
                min="0" step="1"
                class="w-full bg-background border border-border rounded-lg px-4 py-3 text-text text-sm outline-none transition-all placeholder:text-muted/50 user-invalid:border-danger user-valid:border-success focus:border-primary focus:ring-2 focus:ring-primary/20"
                required />
        </div>

        <button type="submit"
            class="w-full bg-primary text-white font-semibold text-sm py-3 rounded-lg hover:opacity-90 active:scale-[0.98] transition-all mt-2">
            Add Product
        </button>

        <p class="text-center text-xs text-muted">
            E-Stock Pro · Inventory Management System
        </p>
    </form>



</body>
</html>