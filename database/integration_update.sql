USE super_hostel;


ALTER TABLE complaints
ADD COLUMN user_id INT(11) DEFAULT NULL,
ADD COLUMN assigned_staff VARCHAR(100) DEFAULT NULL,
ADD COLUMN progress_note TEXT DEFAULT NULL;


CREATE TABLE IF NOT EXISTS service_bookings (
    id INT(11) NOT NULL AUTO_INCREMENT,
    user_id INT(11) NOT NULL,
    user_name VARCHAR(100) NOT NULL,
    room_number VARCHAR(50) NOT NULL,
    service_type VARCHAR(50) NOT NULL,
    service_date DATE NOT NULL,
    service_time TIME NOT NULL,
    additional_info TEXT DEFAULT NULL,
    PRIMARY KEY (id),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;