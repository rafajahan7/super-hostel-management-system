
<?php

require "config/db.php";


$conn->query("ALTER TABLE complaints
              ADD COLUMN IF NOT EXISTS assigned_staff VARCHAR(100) NULL,
              ADD COLUMN IF NOT EXISTS progress_note TEXT NULL
              ");
 $conn->query("ALTER TABLE staff_tasks ADD COLUMN IF NOT EXISTS location VARCHAR(100) NULL,
                                      ADD COLUMN IF NOT EXISTS assigned_date DATE DEFAULT CURRENT_DATE");
                                      $conn->query("UPDATE staff_tasks SET location = 'Block A, Room 204' WHERE id IN (1, 3)");



$conn->query("UPDATE complaints
              SET assigned_staff = 'Abdul Karim'
              WHERE id IN (1, 2)");

$res = $conn->query("SELECT id, password FROM users");

while ($u = $res->fetch_assoc()) {

    if (!empty(password_get_info($u['password'])['algo'])) {
        continue;
    }

    $hash = password_hash($u['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");

    $stmt->bind_param("si", $hash, $u['id']);

    $stmt->execute();
}

$res = $conn->query("SELECT id FROM users WHERE role = 'Admin'");

if ($res->num_rows == 0) {

    $hash = password_hash("admin123", PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role)
                            VALUES ('Admin', 'admin@ex.com', ?, 'Admin')");

    $stmt->bind_param("s", $hash);

    $stmt->execute();
}

echo "Setup complete. Now delete setup.php";

?>
