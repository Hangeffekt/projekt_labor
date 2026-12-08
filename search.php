<?php
$query = trim((string)($_GET['q'] ?? ''));
$products = $query !== '' ? search_products($query) : [];
?>
<section class="search-results-page">
    <h1>Keresési találatok</h1>
    <?php if ($query === ''): ?>
        <p>Írj be egy keresőkifejezést a termékek megtalálásához.</p>
    <?php else: ?>
        <p class="search-results-caption">Keresés erre: <strong><?= htmlspecialchars($query, ENT_QUOTES, 'UTF-8') ?></strong></p>
        <?php if (empty($products)): ?>
            <div class="no-products">Nincs találat erre a keresésre.</div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <?php include 'product_tile.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>
