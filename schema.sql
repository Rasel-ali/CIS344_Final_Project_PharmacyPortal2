-- CIS 344 Final Project: PharmacyPortal 2.0
-- Database schema
-- Fictional classroom demonstration data only.

CREATE DATABASE IF NOT EXISTS pharmacy_portal_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE pharmacy_portal_db;

-- This script intentionally does not DROP existing tables.
-- If tables already exist, inspect them before making changes.

CREATE TABLE Users (
    userId INT AUTO_INCREMENT PRIMARY KEY,
    userName VARCHAR(50) NOT NULL UNIQUE,
    contactInfo VARCHAR(100) NOT NULL,
    userType ENUM('patient', 'pharmacist') NOT NULL
) ENGINE=InnoDB;

CREATE TABLE Medications (
    medicationId INT AUTO_INCREMENT PRIMARY KEY,
    medicationName VARCHAR(100) NOT NULL,
    dosage VARCHAR(50) NOT NULL,
    manufacturer VARCHAR(100) NOT NULL,
    unitPrice DECIMAL(10,2) NOT NULL,
    CONSTRAINT chk_medications_unitPrice CHECK (unitPrice >= 0)
) ENGINE=InnoDB;

CREATE TABLE Prescriptions (
    prescriptionId INT AUTO_INCREMENT PRIMARY KEY,
    userId INT NOT NULL,
    medicationId INT NOT NULL,
    prescribedDate DATE NOT NULL,
    dosageInstructions VARCHAR(255) NOT NULL,
    quantity INT NOT NULL,
    refillCount INT NOT NULL DEFAULT 0,

    CONSTRAINT fk_prescriptions_user
        FOREIGN KEY (userId) REFERENCES Users(userId)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    CONSTRAINT fk_prescriptions_medication
        FOREIGN KEY (medicationId) REFERENCES Medications(medicationId)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    CONSTRAINT chk_prescriptions_quantity CHECK (quantity > 0),
    CONSTRAINT chk_prescriptions_refillCount CHECK (refillCount >= 0)
) ENGINE=InnoDB;

CREATE TABLE Inventory (
    inventoryId INT AUTO_INCREMENT PRIMARY KEY,
    medicationId INT NOT NULL UNIQUE,
    quantityAvailable INT NOT NULL DEFAULT 0,
    lastUpdated TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_inventory_medication
        FOREIGN KEY (medicationId) REFERENCES Medications(medicationId)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    CONSTRAINT chk_inventory_quantity CHECK (quantityAvailable >= 0)
) ENGINE=InnoDB;

CREATE TABLE Sales (
    saleId INT AUTO_INCREMENT PRIMARY KEY,
    prescriptionId INT NOT NULL,
    saleDate DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    quantitySold INT NOT NULL,
    saleAmount DECIMAL(10,2) NOT NULL,

    CONSTRAINT fk_sales_prescription
        FOREIGN KEY (prescriptionId) REFERENCES Prescriptions(prescriptionId)
        ON UPDATE CASCADE ON DELETE RESTRICT,

    CONSTRAINT chk_sales_quantity CHECK (quantitySold > 0),
    CONSTRAINT chk_sales_amount CHECK (saleAmount >= 0)
) ENGINE=InnoDB;

-- Pricing rule for this project:
-- saleAmount = quantitySold * Medications.unitPrice.
-- The final saleAmount is stored in Sales to preserve the historical sale price.
