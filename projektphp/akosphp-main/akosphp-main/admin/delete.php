<?php
require_once __DIR__ . '/../functions.php';
$id = $_GET['id'] ?? '';
$apartment = fetch_apartment($pdo, $id);

if (!$apartment) {
    http_response_code(404);
    echo 'Apartment not found.';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    delete_apartment($pdo, $id);
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Apartment</title>
    <link rel="stylesheet" href="../assets/styles.css">
</head>
<body>
<main class="tarto">
    <h1>Delete Apartment</h1>
    <p>Are you sure you want to delete "<?php echo e($apartment['title']); ?>"?</p>
    <form method="post">
        <button type="submit" class="gomb">Delete</button>
        <a class="gomb gomb-korvonal" href="index.php">Cancel</a>
    </form>
</main>
</body>
</html>
