-- Table for tracking mail status history
CREATE TABLE IF NOT EXISTS mail_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mail_id INT NOT NULL,
    status VARCHAR(50) NOT NULL,
    handled_by INT NOT NULL,
    comments TEXT,
    time_taken INT, -- Time taken in minutes for this step
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (mail_id) REFERENCES mails(id),
    FOREIGN KEY (handled_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add processing_time column to mails table
ALTER TABLE mails 
ADD COLUMN start_time TIMESTAMP NULL,
ADD COLUMN end_time TIMESTAMP NULL,
ADD COLUMN current_handler INT NULL,
ADD COLUMN priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
ADD FOREIGN KEY (current_handler) REFERENCES users(id);
