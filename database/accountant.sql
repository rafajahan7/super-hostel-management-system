USE super_hostel;
CREATE TABLE IF NOT EXISTS fee_payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    fee_month VARCHAR(7) NOT NULL,
    amount INT NOT NULL,
    pay_date DATE NOT NULL,
    method VARCHAR(20) NOT NULL
);
CREATE TABLE IF NOT EXISTS service_charges (
    user_id INT NOT NULL,
    charge_month VARCHAR(7) NOT NULL,
    meals VARCHAR(90) NOT NULL,
    laundry INT NOT NULL DEFAULT 0,
    cleaning INT NOT NULL DEFAULT 0,
    other INT NOT NULL DEFAULT 0,
    PRIMARY KEY (user_id, charge_month)
);
