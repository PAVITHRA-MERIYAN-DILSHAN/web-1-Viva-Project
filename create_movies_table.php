<?php
include 'config.php';

// Create movies table
$sql = "CREATE TABLE IF NOT EXISTS movies (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    release_year INT(4) NOT NULL,
    duration INT(4) NOT NULL,
    genre VARCHAR(100) NOT NULL,
    language VARCHAR(50) NOT NULL,
    director VARCHAR(100) NOT NULL,
    cast TEXT NOT NULL,
    rating DECIMAL(3,1) NOT NULL,
    video_path VARCHAR(255) NOT NULL,
    thumbnail_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Movies table created successfully";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?> 