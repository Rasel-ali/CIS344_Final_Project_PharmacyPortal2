-- CIS 344: PharmacyPortal 2.0
-- Run after schema.sql and seed.sql.
USE pharmacy_portal_db;

CREATE OR REPLACE VIEW MedicationInventoryView AS
SELECT m.medicationId, m.medicationName, m.dosage, m.manufacturer,
       m.unitPrice, i.inventoryId, i.quantityAvailable, i.lastUpdated
FROM Medications m JOIN Inventory i ON m.medicationId = i.medicationId;

CREATE OR REPLACE VIEW PatientPrescriptionSummaryView AS
SELECT u.userId, u.userName, u.contactInfo, p.prescriptionId,
       m.medicationId, m.medicationName, m.dosage, m.manufacturer,
       p.prescribedDate, p.dosageInstructions, p.quantity, p.refillCount
FROM Users u JOIN Prescriptions p ON u.userId = p.userId
JOIN Medications m ON p.medicationId = m.medicationId
WHERE u.userType = 'patient';

DROP PROCEDURE IF EXISTS ProcessSale;
DROP PROCEDURE IF EXISTS AddOrUpdateUser;
DROP TRIGGER IF EXISTS PreventNegativeInventoryUpdate;
DROP TRIGGER IF EXISTS PreventNegativeInventoryInsert;

DELIMITER $$

CREATE PROCEDURE ProcessSale(IN p_prescriptionId INT, IN p_quantitySold INT)
BEGIN
    DECLARE v_medicationId INT DEFAULT NULL;
    DECLARE v_available INT DEFAULT NULL;
    DECLARE v_price DECIMAL(10,2);
    DECLARE v_amount DECIMAL(10,2);
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;
    IF p_quantitySold IS NULL OR p_quantitySold <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Sale quantity must be positive';
    END IF;

    SELECT p.medicationId, m.unitPrice INTO v_medicationId, v_price
    FROM Prescriptions p JOIN Medications m ON p.medicationId = m.medicationId
    WHERE p.prescriptionId = p_prescriptionId FOR UPDATE;

    IF v_medicationId IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Prescription not found';
    END IF;

    SELECT quantityAvailable INTO v_available FROM Inventory
    WHERE medicationId = v_medicationId FOR UPDATE;

    IF v_available IS NULL OR v_available < p_quantitySold THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Insufficient inventory';
    END IF;

    SET v_amount = p_quantitySold * v_price;
    INSERT INTO Sales (prescriptionId, quantitySold, saleAmount)
    VALUES (p_prescriptionId, p_quantitySold, v_amount);
    UPDATE Inventory SET quantityAvailable = quantityAvailable - p_quantitySold
    WHERE medicationId = v_medicationId;
    COMMIT;
END$$

-- NULL user ID means create a new user; existing ID means update.
-- The UNIQUE constraint also protects against concurrent duplicate usernames.
CREATE PROCEDURE AddOrUpdateUser(
    IN p_userId INT, IN p_userName VARCHAR(50),
    IN p_contactInfo VARCHAR(100), IN p_userType VARCHAR(20)
)
BEGIN
    IF p_userType IS NULL OR p_userType NOT IN ('patient', 'pharmacist') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invalid user type';
    END IF;
    IF p_userName IS NULL OR CHAR_LENGTH(TRIM(p_userName)) = 0
       OR p_contactInfo IS NULL OR CHAR_LENGTH(TRIM(p_contactInfo)) = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Username and contact information are required';
    END IF;
    IF EXISTS (SELECT 1 FROM Users WHERE userName = TRIM(p_userName)
               AND (p_userId IS NULL OR userId <> p_userId)) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Username already exists';
    END IF;
    IF p_userId IS NULL THEN
        INSERT INTO Users (userName, contactInfo, userType)
        VALUES (TRIM(p_userName), TRIM(p_contactInfo), p_userType);
    ELSE
        IF NOT EXISTS (SELECT 1 FROM Users WHERE userId = p_userId) THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'User not found';
        END IF;
        UPDATE Users SET userName = TRIM(p_userName),
            contactInfo = TRIM(p_contactInfo), userType = p_userType
        WHERE userId = p_userId;
    END IF;
END$$

CREATE TRIGGER PreventNegativeInventoryUpdate
BEFORE UPDATE ON Inventory FOR EACH ROW
BEGIN
    IF NEW.quantityAvailable < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Inventory cannot be negative';
    END IF;
END$$

CREATE TRIGGER PreventNegativeInventoryInsert
BEFORE INSERT ON Inventory FOR EACH ROW
BEGIN
    IF NEW.quantityAvailable < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Inventory cannot be negative';
    END IF;
END$$

DELIMITER ;
