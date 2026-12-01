<?php $pageTitle = 'Sign in'; include APP_DIR . 'views/layout/head.php'; ?>
<body class="login-body">
  <main class="login-shell">
    <section class="login-card" aria-labelledby="login-title">
      <a class="brand brand-login" href="<?= htmlspecialchars(site_url('/login')) ?>">
        <span class="brand-mark">I</span><span>Inventra</span>
      </a>
      <div class="login-heading">
        <h1 id="login-title">Welcome back</h1>
        <p>Sign in to manage your inventory.</p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-error" role="alert"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="post" action="<?= htmlspecialchars(site_url('/login')) ?>" class="login-form">
        <div class="field">
          <label for="username">Username</label>
          <input id="username" name="username" autocomplete="username" required autofocus>
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input id="password" name="password" type="password" autocomplete="current-password" required>
        </div>
        <button class="btn btn-primary btn-full" type="submit">Sign in</button>
      </form>
    </section>
  </main>
</body>
</html>
