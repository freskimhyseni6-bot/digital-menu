<?php
/**
 * Shared add/edit form.
 * Expects: $form (name, description, price, category_id), $errors, $categories, $formAction, $submitText, optional $itemId
 */
if (!defined('DB_NAME')) { http_response_code(403); exit('Direct access is not allowed.'); }
?>
<form method="post" action="<?= e($formAction) ?>" class="form" novalidate>
    <?= csrf_field() ?>
    <?php if (!empty($itemId)): ?>
        <input type="hidden" name="id" value="<?= (int) $itemId ?>">
    <?php endif; ?>

    <div class="field <?= isset($errors['name']) ? 'has-error' : '' ?>">
        <label for="name">Item name</label>
        <input type="text" id="name" name="name" maxlength="100" required value="<?= e($form['name']) ?>" placeholder="e.g. Spaghetti Carbonara">
        <?php if (isset($errors['name'])): ?><p class="field-error"><?= e($errors['name']) ?></p><?php endif; ?>
    </div>

    <div class="field <?= isset($errors['category_id']) ? 'has-error' : '' ?>">
        <label for="category_id">Category</label>
        <select id="category_id" name="category_id" required>
            <option value="">Select a category…</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat['id'] ?>" <?= ((string) $form['category_id'] === (string) $cat['id']) ? 'selected' : '' ?>>
                    <?= e($cat['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['category_id'])): ?><p class="field-error"><?= e($errors['category_id']) ?></p><?php endif; ?>
    </div>

    <div class="field <?= isset($errors['description']) ? 'has-error' : '' ?>">
        <label for="description">Short description</label>
        <textarea id="description" name="description" rows="3" maxlength="255" placeholder="A short, appetising description (max. 255 characters)"><?= e($form['description']) ?></textarea>
        <?php if (isset($errors['description'])): ?><p class="field-error"><?= e($errors['description']) ?></p><?php endif; ?>
    </div>

    <div class="field <?= isset($errors['price']) ? 'has-error' : '' ?>">
        <label for="price">Price (€)</label>
        <input type="text" inputmode="decimal" id="price" name="price" required value="<?= e($form['price']) ?>" placeholder="9.50">
        <?php if (isset($errors['price'])): ?><p class="field-error"><?= e($errors['price']) ?></p><?php endif; ?>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-gold"><?= e($submitText) ?></button>
        <a href="dashboard.php" class="btn btn-ghost">Cancel</a>
    </div>
</form>
