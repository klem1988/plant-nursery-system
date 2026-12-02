CREATE DATABASE IF NOT EXISTS plant_nursery_db;
USE plant_nursery_db;

CREATE TABLE plants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plant_name VARCHAR(150) NOT NULL,
    variety VARCHAR(100) NOT NULL,
    growing_area VARCHAR(50) NOT NULL,
    quantity INT NOT NULL
);

-- Fictional sample records
INSERT INTO plants (plant_name, variety, growing_area, quantity) VALUES
('Tomato', 'Cherry', 'Seedling Bed 1', 3),
('Pechay', 'Native', 'Seedling Bed 2', 40),
('Eggplant', 'Long Purple', 'Shade House A', 15);
