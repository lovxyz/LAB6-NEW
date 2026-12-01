<?php $pageTitle = 'Products'; include APP_DIR . 'views/layout/head.php'; ?>
<body>
<?php include APP_DIR . 'views/layout/nav.php'; ?>
<main class="container">
  <header class="page-header">
    <div>
      <h1>Products</h1>
      <p><?= (int)count($products) ?> <?= count($products) === 1 ? 'item' : 'items' ?> in inventory</p>
    </div>
    <a class="btn btn-primary" href="<?= htmlspecialchars(site_url('/products/create')) ?>"><span aria-hidden="true">+</span> Add Product</a>
  </header>

  <?php if (!empty($flash)): ?>
    <div class="alert alert-success" role="status"><?= htmlspecialchars($flash) ?></div>
  <?php endif; ?>
  <?php if (empty($db_configured)): ?>
    <div class="alert alert-warning" role="status">Database not configured. Set the Aiven DB_* environment variables and create the products table.</div>
  <?php endif; ?>

  <?php if (empty($products)): ?>
    <section class="empty-card">
      <div class="empty-icon" aria-hidden="true">I</div>
      <h2>No products yet</h2>
      <p>Add your first product to start managing inventory.</p>
      <a class="btn btn-primary" href="<?= htmlspecialchars(site_url('/products/create')) ?>">Add your first product</a>
    </section>
  <?php else: ?>
    <section class="table-card" aria-label="Products">
      <div class="table-scroll">
        <table>
          <thead>
            <tr>
              <th>Name</th>
              <th>Description</th>
              <th class="align-right">Price</th>
              <th class="align-right">Quantity</th>
              <th>Status</th>
              <th class="align-right">Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($products as $product): ?>
            <?php
              $quantity = (int)$product['quantity'];
              if ($quantity <= 0) { $statusClass = 'status-out'; $statusText = 'Out of stock'; }
              elseif ($quantity < 10) { $statusClass = 'status-low'; $statusText = 'Low stock'; }
              else { $statusClass = 'status-in'; $statusText = 'In stock'; }
            ?>
            <tr>
              <td><strong><?= htmlspecialchars($product['product_name']) ?></strong></td>
              <td class="description-cell"><?= htmlspecialchars($product['description']) ?></td>
              <td class="align-right price-cell">₱<?= number_format((float)$product['price'], 2) ?></td>
              <td class="align-right"><?= number_format($quantity) ?></td>
              <td><span class="status-badge <?= $statusClass ?>"><?= $statusText ?></span></td>
              <td>
                <div class="table-actions">
                  <a class="btn btn-outline btn-small" href="<?= htmlspecialchars(site_url('/products/edit/' . $product['id'])) ?>">Edit</a>
                  <form method="post" action="<?= htmlspecialchars(site_url('/products/delete/' . $product['id'])) ?>" onsubmit="return confirm('Delete this product?')">
                    <button class="btn btn-danger-outline btn-small" type="submit">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  <?php endif; ?>
</main>
</body>
</html>
