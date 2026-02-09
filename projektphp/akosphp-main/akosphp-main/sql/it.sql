CREATE DATABASE IF NOT EXISTS it;
USE it;

CREATE TABLE apartments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    city VARCHAR(100) NOT NULL,
    address VARCHAR(150) NOT NULL,
    rooms INT NOT NULL,
    size_sqm INT NOT NULL,
    price_per_month INT NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    apartment_id INT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL,
    phone VARCHAR(50),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_inquiries_apartment
        FOREIGN KEY (apartment_id) REFERENCES apartments(id)
        ON DELETE SET NULL
);

INSERT INTO apartments (title, city, address, rooms, size_sqm, price_per_month, description)
VALUES
('City Center Studio', 'Budapest', 'Kossuth Street 12', 1, 32, 180000, 'Compact studio close to metro and shops.'),
('Riverside Two Bedroom', 'Budapest', 'Danube Avenue 5', 2, 62, 280000, 'Bright apartment with river view and balcony.'),
('Family Home with Garden', 'Debrecen', 'Oak Road 9', 3, 85, 240000, 'Quiet neighborhood with a private garden.'),
('Modern Loft', 'Szeged', 'Market Square 3', 2, 70, 260000, 'Open-plan loft with new appliances.');

INSERT INTO inquiries (apartment_id, name, email, phone, message)
VALUES
(1, 'Sample User', 'sample@example.com', '+36 20 111 2222', 'I am interested in viewing this studio next week.');
