<?php
require_once __DIR__ . '/functions.php';
$pageTitle = 'Contact';
$apartments = fetch_all_apartments($pdo);
$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'apartment_id' => $_POST['apartment_id'] ?? '',
        'name' => trim($_POST['name'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'message' => trim($_POST['message'] ?? ''),
    ];

    if ($data['name'] === '' || $data['email'] === '' || $data['message'] === '') {
        $errors[] = 'Name, email, and message are required.';
    }

    if (!$errors) {
        create_inquiry($pdo, $data);
        $message = 'Your request has been submitted.';
        $data = ['apartment_id' => '', 'name' => '', 'email' => '', 'phone' => '', 'message' => ''];
    }
}

include __DIR__ . '/header.php';
?>
<h2>Contact</h2>
<p>Email: info@apartment-rentals.local</p>
<p>Phone: +36 30 000 0000</p>

<h3>Send a rental request</h3>
<?php if ($message): ?>
    <p class="sikeres"><?php echo e($message); ?></p>
<?php endif; ?>
<?php if ($errors): ?>
    <ul class="hiba-lista">
        <?php foreach ($errors as $error): ?>
            <li><?php echo e($error); ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<form method="post" class="urlap-racs">
    <label>
        Apartment
        <select name="apartment_id">
            <option value="">No preference</option>
            <?php foreach ($apartments as $apartment): ?>
                <option value="<?php echo e($apartment['id']); ?>">
                    <?php echo e($apartment['title']); ?> - <?php echo e($apartment['city']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>
        Name
        <input type="text" name="name" required>
    </label>
    <label>
        Email
        <input type="email" name="email" required>
    </label>
    <label>
        Phone
        <input type="text" name="phone">
    </label>
    <label>
        Message
        <textarea name="message" rows="5" required></textarea>
    </label>
    <button type="submit" class="gomb">Send</button>
</form>
<?php include __DIR__ . '/footer.php'; ?>
