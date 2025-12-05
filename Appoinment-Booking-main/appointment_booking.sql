-- Create teacher_assignments table
CREATE TABLE IF NOT EXISTS teacher_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    area VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES admin_info(id) ON DELETE CASCADE
);
=======
USE appointment_booking;

-- Create teacher_assignments table
CREATE TABLE IF NOT EXISTS teacher_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    area VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES admin_info(id) ON DELETE CASCADE
);

-- Create teacher_availability table
CREATE TABLE IF NOT EXISTS teacher_availability (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    teacher_id VARCHAR(50) NOT NULL,
    teacher_name VARCHAR(255) NOT NULL,
    status ENUM('available', 'busy', 'break') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_teacher_date (teacher_id, date),
    FOREIGN KEY (teacher_id) REFERENCES admin_info(faculty_id) ON DELETE CASCADE
);
