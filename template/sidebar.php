
<aside class="sidebar">
    <div class="brand">Inventaris Barang</div>

    <nav>
        <?php if (Auth::check()): ?>
            <a href="<?= BASE_URL ?>/dashboard/index"
               class="<?= $routeKey === 'dashboard/index' ? 'active' : '' ?>">
                Dashboard
            </a>
            <a href="<?= BASE_URL ?>/barang/index"
               class="<?= $routeKey === 'barang/index' ? 'active' : '' ?>">
                Data Barang
            </a>

            <?php if (isAdmin()): ?>
            <a href="<?= BASE_URL ?>/barang/tambah"
               class="<?= $routeKey === 'barang/tambah' ? 'active' : '' ?>">
                Tambah Barang
            </a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>/auth/logout">
                Logout
            </a>

        <?php else: ?>
            <a href="<?= BASE_URL ?>/auth/login"
               class="<?= $routeKey === 'auth/login' ? 'active' : '' ?>">
                Login
            </a>

            <a href="<?= BASE_URL ?>/auth/register"
               class="<?= $routeKey === 'auth/register' ? 'active' : '' ?>">
                Registrasi
            </a>

        <?php endif; ?>
    </nav>
</aside>
