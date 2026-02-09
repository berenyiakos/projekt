<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Apartments for Rent';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($pageTitle); ?></title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<header class="fejlec">
    <div class="tarto">
        <h1>Apartment Rentals</h1>
        <nav class="navigacio">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="listings.php">Listings</a>
            <a href="search.php">Search</a>
            <a href="contact.php">Contact</a>
        </nav>
    </div>
</header>
<main class="tarto">
