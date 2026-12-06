<?php
require_once __DIR__ . '/config.php';
header('Cache-Control: no-cache, must-revalidate');

// Fetch every category with its items (changes made in the admin panel show up immediately)
$stmt = db()->prepare(
    'SELECT c.id AS category_id, c.name AS category_name,
            m.id AS item_id, m.name, m.description, m.price
       FROM categories c
  LEFT JOIN menu_items m ON m.category_id = c.id
   ORDER BY c.id ASC, m.id ASC'
);
$stmt->execute();

$menu = [];
foreach ($stmt->fetchAll() as $row) {
    $cid = (int) $row['category_id'];
    if (!isset($menu[$cid])) {
        $menu[$cid] = ['name' => $row['category_name'], 'items' => []];
    }
    if ($row['item_id'] !== null) {
        $menu[$cid]['items'][] = $row;
    }
}
// Hide categories that have no items yet
$menu = array_filter($menu, function ($c) {
    return count($c['items']) > 0;
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(RESTAURANT_NAME) ?> – Menu</title>
    <meta name="description" content="Digital menu of <?= e(RESTAURANT_NAME) ?>: international dishes, desserts and drinks.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="public">

<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php"><?= e(RESTAURANT_NAME) ?></a>
        <a class="nav-link" href="admin/login.php">Staff login</a>
    </div>
</header>

<section class="hero">
    <div class="container">
        <p class="eyebrow">International Kitchen</p>
        <h1><?= e(RESTAURANT_NAME) ?></h1>
        <p class="lead"><?= e(RESTAURANT_TAGLINE) ?></p>
        <a class="btn btn-gold" href="#menu">Explore the menu</a>
    </div>
</section>

<?php if ($menu): ?>
<nav class="cat-nav" aria-label="Menu categories">
    <div class="container cat-nav-inner">
        <?php foreach ($menu as $cid => $cat): ?>
            <a href="#cat-<?= (int) $cid ?>"><?= e($cat['name']) ?></a>
        <?php endforeach; ?>
    </div>
</nav>
<?php endif; ?>

<main id="menu" class="container menu-wrap">
    <?php if (!$menu): ?>
        <p class="empty">Our menu is being updated. Please check back soon.</p>
    <?php endif; ?>

    <?php foreach ($menu as $cid => $cat): ?>
        <section class="menu-section" id="cat-<?= (int) $cid ?>">
            <h2 class="section-title"><span><?= e($cat['name']) ?></span></h2>
            <div class="menu-grid">
                <?php foreach ($cat['items'] as $item): ?>
                    <article class="menu-card">
                        <div class="card-top">
                            <h3><?= e($item['name']) ?></h3>
                            <span class="price"><?= e(format_price($item['price'])) ?></span>
                        </div>
                        <?php if ($item['description'] !== ''): ?>
                            <p><?= e($item['description']) ?></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
</main>

<footer class="site-footer">
    <div class="container">
        <p class="footer-brand"><?= e(RESTAURANT_NAME) ?></p>
        <p>All prices are in euros (€) and include taxes.</p>
        <p class="small">&copy; <?= date('Y') ?> <?= e(RESTAURANT_NAME) ?> · <a href="admin/login.php">Staff login</a></p>
    </div>
</footer>

</body>
</html>
