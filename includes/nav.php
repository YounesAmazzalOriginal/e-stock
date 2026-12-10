<nav class="bg-surface text-text flex items-center w-full justify-between px-10 py-6">
    <a class="text-xl font-bold" href="index.php">E-Stock Pro</a>

    <div class="flex gap-10 items-center">
        <a href="index.php">Dashboard</a>
        <a href="stock.php">Stock</a>
        <a href="users.php">Users</a>

        <?php if (! isset($_SESSION["user_id"])): ?>

            <a href="login.php">Login</a>

        <?php else: ?>

            <div class="flex items-center gap-4">
                <a href=""
                class="w-10 h-10 rounded-full text-primary flex items-center justify-center
                font-bold border border-primary text-sm">
                    <?php echo strtoupper(substr($_SESSION["email"], 0, 2)) ?>
                </a>

                <a href="logout.php"
                class="w-7 h-7 rounded-full text-primary flex items-center justify-center
                font-bold border border-primary text-[12px]">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </a>
            </div>

        <?php endif; ?>
    </div>
</nav>