<?php
    session_start();
    $page_title = "Stock";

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
    // $authController    = new AuthController($conn);
    $productController = new ProductController($conn);
    $stockController   = new StockController($conn);
    // $userController    = new UserController($conn);

    // Search
    $search_stock    = $_GET["search_stock"] ?? "";
    $category_filter = $_GET["category_filter"] ?? "";
    $sort_stock      = $_GET["sort_stock"] ?? "";
    $products        = $stockController->getFilteredProducts(
    $search_stock,
    $category_filter,
    $sort_stock
    );

    // Update quantity
    if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["quantity"])) {

    if (! Permission::can("adjust_quantity")) {
        header("Location: stock.php");
        exit;
    }

    $quantity   = (int) $_GET["quantity"];
    $product_id = (int) $_GET["product_id"];

    $stockController->updateQuantity($product_id, $quantity);

    header("Location: stock.php");
    exit;
    }

    // Manage products
    if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["product_id"], $_GET["action"])) {

    $product_id = (int) $_GET["product_id"];
    $action     = $_GET["action"];

    if ($action === "delete") {

        if (! Permission::can("delete_product")) {
            header("Location: stock.php");
            exit;
        }

        $productController->delete($product_id);

        header("Location: stock.php");
        exit;
    }
    }

    // if ($action === "edit") {
    //     $product = $productController->show($product_id);
    // }
    // };
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <?php require_once "../includes/head.php"; ?>
</head>
<body class="bg-background text-text">
    <?php include_once "../includes/nav.php"; ?>


    <form method="get" class="bg-surface p-4 md:p-5 rounded-xl mt-6 md:mt-8 mx-auto flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3 md:gap-4 w-[90%]">

        <!-- Search -->
        <div class="relative w-full sm:flex-1 sm:min-w-52">
            <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-muted"></i>

            <input
                type="text"
                name="search_stock"
                placeholder="Search products..."
                class="w-full bg-background border border-border rounded-lg px-5 py-3 outline-none focus:border-primary"

            >
        </div>

        <!-- Category Filter -->
        <select
            name="category_filter"
            class="w-full sm:w-auto bg-background border border-border rounded-lg px-4 py-3 outline-none focus:border-primary"

        >
            <option value="">All Categories</option>
            <option value="Informatique">Informatique</option>
            <option value="Accessoires">Accessoires</option>
            <option value="Audio">Audio</option>
        </select>

        <select
            name="sort_stock"
            class="w-full sm:w-auto bg-background border border-border rounded-lg px-4 py-3 outline-none focus:border-primary"
        >
            <option value="">Sort By</option>
            <option value="price_asc">Price: Low to High</option>
            <option value="price_desc">Price: High to Low</option>
        </select>

        <button
            type="submit"
            class="w-full sm:w-auto px-4 py-3 rounded-lg border border-border text-muted hover:text-text hover:border-primary transition"
        >
            Search
        </button>
        <a href="stock.php"
            class="w-full sm:w-auto text-center px-4 py-3 rounded-lg border border-border text-muted hover:text-text hover:border-primary transition"
        >
            Reset
        </a>

    </form>

    <div class="w-[90%] mx-auto mt-6 md:mt-10 mb-10 bg-surface border border-border rounded-xl overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 py-4 px-4 md:px-6 mb-2 md:mb-6">
            <h2 class="text-xl font-bold">Stock Management</h2>

            <a href="export.php"
            class="flex items-center justify-center gap-2 px-4 py-2.5 bg-primary text-white text-sm font-semibold rounded-lg hover:opacity-90 transition">
                <i class="fa-solid fa-file-csv"></i>
                Export CSV
            </a>
        </div>

        <div class="px-4 md:px-6 py-5 border-b border-border flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-lg font-semibold">Inventory</h2>
                <p class="text-sm text-muted mt-1">Manage and monitor your products</p>
            </div>

            <span class="text-sm text-muted">
                <?php echo count($stockController->getFilteredProducts($search_stock, $category_filter, $sort_stock)) ?> products
            </span>
        </div>

        <div class="md:overflow-x-auto">
            <table class="w-full text-left border-collapse block md:table">

                <thead class="hidden md:table-header-group">
                    <tr class="bg-background/50 text-muted text-xs uppercase tracking-wider">
                        <th class="px-6 py-4 font-medium">Id</th>
                        <th class="px-6 py-4 font-medium">Product</th>
                        <th class="px-6 py-4 font-medium">Category</th>
                        <th class="px-6 py-4 font-medium">Price</th>
                        <th class="px-6 py-4 font-medium">Quantity</th>
                        <th class="px-6 py-4 font-medium">Status</th>
                        <?php if (Permission::can("adjust_quantity")): ?>
                            <th class="px-6 py-4 font-medium">Quantity</th>
                        <?php endif; ?>

                        <?php if (Permission::can("delete_product")): ?>
                            <th class="px-6 py-4 font-medium">Action</th>
                        <?php endif; ?>
                    </tr>
                </thead>

                <tbody class="block md:table-row-group divide-y divide-border">

                    <?php foreach ($stockController->getFilteredProducts($search_stock, $category_filter, $sort_stock) as $product): ?>
                        <tr class="block md:table-row p-4 md:p-0 hover:bg-background/40 transition-colors duration-200">

                            <td data-label="Id" class="flex md:table-cell items-center justify-between gap-4 py-2 md:px-6 md:py-4 before:content-[attr(data-label)] before:text-xs before:uppercase before:font-medium before:text-muted md:before:hidden">
                                <span class="font-medium text-text">
                                    <?php echo htmlspecialchars($product["id"]) ?>
                                </span>
                            </td>

                            <td data-label="Product" class="flex md:table-cell items-center justify-between gap-4 py-2 md:px-6 md:py-4 before:content-[attr(data-label)] before:text-xs before:uppercase before:font-medium before:text-muted md:before:hidden">
                                <span class="font-medium text-text">
                                    <?php echo htmlspecialchars($product["name"]) ?>
                                </span>
                            </td>

                            <td data-label="Category" class="flex md:table-cell items-center justify-between gap-4 py-2 md:px-6 md:py-4 before:content-[attr(data-label)] before:text-xs before:uppercase before:font-medium before:text-muted md:before:hidden">
                                <span class="text-sm text-muted">
                                    <?php echo htmlspecialchars($product["category"]) ?>
                                </span>
                            </td>

                            <td data-label="Price" class="flex md:table-cell items-center justify-between gap-4 py-2 md:px-6 md:py-4 before:content-[attr(data-label)] before:text-xs before:uppercase before:font-medium before:text-muted md:before:hidden">
                                <div>
                                    <span class="font-medium tabular-nums">
                                        <?php echo (float) $product["price"] ?>
                                    </span>
                                    <span class="text-xs text-muted">MAD</span>
                                </div>
                            </td>

                            <td data-label="Quantity" class="flex md:table-cell items-center justify-between gap-4 py-2 md:px-6 md:py-4 before:content-[attr(data-label)] before:text-xs before:uppercase before:font-medium before:text-muted md:before:hidden">
                                <div>
                                    <span class="font-medium tabular-nums">
                                        <?php echo (int) $product["quantity"] ?>
                                    </span>
                                    <span class="text-xs text-muted">units</span>
                                </div>
                            </td>

                            <td data-label="Status" class="flex md:table-cell items-center justify-between gap-4 py-2 md:px-6 md:py-4 before:content-[attr(data-label)] before:text-xs before:uppercase before:font-medium before:text-muted md:before:hidden">
                                <?php if ((int) $product["quantity"] === 0): ?>
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium bg-danger/10 text-danger">
                                        <span class="w-1.5 h-1.5 rounded-full bg-danger"></span>
                                        Out of Stock
                                    </span>

                                <?php elseif ((int) $product["quantity"] <= 5): ?>
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium bg-warning/10 text-warning">
                                        <span class="w-1.5 h-1.5 rounded-full bg-warning"></span>
                                        Low Stock
                                    </span>

                                <?php else: ?>
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium bg-success/10 text-success">
                                        <span class="w-1.5 h-1.5 rounded-full bg-success"></span>
                                        Available
                                    </span>
                                <?php endif; ?>
                            </td>

                            <?php if (Permission::can("adjust_quantity")): ?>
                            <td data-label="Adjust" class="flex md:table-cell items-center justify-between gap-4 py-2 md:px-6 md:py-4 before:content-[attr(data-label)] before:text-xs before:uppercase before:font-medium before:text-muted md:before:hidden">
                                <div class="flex items-center gap-3">
                                    <form method="get" class="flex items-center gap-2">
                                        <input type="hidden" name="product_id" value="<?php echo $product["id"] ?>">
                                        <input
                                            class="w-20 sm:w-24 bg-background border border-border text-text text-sm rounded-lg px-3 py-2 outline-none focus:border-primary focus:ring-1 focus:ring-primary transition"
                                            type="number"
                                            name="quantity"
                                            min="0"
                                            placeholder="Qty"
                                            value="<?php echo $product["quantity"] ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="px-4 py-2 bg-primary text-white text-sm font-semibold rounded-lg hover:opacity-90 transition duration-200"
                                        >
                                            Apply
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td data-label="Action" class="flex md:table-cell items-center justify-between gap-4 py-2 md:px-6 md:py-4 before:content-[attr(data-label)] before:text-xs before:uppercase before:font-medium before:text-muted md:before:hidden">
                                <!-- <form action="" method="get">
                                    <input type="hidden" name="product_id" value="<?php echo $product["id"] ?>">
                                    <input type="hidden" name="action" value="edit">

                                    <button class="px-4 py-2 text-sm font-medium text-blue-400 bg-blue-400/10 hover:bg-blue-400/20 rounded-lg transition duration-200">
                                        <i class="fa-solid fa-pen-to-square mr-1"></i>
                                        Edit
                                    </button>
                                </form> -->

                                <?php if (Permission::can("delete_product")): ?>
                                <form action="" method="get">
                                    <input type="hidden" name="product_id" value="<?php echo $product["id"] ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button class="px-4 py-2 text-sm font-medium text-red-400 bg-red-400/10 hover:bg-red-400/20 rounded-lg transition duration-200">
                                        <i class="fa-solid fa-trash mr-1"></i>
                                        Delete
                                    </button>
                                </form>
                                <?php endif; ?>
                            </td>
                            <?php endif; ?>

                        </tr>

                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>
    </div>


</body>
</html>