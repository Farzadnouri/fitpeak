-- FitPeak Database Setup
-- Run this in phpMyAdmin before using products.php

CREATE DATABASE IF NOT EXISTS fitpeak;
USE fitpeak;

-- Drop tables if they already exist (safe to re-import)
DROP TABLE IF EXISTS Products;
DROP TABLE IF EXISTS Categories;

-- Categories table
CREATE TABLE Categories (
    categoryID   INT          AUTO_INCREMENT PRIMARY KEY,
    categoryName VARCHAR(100) NOT NULL
);

-- Products table
CREATE TABLE Products (
    productID   INT            AUTO_INCREMENT PRIMARY KEY,
    categoryID  INT            NOT NULL,
    productCode VARCHAR(20)    NOT NULL,
    productName VARCHAR(150)   NOT NULL,
    listPrice   DECIMAL(10,2)  NOT NULL
);

-- ===== SAMPLE CATEGORIES =====
INSERT INTO Categories (categoryName) VALUES
('Supplements'),
('Equipment'),
('Apparel');

-- ===== SAMPLE PRODUCTS =====
INSERT INTO Products (categoryID, productCode, productName, listPrice) VALUES
-- Supplements
(1, 'SUP-001', 'Whey Protein Powder 2kg',        89.99),
(1, 'SUP-002', 'Pre-Workout Energy Boost 300g',   54.99),
(1, 'SUP-003', 'BCAA Recovery Mix 400g',          39.99),
(1, 'SUP-004', 'Creatine Monohydrate 500g',       34.99),
(1, 'SUP-005', 'Multivitamin Sports Pack 90caps', 29.99),
-- Equipment
(2, 'EQP-001', 'Adjustable Dumbbell Set 20kg',   199.99),
(2, 'EQP-002', 'Resistance Band Set – 5 Levels',  29.99),
(2, 'EQP-003', 'Premium Yoga Mat 6mm',             49.99),
(2, 'EQP-004', 'Pull-Up Bar – Door Mount',         44.99),
(2, 'EQP-005', 'Foam Roller – Deep Tissue',        34.99),
-- Apparel
(3, 'APP-001', 'FitPeak Training Tee – Black',     39.99),
(3, 'APP-002', 'Compression Shorts 7 inch',        44.99),
(3, 'APP-003', 'Athletic Hoodie – FitPeak Logo',   79.99),
(3, 'APP-004', 'Training Gloves – Padded Grip',    24.99),
(3, 'APP-005', 'Running Cap – Moisture Wick',      19.99);
