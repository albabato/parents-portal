<?php
require "db.php";

$check = mysqli_query($conn, "SELECT * FROM users WHERE username='admin'");
if (mysqli_num_rows($check) == 0) {

    $hashed = password_hash("admin123", PASSWORD_BCRYPT);

    mysqli_query($conn,
        "INSERT INTO users (username, password, role)
         VALUES ('admin', '$hashed', 'admin')"
    );

    echo "Admin account created successfully!";
} else {
    echo "Admin already exists.";
}
?>
