-- CIS 344 Final Project: PharmacyPortal 2.0
-- Fictional sample data for classroom demonstration only.
-- Run this after schema.sql.

USE pharmacy_portal_db;

-- Users
INSERT INTO Users (userName, contactInfo, userType) VALUES
('maya.patel', 'maya.patel@example.test', 'patient'),
('james.wilson', 'james.wilson@example.test', 'patient'),
('alex.morgan', 'alex.morgan@example.test', 'pharmacist');

-- Medications
INSERT INTO Medications
    (medicationName, dosage, manufacturer, unitPrice)
VALUES
('Amoxicillin', '500 mg', 'Northstar Pharma', 0.75),
('Loratadine', '10 mg', 'ClearSpring Labs', 0.40),
('Ibuprofen', '200 mg', 'Harbor Health', 0.25),
('Metformin', '500 mg', 'Pinecrest Pharmaceuticals', 0.60);

-- Prescriptions
INSERT INTO Prescriptions
    (userId, medicationId, prescribedDate, dosageInstructions, quantity, refillCount)
VALUES
(1, 1, '2026-11-20', 'Take one capsule every 8 hours as directed', 21, 0),
(1, 2, '2026-11-22', 'Take one tablet once daily', 30, 2),
(2, 4, '2026-11-25', 'Take one tablet twice daily with meals', 60, 1);

-- Inventory: one inventory record per medication
INSERT INTO Inventory (medicationId, quantityAvailable) VALUES
(1, 100),
(2, 8),
(3, 0),
(4, 45);

-- Sales intentionally starts empty.
-- Later, the ProcessSale stored procedure will insert sales
-- and reduce inventory within a transaction.
