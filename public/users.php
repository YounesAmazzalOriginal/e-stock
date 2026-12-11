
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

    <section class="flex flex-wrap items-center justify-center gap-10 mt-10">
        <div class="bg-surface w-80 px-6 py-4 flex flex-col gap-6 rounded-xl border-l-2 border-primary">
            <h1>
                Total Users: <?php echo count($userController->index()); ?>
            </h1>
        </div>
        <div class="bg-surface w-80 px-6 py-4 flex flex-col gap-6 rounded-xl border-l-2 border-primary">
            <h1>
                Managers: <?php echo count($userController->getUsersByRole("Manager")); ?>
            </h1>
        </div>
        <div class="bg-surface w-80 px-6 py-4 flex flex-col gap-6 rounded-xl border-l-2 border-primary">
            <h1>
                Admins: <?php echo count($userController->getUsersByRole("Admin")); ?>
            </h1>
        </div>

        <select name="" id="visualisation_type"
            class="bg-surface border border-border text-text text-sm rounded-lg px-4 py-3 outline-none focus:border-primary focus:ring-1 focus:ring-primary/30 transition-all cursor-pointer hover:border-primary/50"
        >
            <option value="users_table">Users table</option>
            <option value="users_graph">Users graph</option>
        </select>
    </section>


    <table id="users_table" class="w-[80%] mx-auto mt-10 text-left border-collapse overflow-hidden rounded-xl bg-surface shadow-lg">
        <tr class="bg-[#252C3A] text-muted uppercase text-xs tracking-wider">
            <th class="px-6 py-4 font-semibold">ID</th>
            <th class="px-6 py-4 font-semibold">Email</th>
            <th class="px-6 py-4 font-semibold">Role</th>
            <?php if (isset($_SESSION["role"]) && $_SESSION["role"] == "Admin"): ?>
            <th class="px-6 py-4 font-semibold text-center">Actions</th>
            <?php endif; ?>
        </tr>

        <?php foreach ($userController->index() as $user): ?>
        <tr class="border-b border-border hover:bg-[#222936] transition-colors duration-200 text-sm">
            <td class="px-6 py-4 text-muted font-medium">
                <?php echo $user["id"] ?>
            </td>

            <td class="px-6 py-4 font-medium text-white">
                <?php echo htmlspecialchars($user["email"]) ?>
            </td>

            <td class="px-6 py-4">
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
            <td class="px-6 py-4">
                <div class="flex items-center justify-center gap-3">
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

    <div id="users_graph" class="hidden w-[80%] mx-auto mt-10 h-80 text-left overflow-hidden rounded-xl bg-surface shadow-lg p-6">
        <canvas id="category_stats"></canvas>
    </div>
</body>
</html>