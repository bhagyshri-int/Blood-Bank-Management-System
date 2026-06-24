CREATE DATABASE IF NOT EXISTS bloodbank;
USE bloodbank;

-- Admin table for authentication
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Donor table
CREATE TABLE IF NOT EXISTS donor (
    donor_id INT AUTO_INCREMENT PRIMARY KEY,
    donor_name VARCHAR(100) NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    blood_group ENUM('A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-') NOT NULL,
    contact VARCHAR(15) NOT NULL,
    units_donated INT NOT NULL,
    donation_date DATE NOT NULL,
    address TEXT NOT NULL,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Patient table
CREATE TABLE IF NOT EXISTS patient (
    patient_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(100) NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    blood_group ENUM('A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-') NOT NULL,
    units_required INT NOT NULL,
    contact VARCHAR(15) NOT NULL,
    address TEXT NOT NULL,
    status ENUM('Pending', 'Completed') DEFAULT 'Pending',
    requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Employee table
CREATE TABLE IF NOT EXISTS employee (
    emp_id INT AUTO_INCREMENT PRIMARY KEY,
    emp_name VARCHAR(100) NOT NULL,
    contact VARCHAR(15) NOT NULL,
    role ENUM('Admin', 'Staff') NOT NULL,
    email VARCHAR(100) NOT NULL,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Blood stock table
CREATE TABLE IF NOT EXISTS blood_stock (
    bag_id INT AUTO_INCREMENT PRIMARY KEY,
    blood_bag_no VARCHAR(50) UNIQUE NOT NULL,
    blood_type ENUM('A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-') NOT NULL,
    status ENUM('Available', 'Issued') DEFAULT 'Available',
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Donated blood tracking
CREATE TABLE IF NOT EXISTS donated_blood (
    donation_id INT AUTO_INCREMENT PRIMARY KEY,
    donor_id INT,
    blood_group ENUM('A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-') NOT NULL,
    donation_date DATE NOT NULL,
    units INT NOT NULL,
    status ENUM('Pending', 'Completed') DEFAULT 'Pending',
    FOREIGN KEY (donor_id) REFERENCES donor(donor_id) ON DELETE CASCADE
);

-- Insert default admin
INSERT INTO admin (email, password) VALUES ('admin@example.com', 'password_here');


-- View--
CREATE VIEW donor_blood_view AS
SELECT 
    d.donor_name,
    d.blood_group,
    b.blood_bag_no,
    b.blood_type,
    b.status
FROM donor d
JOIN blood_stock b 
ON d.blood_group = b.blood_type;

--Function--
DELIMITER //

CREATE FUNCTION total_donations(d_id INT)
RETURNS INT
DETERMINISTIC
BEGIN
    DECLARE total INT;

    SELECT SUM(units_donated)
    INTO total
    FROM donor
    WHERE donor_id = d_id;

    RETURN IFNULL(total, 0);
END //

DELIMITER ;


--trigger--
DELIMITER //

CREATE TRIGGER update_blood_status
AFTER UPDATE ON patient
FOR EACH ROW
BEGIN
    IF NEW.status = 'Completed' THEN
        UPDATE blood_stock
        SET status = 'Issued'
        WHERE blood_type = NEW.blood_group
        AND status = 'Available'
        LIMIT 1;
    END IF;
END //

DELIMITER ;

-- Stored Procedure--
DELIMITER //

CREATE PROCEDURE get_donors_by_blood(IN bgroup VARCHAR(5))
BEGIN
    SELECT donor_id, donor_name, blood_group, contact
    FROM donor
    WHERE blood_group = bgroup;
END //

DELIMITER ;



-- NESTED QUERY --
SELECT patient_name, blood_group
FROM patient
WHERE blood_group IN (
    SELECT blood_group FROM donated_blood WHERE units > 1
);

-- AGGREGATE FUNCTIONS --
SELECT blood_group, SUM(units) AS total_units
FROM donated_blood
GROUP BY blood_group;

SELECT COUNT(*) FROM blood_stock;
SELECT AVG(units_donated) FROM donor;
SELECT MAX(units_donated) FROM donor;
SELECT MIN(units_donated) FROM donor;

-- SET OPERATIONS --
-- UNION
SELECT donor_name FROM donor
UNION
SELECT patient_name FROM patient;

-- INTERSECT (using JOIN)
SELECT d.donor_name
FROM donor d
JOIN patient p ON d.blood_group = p.blood_group;

-- MINUS (using NOT IN)
SELECT donor_name
FROM donor
WHERE blood_group NOT IN (
    SELECT blood_group FROM patient
);

-- JOIN QUERY
SELECT d.donor_name, db.blood_group, db.units
FROM donor d
JOIN donated_blood db ON d.donor_id = db.donor_id;

-- cursor + handler--
DELIMITER //

CREATE PROCEDURE donor_total_units()
BEGIN
    DECLARE done INT DEFAULT 0;
    DECLARE u INT;
    DECLARE total INT DEFAULT 0;

    DECLARE cur CURSOR FOR 
        SELECT units FROM donated_blood;

    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;

    OPEN cur;

    read_loop: LOOP
        FETCH cur INTO u;

        IF done = 1 THEN
            LEAVE read_loop;
        END IF;

        SET total = total + u;
    END LOOP;

    CLOSE cur;

    SELECT total AS total_units;
END //

DELIMITER ;
