<?php
require_once __DIR__ . '/../config.php';
require_admin();

$categories = get_categories();
$errors     = [];
$form       = ['name' => '', 'description' => '', 'price' => '', 'category_id' => ''];

if (is_post()) {
    csrf_verify();
    $result = validate_item($_POST);
    $errors = $result['errors'];
    $form   = $result['clean'];

    if (!$errors) {
        $stmt = db()->prepare(
            'INSERT INTO menu_items (category_id, name, description, price)
             VALUES (:category_id, :name, :description, :price)'
        );
        $stmt->execute([
            ':category_id' => (int) $form['category_id'],
            ':name'        => $form['name'],
            ':description' => $form['description'],
            ':price'       => $form['price'],
        ]);
        flash_set('success', '“' . $form['name'] . '” was added to the menu.');
        redirect('dashboard.php');
    }
}

$pageTitle  = 'Add item';
$formAction = 'add.php';
$submitText = 'Add to menu';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="page-head">
    <div>
        <p class="eyebrow">Menu</p>
        <h1>Add a new item</h1>
    </div>
</div>

<section class="panel narrow">
    <?php if ($errors): ?>
        <div class="alert alert-error" role="alert">Please fix the highlighted fields and try again.</div>
    <?php endif; ?>
    <?php if (!$categories): ?>
        <p class="muted">You need at least one category first. <a href="dashboard.php#categories">Add a category</a>.</p>
    <?php else: ?>
        <?php require __DIR__ . '/../includes/item_form.php'; ?>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
