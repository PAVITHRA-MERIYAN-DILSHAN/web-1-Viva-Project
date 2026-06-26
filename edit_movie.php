<?php
include 'config.php';

$movie = null;
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM movies WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $movie = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $release_date = $_POST['release_date'];
    $duration = $_POST['duration'];
    $genre = $_POST['genre'];
    $rating = $_POST['rating'];
    $download_link = $_POST['download_link'] ?? '';
    $trailer_link = $_POST['trailer_link'] ?? '';
    $poster = $_POST['current_poster'] ?? '';

    // Handle new poster upload
    if(isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
        $target_dir = "uploads/posters/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $poster_name = time() . '_' . basename($_FILES["poster"]["name"]);
        $target_file = $target_dir . $poster_name;
        if (move_uploaded_file($_FILES["poster"]["tmp_name"], $target_file)) {
            // Delete old poster
            if(file_exists($poster)) {
                unlink($poster);
            }
            $poster = $target_file;
        }
    }

    // Update database
    $sql = "UPDATE movies SET 
            title = ?, 
            description = ?, 
            release_date = ?, 
            duration = ?, 
            genre = ?, 
            rating = ?, 
            poster = ?, 
            download_link = ?, 
            trailer_link = ? 
            WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssisdsssi", 
        $title, 
        $description, 
        $release_date, 
        $duration, 
        $genre, 
        $rating, 
        $poster, 
        $download_link, 
        $trailer_link, 
        $id
    );
    if ($stmt->execute()) {
        header("Location: adminPanel.php?message=Movie updated successfully");
    } else {
        header("Location: adminPanel.php?error=Error updating movie");
    }
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Movie | Admin Panel</title>
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link rel="stylesheet" href="admin.css" />
    <link rel="icon" href="resources/logo.svg" />
</head>

<body>
    <div class="container">
        <!-- Side Area -->
        <div class="sideArea">
            <div class="avatar">
                <img src="resources/WhatsApp Image 2024-07-14 at 15.13.43_15cab1e4.jpg" alt="Admin Avatar">
                <div class="avatarName">Welcome,<br>Pavithra</div>
            </div>
            <ul class="sideMenu">
                <li><a href="adminPanel.php" class="active"><i class="fas fa-film"></i> MOVIES</a></li>
                <li><a href="categories.php"><i class="fas fa-tags"></i> CATEGORIES</a></li>
                <li><a href="users.php"><i class="fas fa-users"></i> USERS</a></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> SETTINGS</a></li>
            </ul>
        </div>

        <!-- Main Area -->
        <div class="mainArea">
            <!-- Top Navigation -->
            <nav class="navTop">
                <div class="menuIcon">
                    <i class="fas fa-bars"></i>
                </div>
                <div class="account">
                    <div class="name">
                        Pavithra Meriyan Dilshan
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <ul class="accountLinks">
                        <li><a href="index.php"><i class="fas fa-sign-out-alt"></i> Log out</a></li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <div class="mainContent">
                <!-- Edit Movie Form -->
                <form action="" method="POST" enctype="multipart/form-data" class="form">
                    <div class="formHeader">
                        <h2><i class="fas fa-edit"></i> Edit Movie</h2>
                        <div>
                            <a href="adminPanel.php" class="btnCancel">
                                <i class="fas fa-times"></i> CANCEL
                            </a>
                            <button type="submit" class="btnSave">
                                <i class="fas fa-save"></i> SAVE CHANGES
                            </button>
                        </div>
                    </div>
                    <div class="formBody">
                        <input type="hidden" name="id" value="<?php echo $movie['id'] ?? ''; ?>">
                        <input type="hidden" name="current_poster" value="<?php echo $movie['poster'] ?? ''; ?>">
                        <div class="row">
                            <div class="column s-6">
                                <label class="inputGroup">
                                    <span><i class="fas fa-film"></i> Movie Title</span>
                                    <input type="text" name="title" required value="<?php echo htmlspecialchars($movie['title'] ?? ''); ?>">
                                </label>
                                <label class="inputGroup">
                                    <span><i class="fas fa-calendar"></i> Release Date</span>
                                    <input type="date" name="release_date" required value="<?php echo htmlspecialchars($movie['release_date'] ?? ''); ?>">
                                </label>
                                <label class="inputGroup">
                                    <span><i class="fas fa-clock"></i> Duration (minutes)</span>
                                    <input type="number" name="duration" required value="<?php echo htmlspecialchars($movie['duration'] ?? ''); ?>">
                                </label>
                                <label class="inputGroup">
                                    <span><i class="fas fa-tag"></i> Genre</span>
                                    <input type="text" name="genre" required value="<?php echo htmlspecialchars($movie['genre'] ?? ''); ?>">
                                </label>
                            </div>
                            <div class="column s-6">
                                <label class="inputGroup">
                                    <span><i class="fas fa-star"></i> Rating</span>
                                    <input type="number" name="rating" step="0.1" min="0" max="10" required value="<?php echo htmlspecialchars($movie['rating'] ?? ''); ?>">
                                </label>
                                <label class="inputGroup">
                                    <span><i class="fas fa-link"></i> Download Link</span>
                                    <input type="text" name="download_link" value="<?php echo htmlspecialchars($movie['download_link'] ?? ''); ?>">
                                </label>
                                <label class="inputGroup">
                                    <span><i class="fas fa-link"></i> Trailer Link</span>
                                    <input type="text" name="trailer_link" value="<?php echo htmlspecialchars($movie['trailer_link'] ?? ''); ?>">
                                </label>
                                <label class="inputGroup">
                                    <span><i class="fas fa-image"></i> Poster</span>
                                    <input type="file" name="poster" accept="image/*">
                                    <div class="image-preview">
                                        <?php if (!empty($movie['poster'])): ?>
                                            <img src="<?php echo htmlspecialchars($movie['poster']); ?>" alt="" width="100">
                                        <?php endif; ?>
                                    </div>
                                </label>
                            </div>
                        </div>
                        <div class="column">
                            <label class="inputGroup">
                                <span><i class="fas fa-align-left"></i> Description</span>
                                <textarea name="description" required><?php echo htmlspecialchars($movie['description'] ?? ''); ?></textarea>
                            </label>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html> 