<nav class="bg-surface text-text flex items-center w-full justify-between px-10 py-6">
    <a class="text-xl font-bold" href="index.php">E-Stock Pro</a>

    <div class="flex gap-10 items-center">
        <a href="index.php">Dashboard</a>
        <a href="stock.php">Stock</a>

        <?php if (! isset($_SESSION["user_id"])): ?>

            <a href="login.php">Login</a>
            <a href="signup.php">Signup</a>

        <?php else: ?>
            <!-- admin -->
            <?php if ($_SESSION["role"] == "Admin"): ?>
            <a class="text-primary" href="add-product.php">Add product</a>
            <a class="text-primary" href="users.php">Users</a>
            <?php endif; ?>

            <div class="flex items-center gap-4">
                <p class="px-3 py-1.5 rounded-lg bg-primary/10 text-primary border border-primary/20 text-xs font-semibold tracking-wide uppercase">
                    <?php echo htmlspecialchars($_SESSION["role"]); ?>
                </p>


                <a href="logout.php"
                class="w-7 h-7 rounded-full text-primary flex items-center justify-center
                font-bold border border-primary text-[12px]">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </a>
            </div>

        <?php endif; ?>
    </div>
</nav>