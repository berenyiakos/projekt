<?php
require_once __DIR__ . '/functions.php';
$pageTitle = 'Listings';
$apartments = fetch_all_apartments($pdo);
include __DIR__ . '/header.php';
?>
<h2>Available Apartments</h2>
<?php if (!$apartments): ?>
    <p>No listings yet. Please check back later.</p>
<?php else: ?>
    <div class="kartya-racs">
        <?php foreach ($apartments as $apartment): ?>
            <article class="kartya">
                <h3><?php echo e($apartment['title']); ?></h3>
                <p><strong>City:</strong> <?php echo e($apartment['city']); ?></p>
                <p><strong>Address:</strong> <?php echo e($apartment['address']); ?></p>
                <p><strong>Rooms:</strong> <?php echo e($apartment['rooms']); ?></p>
                <p><strong>Size:</strong> <?php echo e($apartment['size_sqm']); ?> sqm</p>
                <p><strong>Monthly price:</strong> <?php echo e($apartment['price_per_month']); ?> HUF</p>
                <p><?php echo nl2br(e($apartment['description'])); ?></p>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/footer.php'; ?>
