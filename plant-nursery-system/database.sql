CREATE DATABASE IF NOT EXISTS plant_nursery_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE plant_nursery_db;

CREATE TABLE IF NOT EXISTS plants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plant_name VARCHAR(150) NOT NULL,
    variety VARCHAR(100) NOT NULL,
    growing_area VARCHAR(50) NOT NULL,
    quantity INT NOT NULL
) ENGINE=InnoDB;

INSERT INTO plants (plant_name, variety, growing_area, quantity) VALUES
('Mango Seedling', 'Carabao', 'Greenhouse A', 85),
('Calamansi', 'Native Seedless', 'Shade House B', 60),
('Tomato', 'Cherry', 'Seedling Bed 1', 3);
