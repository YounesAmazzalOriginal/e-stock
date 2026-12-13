<?php
    session_start();
    $page_title = "Users";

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
    if (! Permission::can("manage_users")) {
    header("Location: index.php");
    exit;
    }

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
    // $productController = new ProductController($conn);
    // $stockController   = new StockController($conn);
    $userController = new UserController($conn);

    $roles = [
    "Admin"    => count($userController->getUsersByRole("Admin")),
    "Manager"  => count($userController->getUsersByRole("Manager")),
    "Employee" => count($userController->getUsersByRole("Employee")),
    ];

    // Delete user
    if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["user_id"])) {
    if (! Permission::can("manage_users")) {
        header("Location: index.php");
        exit;
    }
    $user_id = (int) $_GET["user_id"];
    $userController->delete($user_id);

    header("Location: users.php");
    exit;
    }
?>

<script>
    const roles = <?php echo json_encode($roles); ?>;
</script>


<!DOCTYPE html>
<html lang="fr">
<head>
    <?php require_once "../includes/head.php"; ?>
    <script defer src="assets/js/users.js"></script>
</head>
<body class="bg-background text-text">
    <?php include_once "../includes/nav.php"; ?>

    <section class="flex flex-wrap items-center justify-center gap-6 md:gap-10 mt-6 md:mt-10 px-4 md:px-10">
        <div class="bg-surface w-full sm:w-80 px-6 py-4 flex flex-col gap-6 rounded-xl border-l-2 border-primary">
            <h1>
                Total Users: <?php echo count($userController->index()); ?>
            </h1>
        </div>
        <div class="bg-surface w-full sm:w-80 px-6 py-4 flex flex-col gap-6 rounded-xl border-l-2 border-primary">
            <h1>
                Managers: <?php echo count($userController->getUsersByRole("Manager")); ?>
            </h1>
        </div>
        <div class="bg-surface w-full sm:w-80 px-6 py-4 flex flex-col gap-6 rounded-xl border-l-2 border-primary">
            <h1>
                Admins: <?php echo count($userController->getUsersByRole("Admin")); ?>
            </h1>
        </div>

        <select name="" id="visualisation_type"
            class="w-full sm:w-auto bg-surface border border-border text-text text-sm rounded-lg px-4 py-3 outline-none focus:border-primary focus:ring-1 focus:ring-primary/30 transition-all cursor-pointer hover:border-primary/50"
        >
            <option value="users_table">Users table</option>
            <option value="users_graph">Users graph</option>
        </select>
    </section>


    <table id="users_table" class="w-[92%] md:w-[80%] mx-auto mt-6 md:mt-10 mb-10 text-left border-collapse overflow-hidden rounded-xl bg-surface shadow-lg">
        <tr class="hidden md:table-row bg-[#252C3A] text-muted uppercase text-xs tracking-wider">
            <th class="px-6 py-4 font-semibold">ID</th>
            <th class="px-6 py-4 font-semibold">Email</th>
            <th class="px-6 py-4 font-semibold">Role</th>
            <?php if (isset($_SESSION["role"]) && $_SESSION["role"] == "Admin"): ?>
            <th class="px-6 py-4 font-semibold text-center">Actions</th>
            <?php endif; ?>
        </tr>

        <?php foreach ($userController->index() as $user): ?>
        <tr class="block md:table-row p-4 md:p-0 border-b border-border hover:bg-[#222936] transition-colors duration-200 text-sm">
            <td data-label="ID" class="flex md:table-cell items-center justify-between gap-4 py-2 md:px-6 md:py-4 text-muted font-medium before:content-[attr(data-label)] before:text-xs before:uppercase before:font-medium before:text-muted md:before:hidden">
                <?php echo $user["id"] ?>
            </td>

            <td data-label="Email" class="flex md:table-cell items-center justify-between gap-4 py-2 md:px-6 md:py-4 font-medium text-white before:content-[attr(data-label)] before:text-xs before:uppercase before:font-medium before:text-muted md:before:hidden">
                <span class="break-all text-right md:text-left">
                    <?php echo htmlspecialchars($user["email"]) ?>
                </span>
            </td>

            <td data-label="Role" class="flex md:table-cell items-center justify-between gap-4 py-2 md:px-6 md:py-4 before:content-[attr(data-label)] before:text-xs before:uppercase before:font-medium before:text-muted md:before:hidden">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                    <?php echo $user["role"] === "Admin"
                            ? 'bg-purple-500/10 text-purple-400'
                            : ($user["role"] === "Manager"
                            ? 'bg-blue-500/10 text-blue-400'
                            : 'bg-gray-500/10 text-gray-400') ?>">
                    <?php echo htmlspecialchars($user["role"]) ?>
                </span>
            </td>

            <?php if (isset($_SESSION["role"]) && $_SESSION["role"] == "Admin"): ?>
            <td data-label="Actions" class="flex md:table-cell items-center justify-between gap-4 py-2 md:px-6 md:py-4 before:content-[attr(data-label)] before:text-xs before:uppercase before:font-medium before:text-muted md:before:hidden">
                <div class="flex items-center justify-end md:justify-center gap-3">
                    <form method="post" action="user-edit.php">
                        <input type="hidden" name="user_id" value="<?php echo $user["id"] ?>">
                        <button type="submit" class="text-warning text-xs font-medium border border-warning/40 rounded-lg px-3 py-2 hover:bg-warning/10 transition-colors">
                            Edit
                        </button>
                    </form>

                    <form method="get">
                        <input type="hidden" name="user_id" value="<?php echo $user["id"] ?>">
                        <button type="submit" class="text-danger text-xs font-medium border border-danger/40 rounded-lg px-3 py-2 hover:bg-danger/10 transition-colors">
                            Delete
                        </button>
                    </form>
                </div>
            </td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </table>

    <div id="users_graph" class="hidden w-[92%] md:w-[80%] mx-auto mt-6 md:mt-10 mb-10 h-72 md:h-80 text-left overflow-hidden rounded-xl bg-surface shadow-lg p-4 md:p-6">
        <canvas id="category_stats"></canvas>
    </div>
</body>
</html>