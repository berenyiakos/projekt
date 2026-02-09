<?php
require_once __DIR__ . '/../functions.php';
$apartments = fetch_all_apartments($pdo);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Apartments</title>
    <link rel="stylesheet" href="../assets/styles.css">
</head>
<body>
<main class="tarto">
    <h1>Admin - Apartments</h1>
    <p><a class="gomb" href="create.php">Add Apartment</a></p>
    <?php if (!$apartments): ?>
        <p>No apartments available.</p>
    <?php else: ?>
        <div class="kartya-racs">
            <?php foreach ($apartments as $apartment): ?>
                <article class="kartya">
                    <h3><?php echo e($apartment['title']); ?></h3>
                    <p><?php echo e($apartment['city']); ?> - <?php echo e($apartment['price_per_month']); ?> HUF</p>
                    <p>
                        <a class="gomb gomb-korvonal" href="edit.php?id=<?php echo e($apartment['id']); ?>">Edit</a>
                        <a class="gomb gomb-korvonal" href="delete.php?id=<?php echo e($apartment['id']); ?>">Delete</a>
                    </p>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
