<?php
$conn = mysqli_connect("localhost", "root", "your_secure_password", "office");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
