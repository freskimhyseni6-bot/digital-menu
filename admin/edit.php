<?php
require_once __DIR__ . '/../config.php';
require_admin();

$idRaw = is_post() ? input_str($_POST, 'id') : input_str($_GET, 'id');
if (!is_valid_id($idRaw)) {
    flash_set('error', 'Invalid item.');
    redirect('dashboard.php');
}
$itemId = (int) $idRaw;

$stmt = db()->prepare('SELECT id, category_id, name, description, price FROM menu_items WHERE id = :id');
$stmt->execute([':id' => $itemId]);
$item = $stmt->fetch();
if (!$item) {
    flash_set('error', 'That item no longer exists.');
    redirect('dashboard.php');
}

$categories = get_categories();
$errors     = [];
$form       = [
    'name'        => $item['name'],
    'description' => $item['description'],
    'price'       => number_format((float) $item['price'], 2, '.', ''),
    'category_id' => (string) $item['category_id'],
];

if (is_post()) {
    csrf_verify();
    $result = validate_item($_POST);
    $errors = $result['errors'];
    $form   = $result['clean'];

    if (!$errors) {
        $upd = db()->prepare(
            'UPDATE menu_items
                SET category_id = :category_id, name = :name, description = :description, price = :price
              WHERE id = :id'
        );
        $upd->execute([
            ':category_id' => (int) $form['category_id'],
            ':name'        => $form['name'],
            ':description' => $form['description'],
            ':price'       => $form['price'],
            ':id'          => $itemId,
        ]);
        flash_set('success', '“' . $form['name'] . '” was updated.');
        redirect('dashboard.php');
    }
}

$pageTitle  = 'Edit item';
$formAction = 'edit.php';
$submitText = 'Save changes';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="page-head">
    <div>
        <p class="eyebrow">Menu</p>
        <h1>Edit item</h1>
    </div>
</div>

<section class="panel narrow">
    <?php if ($errors): ?>
        <div class="alert alert-error" role="alert">Please fix the highlighted fields and try again.</div>
    <?php endif; ?>
    <?php require __DIR__ . '/../includes/item_form.php'; ?>
</section>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
