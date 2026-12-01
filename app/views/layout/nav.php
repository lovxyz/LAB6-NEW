<nav class="topbar">
  <div class="topbar-inner">
    <a class="brand" href="<?= htmlspecialchars(site_url('/products')) ?>" aria-label="Inventra products">
      <span class="brand-mark">I</span><span>Inventra</span>
    </a>
    <div class="nav-actions">
      <span class="nav-user"><?= htmlspecialchars($_SESSION['username'] ?? 'Administrator') ?></span>
      <form method="post" action="<?= htmlspecialchars(site_url('/logout')) ?>">
        <button class="btn btn-secondary btn-small" type="submit">Logout</button>
      </form>
    </div>
  </div>
</nav>
