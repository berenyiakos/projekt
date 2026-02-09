<?php
require_once __DIR__ . '/../functions.php';
$errors = [];
$data = [
    'title' => '',
    'city' => '',
    'address' => '',
    'rooms' => '',
    'size_sqm' => '',
    'price_per_month' => '',
    'description' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'title' => trim($_POST['title'] ?? ''),
        'city' => trim($_POST['city'] ?? ''),
        'address' => trim($_POST['address'] ?? ''),
        'rooms' => trim($_POST['rooms'] ?? ''),
        'size_sqm' => trim($_POST['size_sqm'] ?? ''),
        'price_per_month' => trim($_POST['price_per_month'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
    ];

    $errors = validate_apartment($data);

    if (!$errors) {
        create_apartment($pdo, $data);
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Apartment</title>
    <link rel="stylesheet" href="../assets/styles.css">
</head>
<body>
<main class="tarto">
    <h1>Add Apartment</h1>
    <?php if ($errors): ?>
        <ul class="hiba-lista">
            <?php foreach ($errors as $error): ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <form method="post" class="urlap-racs">
        <label>Title <input type="text" name="title" value="<?php echo e($data['title']); ?>" required></label>
        <label>City <input type="text" name="city" value="<?php echo e($data['city']); ?>" required></label>
        <label>Address <input type="text" name="address" value="<?php echo e($data['address']); ?>" required></label>
        <label>Rooms <input type="number" name="rooms" min="1" value="<?php echo e($data['rooms']); ?>" required></label>
        <label>Size (sqm) <input type="number" name="size_sqm" min="1" value="<?php echo e($data['size_sqm']); ?>" required></label>
        <label>Monthly price (HUF) <input type="number" name="price_per_month" min="1" value="<?php echo e($data['price_per_month']); ?>" required></label>
        <label>Description <textarea name="description" rows="5"><?php echo e($data['description']); ?></textarea></label>
        <button type="submit" class="gomb">Save</button>
        <a class="gomb gomb-korvonal" href="index.php">Cancel</a>
    </form>
</main>
</body>
</html>
