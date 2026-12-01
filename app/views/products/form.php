<!doctype html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= $product ? 'Edit' : 'Add' ?> Product</title><link rel="stylesheet" href="/assets/style.css"></head>
<body>
<?php
$pageTitle = $product ? 'Edit Product' : 'Add Product';
include APP_DIR . 'views/layout/head.php';
function inventra_form_value($key, $product, $old) {
  if (!empty($old) && array_key_exists($key, $old)) return $old[$key];
  return $product[$key] ?? '';
}
?>
<?php include APP_DIR . 'views/layout/nav.php'; ?>
<main class="container form-container">
  <header class="page-header form-page-header">
    <div>
      <h1><?= $product ? 'Edit Product' : 'Add Product' ?></h1>
      <p><?= $product ? 'Update inventory information.' : 'Create a new inventory item.' ?></p>
    </div>
  </header>

  <section class="form-card">
    <form method="post" action="<?= htmlspecialchars(site_url($action)) ?>">
      <div class="field">
        <label for="product_name">Product name</label>
        <input id="product_name" name="product_name" maxlength="100" value="<?= htmlspecialchars(inventra_form_value('product_name', $product, $old), ENT_QUOTES, 'UTF-8') ?>" required>
        <?php if (!empty($errors['product_name'])): ?>
          <span class="field-error"><?= htmlspecialchars($errors['product_name']) ?></span>
        <?php endif; ?>
      </div>

      <div class="field">
        <label for="description">Description</label>
        <textarea id="description" name="description" required><?= htmlspecialchars(inventra_form_value('description', $product, $old), ENT_QUOTES, 'UTF-8') ?></textarea>
        <?php if (!empty($errors['description'])): ?>
          <span class="field-error"><?= htmlspecialchars($errors['description']) ?></span>
        <?php endif; ?>
      </div>

      <div class="form-grid">
        <div class="field">
          <label for="price">Price</label>
          <input id="price" name="price" type="number" step="0.01" min="0" value="<?= htmlspecialchars(inventra_form_value('price', $product, $old), ENT_QUOTES, 'UTF-8') ?>" required>
          <?php if (!empty($errors['price'])): ?>
            <span class="field-error"><?= htmlspecialchars($errors['price']) ?></span>
          <?php endif; ?>
        </div>

        <div class="field">
          <label for="quantity">Quantity</label>
          <input id="quantity" name="quantity" type="number" min="0" step="1" value="<?= htmlspecialchars(inventra_form_value('quantity', $product, $old), ENT_QUOTES, 'UTF-8') ?>" required>
          <?php if (!empty($errors['quantity'])): ?>
            <span class="field-error"><?= htmlspecialchars($errors['quantity']) ?></span>
          <?php endif; ?>
        </div>
      </div>

      <div class="form-actions">
        <a class="btn btn-secondary" href="<?= htmlspecialchars(site_url('/products')) ?>">Cancel</a>
        <button class="btn btn-primary" type="submit">Save Product</button>
      </div>
    </form>
  </section>
</main>
</body>
</html>
