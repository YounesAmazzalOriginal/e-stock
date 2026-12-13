<nav class="bg-surface text-text w-full px-5 md:px-10 py-4 md:py-6">
    <div class="flex items-center justify-between">
        <a class="text-xl font-bold" href="index.php">E-Stock Pro</a>

        <!-- Bouton burger (mobile uniquement) -->
        <button id="nav-toggle" type="button"
                class="md:hidden w-10 h-10 flex items-center justify-center rounded-lg border border-primary/30 text-primary"
                aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="nav-menu">
            <i id="nav-icon" class="fa-solid fa-bars"></i>
        </button>

        <!-- Menu desktop -->
        <div class="hidden md:flex gap-10 items-center">
            <?php include __DIR__ . '/nav-links.php'; ?>
        </div>
    </div>

    <!-- Menu mobile -->
    <div id="nav-menu" class="hidden md:hidden mt-4 flex-col gap-4 border-t border-primary/10 pt-4">
        <?php include __DIR__ . '/nav-links.php'; ?>
    </div>
</nav>

<script>
    const toggle = document.getElementById('nav-toggle');
    const menu = document.getElementById('nav-menu');
    const icon = document.getElementById('nav-icon');

    toggle.addEventListener('click', () => {
        const open = menu.classList.toggle('hidden') === false;
        menu.classList.toggle('flex', open);
        toggle.setAttribute('aria-expanded', open);
        icon.className = open ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
    });
</script>