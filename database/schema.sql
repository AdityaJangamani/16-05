CREATE DATABASE IF NOT EXISTS hr_ai_system;
USE hr_ai_system;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'hr', 'employee') DEFAULT 'admin'
);

CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id VARCHAR(10) NOT NULL UNIQUE,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    plain_password VARCHAR(255),
    department VARCHAR(50) NOT NULL,
    job_role VARCHAR(50) NOT NULL,
    date_joined DATE NOT NULL,
    status VARCHAR(255) NOT NULL,
    age INT,
    years_at_company DECIMAL(5, 2),
    job_satisfaction INT,
    has_left VARCHAR(10) NOT NULL,
    left_date DATE
);

CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    month VARCHAR(20) NOT NULL,
    year INT NOT NULL,
    total_days INT NOT NULL,
    days_present INT NOT NULL,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS salary (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    base_salary DECIMAL(10, 2) NOT NULL,
    bonus DECIMAL(10, 2) DEFAULT 0,
    deductions DECIMAL(10, 2) DEFAULT 0,
    net_salary DECIMAL(10, 2) NOT NULL,
    month VARCHAR(20) NOT NULL,
    year INT NOT NULL,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS performance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    productivity_score DECIMAL(5, 2) NOT NULL,
    manager_rating DECIMAL(3, 2) NOT NULL,
    projects_completed INT NOT NULL,
    evaluation_date DATE NOT NULL,
    hours_worked_per_week INT DEFAULT 40,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS predictions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    attrition_risk DECIMAL(5, 2),
    intelligent_prediction ENUM('High Potential', 'Steady', 'Underperformer'),
    predicted_salary DECIMAL(10, 2),
    promotion_probability DECIMAL(5, 2),
    prediction_date DATE NOT NULL,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS training_data_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    total_records INT,
    records_used INT,
    training_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_version VARCHAR(50),
    notes TEXT
);

INSERT INTO users (username, password, role) VALUES ('admin', 'admin123', 'admin') ON DUPLICATE KEY UPDATE id=id;

CREATE INDEX idx_employee_status ON employees(status);
CREATE INDEX idx_employee_department ON employees(department);
CREATE INDEX idx_performance_employee ON performance(employee_id);
CREATE INDEX idx_salary_employee ON salary(employee_id);
CREATE INDEX idx_attendance_employee ON attendance(employee_id);
CREATE INDEX idx_predictions_employee ON predictions(employee_id);
