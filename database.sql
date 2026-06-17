USE health_db;

CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    age INT,
    national_id VARCHAR(14), -- الرقم القومي
    section ENUM('Orthopedics', 'Pediatrics', 'Dental', 'Surgery', 'ENT') NOT NULL, -- الأقسام
    notes TEXT,
    visit_date DATE, -- تاريخ الكشف
    visit_day VARCHAR(20), -- اليوم
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);