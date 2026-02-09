<?php
require_once __DIR__ . '/functions.php';
$pageTitle = 'Apartment Rentals';
include __DIR__ . '/header.php';
?>
<section class="bevezeto">
    <h2>Find your next home</h2>
    <p>Browse trusted apartment listings and send a rental request in minutes.</p>
    <div class="bevezeto-gombok">
        <a class="gomb" href="listings.php">View Listings</a>
        <a class="gomb gomb-korvonal" href="search.php">Search</a>
    </div>
</section>

<section class="info-racs">
    <div>
        <h3>Curated apartments</h3>
        <p>Every listing is reviewed and kept up to date.</p>
    </div>
    <div>
        <h3>Simple inquiries</h3>
        <p>Send your rental request directly from the contact form.</p>
    </div>
    <div>
        <h3>Local expertise</h3>
        <p>Our team knows the best neighborhoods and amenities.</p>
    </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
