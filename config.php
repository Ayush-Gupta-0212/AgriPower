<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'agripower');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    farm_location VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
if (!$conn->query($sql)) {
    die("Error creating users table: " . $conn->error);
}

$sql = "CREATE TABLE IF NOT EXISTS remember_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token VARCHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";
if (!$conn->query($sql)) {
    die("Error creating remember_tokens table: " . $conn->error);
}

$sql = "CREATE TABLE IF NOT EXISTS farm_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    farm_id INT NOT NULL,
    farm_location VARCHAR(255) NOT NULL,
    crop VARCHAR(50) NOT NULL,
    motor_capacity FLOAT NOT NULL,
    land_area FLOAT NOT NULL,
    soil_type VARCHAR(50) NOT NULL,
    automation_mode VARCHAR(20) NOT NULL,
    irrigation_time_slot VARCHAR(20) NOT NULL,
    irrigation_duration INT NOT NULL,
    irrigation_days JSON NOT NULL,
    crop_sowing_date DATE NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_farm_user (farm_id, user_id)
)";
if (!$conn->query($sql)) {
    die("Error creating farm_settings table: " . $conn->error);
}

$queries = [
    "CREATE TABLE IF NOT EXISTS daily_usage (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        time_label VARCHAR(5) NOT NULL,
        power_kw FLOAT NOT NULL,
        recorded_date DATE NOT NULL,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )",

    "CREATE TABLE IF NOT EXISTS weekly_usage (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        day_label VARCHAR(3) NOT NULL,
        power_kwh FLOAT NOT NULL,
        week_start_date DATE NOT NULL,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )",

    "CREATE TABLE IF NOT EXISTS monthly_usage (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        month_label VARCHAR(3) NOT NULL,
        power_kwh FLOAT NOT NULL,
        year INT NOT NULL,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )",

    "CREATE TABLE IF NOT EXISTS usage_breakdown (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        category VARCHAR(50) NOT NULL,
        percentage FLOAT NOT NULL,
        recorded_date DATE NOT NULL,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )",

    "INSERT IGNORE INTO users (id, first_name, last_name, email, phone, farm_location, password, created_at) VALUES
        (1, 'Test', 'User', 'testuser@example.com', '+917060249340', 'Jalandhar, Punjab', 'hashedpassword', NOW())",

    "INSERT IGNORE INTO daily_usage (user_id, time_label, power_kw, recorded_date) VALUES
        (1, '00:00', 1.2, CURDATE()),
        (1, '03:00', 0.8, CURDATE()),
        (1, '06:00', 1.5, CURDATE()),
        (1, '09:00', 2.1, CURDATE()),
        (1, '12:00', 2.4, CURDATE()),
        (1, '15:00', 2.2, CURDATE()),
        (1, '18:00', 1.9, CURDATE()),
        (1, '21:00', 1.6, CURDATE())",

    "INSERT IGNORE INTO weekly_usage (user_id, day_label, power_kwh, week_start_date) VALUES
        (1, 'Mon', 42, '2025-04-14'),
        (1, 'Tue', 38, '2025-04-14'),
        (1, 'Wed', 45, '2025-04-14'),
        (1, 'Thu', 40, '2025-04-14'),
        (1, 'Fri', 43, '2025-04-14'),
        (1, 'Sat', 35, '2025-04-14'),
        (1, 'Sun', 37, '2025-04-14')",

    "INSERT IGNORE INTO monthly_usage (user_id, month_label, power_kwh, year) VALUES
        (1, 'Jan', 1200, 2025),
        (1, 'Feb', 1150, 2025),
        (1, 'Mar', 1300, 2025),
        (1, 'Apr', 1250, 2025),
        (1, 'May', 1400, 2025),
        (1, 'Jun', 1350, 2025),
        (1, 'Jul', 1450, 2025),
        (1, 'Aug', 1400, 2025),
        (1, 'Sep', 1350, 2025),
        (1, 'Oct', 1300, 2025),
        (1, 'Nov', 1250, 2025),
        (1, 'Dec', 1200, 2025)",

    "INSERT IGNORE INTO usage_breakdown (user_id, category, percentage, recorded_date) VALUES
        (1, 'Irrigation', 40, CURDATE()),
        (1, 'Processing', 25, CURDATE()),
        (1, 'Storage', 15, CURDATE()),
        (1, 'Lighting', 12, CURDATE()),
        (1, 'Other', 8, CURDATE())"
];
foreach ($queries as $query) {
    if (!$conn->query($query)) {
        die("Error executing query: " . $conn->error);
    }
}
?>