<?php
require_once __DIR__ . '/functions.php';
$pageTitle = 'Search Listings';
$filters = [
    'city' => $_GET['city'] ?? '',
    'max_price' => $_GET['max_price'] ?? '',
    'rooms' => $_GET['rooms'] ?? '',
];
$apartments = search_apartments($pdo, $filters);
include __DIR__ . '/header.php';
?>
<h2>Search Apartments</h2>
<form method="get" class="urlap-racs">
    <label>
        City
        <input type="text" name="city" value="<?php echo e($filters['city']); ?>">
    </label>
    <label>
        Max monthly price (HUF)
        <input type="number" name="max_price" min="0" value="<?php echo e($filters['max_price']); ?>">
    </label>
    <label>
        Rooms
        <input type="number" name="rooms" min="0" value="<?php echo e($filters['rooms']); ?>">
    </label>
    <button type="submit" class="gomb">Search</button>
</form>

<?php if (!$apartments): ?>
    <p>No matching apartments.</p>
<?php else: ?>
    <div class="kartya-racs">
        <?php foreach ($apartments as $apartment): ?>
            <article class="kartya">
                <h3><?php echo e($apartment['title']); ?></h3>
                <p><strong>City:</strong> <?php echo e($apartment['city']); ?></p>
                <p><strong>Rooms:</strong> <?php echo e($apartment['rooms']); ?></p>
                <p><strong>Monthly price:</strong> <?php echo e($apartment['price_per_month']); ?> HUF</p>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/footer.php'; ?>
