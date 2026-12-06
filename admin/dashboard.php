<?php
require_once __DIR__ . '/../config.php';
require_admin();

/* ---- Category actions (add / rename) – POST + CSRF -------------------------- */
if (is_post()) {
    csrf_verify();
    $action = input_str($_POST, 'action');
    $name   = input_str($_POST, 'name');

    if ($action === 'add_category') {
        $err = validate_category_name($name);
        if ($err === '' && category_name_exists($name)) {
            $err = 'A category with this name already exists.';
        }
        if ($err === '') {
            try {
                $stmt = db()->prepare('INSERT INTO categories (name) VALUES (:name)');
                $stmt->execute([':name' => $name]);
                flash_set('success', 'Category “' . $name . '” was added.');
            } catch (PDOException $ex) {
                flash_set('error', 'A category with this name already exists.');
            }
        } else {
            flash_set('error', $err);
        }
    } elseif ($action === 'rename_category') {
        $idRaw = input_str($_POST, 'id');
        $err   = '';
        if (!is_valid_id($idRaw) || !category_exists((int) $idRaw)) {
            $err = 'That category could not be found.';
        } else {
            $err = validate_category_name($name);
            if ($err === '' && category_name_exists($name, (int) $idRaw)) {
                $err = 'A category with this name already exists.';
            }
        }
        if ($err === '') {
            try {
                $stmt = db()->prepare('UPDATE categories SET name = :name WHERE id = :id');
                $stmt->execute([':name' => $name, ':id' => (int) $idRaw]);
                flash_set('success', 'Category renamed to “' . $name . '”.');
            } catch (PDOException $ex) {
                flash_set('error', 'A category with this name already exists.');
            }
        } else {
            flash_set('error', $err);
        }
    } else {
        flash_set('error', 'Unknown action.');
    }
    redirect('dashboard.php');
}

/* ---- Data for the page ------------------------------------------------------ */
$categories = get_categories();

$stmt = db()->prepare(
    'SELECT m.id, m.name, m.description, m.price, c.name AS category_name
       FROM menu_items m
       JOIN categories c ON c.id = m.category_id
   ORDER BY c.id ASC, m.id ASC'
);
$stmt->execute();
$items = $stmt->fetchAll();

$counts = [];
$cstmt = db()->prepare('SELECT category_id, COUNT(*) AS n FROM menu_items GROUP BY category_id');
$cstmt->execute();
foreach ($cstmt->fetchAll() as $r) {
    $counts[(int) $r['category_id']] = (int) $r['n'];
}

$pageTitle = 'Dashboard';
require __DIR__ . '/../includes/admin_header.php';
?>

<div class="page-head">
    <div>
        <p class="eyebrow">Welcome back, <?= e($_SESSION['admin_username'] ?? 'admin') ?></p>
        <h1>Menu dashboard</h1>
    </div>
    <a href="add.php" class="btn btn-gold">+ Add new item</a>
</div>

<?= flash_render() ?>

<div class="stats">
    <div class="stat"><span class="stat-num"><?= count($items) ?></span><span class="stat-label">Menu items</span></div>
    <div class="stat"><span class="stat-num"><?= count($categories) ?></span><span class="stat-label">Categories</span></div>
</div>

<section class="panel" id="categories">
    <h2>Categories</h2>
    <form method="post" action="dashboard.php" class="inline-add">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add_category">
        <label class="sr-only" for="new_category">New category name</label>
        <input type="text" id="new_category" name="name" maxlength="60" required placeholder="New category name, e.g. Salads">
        <button type="submit" class="btn btn-gold btn-sm">Add category</button>
    </form>

    <?php if (!$categories): ?>
        <p class="muted">No categories yet. Add your first category above.</p>
    <?php else: ?>
        <ul class="cat-list">
            <?php foreach ($categories as $cat): ?>
                <li>
                    <form method="post" action="dashboard.php" class="inline-add">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="rename_category">
                        <input type="hidden" name="id" value="<?= (int) $cat['id'] ?>">
                        <label class="sr-only" for="cat_<?= (int) $cat['id'] ?>">Category name</label>
                        <input type="text" id="cat_<?= (int) $cat['id'] ?>" name="name" maxlength="60" required value="<?= e($cat['name']) ?>">
                        <span class="badge"><?= isset($counts[(int) $cat['id']]) ? $counts[(int) $cat['id']] : 0 ?> items</span>
                        <button type="submit" class="btn btn-ghost btn-sm">Rename</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<section class="panel" id="items">
    <h2>All menu items</h2>
    <?php if (!$items): ?>
        <p class="muted">The menu is empty. <a href="add.php">Add your first item</a>.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Name</th><th>Category</th><th>Description</th><th class="num">Price</th><th class="actions-col">Actions</th></tr>
                </thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td data-label="Name"><strong><?= e($item['name']) ?></strong></td>
                        <td data-label="Category"><span class="badge"><?= e($item['category_name']) ?></span></td>
                        <td data-label="Description" class="desc"><?= e($item['description']) ?></td>
                        <td data-label="Price" class="num"><?= e(format_price($item['price'])) ?></td>
                        <td data-label="Actions" class="actions-col">
                            <a href="edit.php?id=<?= (int) $item['id'] ?>" class="btn btn-ghost btn-sm">Edit</a>
                            <form method="post" action="delete.php" class="inline-form"
                                  data-confirm="<?= e('Delete “' . $item['name'] . '”? This cannot be undone.') ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
