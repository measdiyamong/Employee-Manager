-- ============================================
-- DATABASE SETUP
-- ============================================
CREATE DATABASE IF NOT EXISTS crud_db;
USE crud_db;

-- ============================================
-- TABLE: employees
-- ============================================
CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    department VARCHAR(50),
    salary DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Sample Data
INSERT INTO employees (name, email, phone, department, salary) VALUES
('John Smith',    'john.smith@company.com',   '012-345-6789', 'Engineering', 5500.00),
('Sarah Johnson', 'sarah.j@company.com',      '012-987-6543', 'Marketing',   4800.00),
('David Lee',     'david.lee@company.com',    '011-222-3344', 'Finance',     6200.00),
('Emily Clark',   'emily.c@company.com',      '016-555-7788', 'HR',          4200.00),
('Michael Tan',   'michael.t@company.com',    '017-888-9900', 'Engineering', 5900.00);

-- ============================================
-- STORED PROCEDURE: Get All Employees
-- ============================================
DELIMITER $$
DROP PROCEDURE IF EXISTS sp_GetAllEmployees$$
CREATE PROCEDURE sp_GetAllEmployees()
BEGIN
    SELECT id, name, email, phone, department, salary, created_at
    FROM employees
    ORDER BY id DESC;
END$$
DELIMITER ;

-- ============================================
-- STORED PROCEDURE: Get Single Employee by ID
-- ============================================
DELIMITER $$
DROP PROCEDURE IF EXISTS sp_GetEmployeeById$$
CREATE PROCEDURE sp_GetEmployeeById(IN p_id INT)
BEGIN
    SELECT id, name, email, phone, department, salary
    FROM employees
    WHERE id = p_id;
END$$
DELIMITER ;

-- ============================================
-- STORED PROCEDURE: Create Employee
-- ============================================
DELIMITER $$
DROP PROCEDURE IF EXISTS sp_CreateEmployee$$
CREATE PROCEDURE sp_CreateEmployee(
    IN p_name       VARCHAR(100),
    IN p_email      VARCHAR(100),
    IN p_phone      VARCHAR(20),
    IN p_department VARCHAR(50),
    IN p_salary     DECIMAL(10,2)
)
BEGIN
    INSERT INTO employees (name, email, phone, department, salary)
    VALUES (p_name, p_email, p_phone, p_department, p_salary);
    SELECT LAST_INSERT_ID() AS new_id;
END$$
DELIMITER ;

-- ============================================
-- STORED PROCEDURE: Update Employee
-- ============================================
DELIMITER $$
DROP PROCEDURE IF EXISTS sp_UpdateEmployee$$
CREATE PROCEDURE sp_UpdateEmployee(
    IN p_id         INT,
    IN p_name       VARCHAR(100),
    IN p_email      VARCHAR(100),
    IN p_phone      VARCHAR(20),
    IN p_department VARCHAR(50),
    IN p_salary     DECIMAL(10,2)
)
BEGIN
    UPDATE employees
    SET name       = p_name,
        email      = p_email,
        phone      = p_phone,
        department = p_department,
        salary     = p_salary
    WHERE id = p_id;
    SELECT ROW_COUNT() AS affected_rows;
END$$
DELIMITER ;

-- ============================================
-- STORED PROCEDURE: Delete Employee
-- ============================================
DELIMITER $$
DROP PROCEDURE IF EXISTS sp_DeleteEmployee$$
CREATE PROCEDURE sp_DeleteEmployee(IN p_id INT)
BEGIN
    DELETE FROM employees WHERE id = p_id;
    SELECT ROW_COUNT() AS affected_rows;
END$$
DELIMITER ;
