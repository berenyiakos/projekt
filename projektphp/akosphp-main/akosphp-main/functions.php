<?php
require_once __DIR__ . '/db.php';

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function fetch_all_apartments(PDO $pdo)
{
    $stmt = $pdo->query('SELECT * FROM apartments ORDER BY created_at DESC');
    return $stmt->fetchAll();
}

function fetch_apartment(PDO $pdo, $id)
{
    $stmt = $pdo->prepare('SELECT * FROM apartments WHERE id = :id');
    $stmt->execute([':id' => (int)$id]);
    return $stmt->fetch();
}

function create_apartment(PDO $pdo, array $data)
{
    $stmt = $pdo->prepare('INSERT INTO apartments (title, city, address, rooms, size_sqm, price_per_month, description) VALUES (:title, :city, :address, :rooms, :size_sqm, :price, :description)');
    $stmt->execute([
        ':title' => $data['title'],
        ':city' => $data['city'],
        ':address' => $data['address'],
        ':rooms' => (int)$data['rooms'],
        ':size_sqm' => (int)$data['size_sqm'],
        ':price' => (int)$data['price_per_month'],
        ':description' => $data['description'],
    ]);
}

function update_apartment(PDO $pdo, $id, array $data)
{
    $stmt = $pdo->prepare('UPDATE apartments SET title = :title, city = :city, address = :address, rooms = :rooms, size_sqm = :size_sqm, price_per_month = :price, description = :description WHERE id = :id');
    $stmt->execute([
        ':id' => (int)$id,
        ':title' => $data['title'],
        ':city' => $data['city'],
        ':address' => $data['address'],
        ':rooms' => (int)$data['rooms'],
        ':size_sqm' => (int)$data['size_sqm'],
        ':price' => (int)$data['price_per_month'],
        ':description' => $data['description'],
    ]);
}

function delete_apartment(PDO $pdo, $id)
{
    $stmt = $pdo->prepare('DELETE FROM apartments WHERE id = :id');
    $stmt->execute([':id' => (int)$id]);
}

function search_apartments(PDO $pdo, array $filters)
{
    $sql = 'SELECT * FROM apartments WHERE 1=1';
    $params = [];

    if (!empty($filters['city'])) {
        $sql .= ' AND city LIKE :city';
        $params[':city'] = '%' . $filters['city'] . '%';
    }

    if (!empty($filters['max_price'])) {
        $sql .= ' AND price_per_month <= :max_price';
        $params[':max_price'] = (int)$filters['max_price'];
    }

    if (!empty($filters['rooms'])) {
        $sql .= ' AND rooms = :rooms';
        $params[':rooms'] = (int)$filters['rooms'];
    }

    $sql .= ' ORDER BY created_at DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function create_inquiry(PDO $pdo, array $data)
{
    $stmt = $pdo->prepare('INSERT INTO inquiries (apartment_id, name, email, phone, message) VALUES (:apartment_id, :name, :email, :phone, :message)');
    $stmt->execute([
        ':apartment_id' => $data['apartment_id'] !== '' ? (int)$data['apartment_id'] : null,
        ':name' => $data['name'],
        ':email' => $data['email'],
        ':phone' => $data['phone'],
        ':message' => $data['message'],
    ]);
}

function validate_apartment(array $data)
{
    $errors = [];

    if ($data['title'] === '') {
        $errors[] = 'Title is required.';
    }

    if ($data['city'] === '') {
        $errors[] = 'City is required.';
    }

    if ($data['address'] === '') {
        $errors[] = 'Address is required.';
    }

    if ($data['rooms'] === '' || (int)$data['rooms'] <= 0) {
        $errors[] = 'Rooms must be a positive number.';
    }

    if ($data['size_sqm'] === '' || (int)$data['size_sqm'] <= 0) {
        $errors[] = 'Size must be a positive number.';
    }

    if ($data['price_per_month'] === '' || (int)$data['price_per_month'] <= 0) {
        $errors[] = 'Monthly price must be a positive number.';
    }

    return $errors;
}
