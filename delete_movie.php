<?php
include 'config.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Get movie details to delete files
    $sql = "SELECT poster FROM movies WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($row = $result->fetch_assoc()) {
        // Delete poster file
        if(!empty($row['poster']) && file_exists($row['poster'])) {
            unlink($row['poster']);
        }
    }
    
    // Delete from database
    $sql = "DELETE FROM movies WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if($stmt->execute()) {
        header("Location: adminPanel.php?message=Movie deleted successfully");
    } else {
        header("Location: adminPanel.php?error=Error deleting movie");
    }
} else {
    header("Location: adminPanel.php?error=Invalid request");
}

$conn->close();
?> 