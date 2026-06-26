<?php
include 'config.php';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $release_date = $_POST['release_date'];
    $duration = $_POST['duration'];
    $genre = $_POST['genre'];
    $rating = $_POST['rating'];
    $download_link = $_POST['download_link'] ?? '';
    $trailer_link = $_POST['trailer_link'] ?? '';

    // Handle poster upload
    $poster = '';
    if(isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
        $target_dir = "uploads/posters/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $poster_name = time() . '_' . basename($_FILES["poster"]["name"]);
        $target_file = $target_dir . $poster_name;
        if (move_uploaded_file($_FILES["poster"]["tmp_name"], $target_file)) {
            $poster = $target_file;
        }
    }

    // Insert into database
    $sql = "INSERT INTO movies (title, description, release_date, duration, genre, rating, poster, download_link, trailer_link) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssisdsss", $title, $description, $release_date, $duration, $genre, $rating, $poster, $download_link, $trailer_link);

    if ($stmt->execute()) {
        echo "<script>alert('Movie added successfully!');</script>";
    } else {
        echo "<script>alert('Error adding movie: " . $stmt->error . "');</script>";
    }
}

// Fetch existing movies
$sql = "SELECT * FROM movies ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Management | Admin Panel</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #252945;
            --secondary-color: #181c32;
            --accent-color: #4361ee;
            --success-color: #2ed573;
            --warning-color: #ffd54f;
            --danger-color: #ff4757;
            --text-color: #252945;
            --light-bg: #f8f9ff;
            --border-color: #e0e1e7;
            --sidebar-bg: #181c32;
            --sidebar-hover: #252945;
            --card-bg: #fff;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--light-bg);
            color: var(--text-color);
            line-height: 1.6;
        }

        .sidebar {
            background-color: var(--sidebar-bg);
            min-height: 100vh;
            padding: 25px;
            color: white;
            transition: all 0.3s ease;
        }

        .sidebar .avatar {
            text-align: center;
            padding: 30px 0;
            margin-bottom: 30px;
        }

        .sidebar .avatar img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 15px;
            border: 3px solid var(--accent-color);
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 15px 25px;
            margin: 8px 0;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            font-weight: 500;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: var(--sidebar-hover);
            color: white;
            transform: translateX(5px);
        }

        .sidebar .nav-link i {
            margin-right: 15px;
            font-size: 1.2em;
            width: 24px;
            text-align: center;
        }

        .main-content {
            padding: 30px;
            background-color: var(--light-bg);
        }

        .top-bar {
            background-color: var(--card-bg);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
            border-left: 4px solid var(--accent-color);
        }

        .card {
            background-color: var(--card-bg);
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-header {
            background-color: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
            padding: 20px;
            border-radius: 12px 12px 0 0;
        }

        .table {
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table th {
            background-color: var(--light-bg);
            border-bottom: 2px solid var(--border-color);
            font-weight: 600;
            color: var(--text-color);
            padding: 15px;
        }

        .table td {
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
        }

        .btn-primary {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #3751d4;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2);
        }

        .form-control {
            border-radius: 8px;
            padding: 12px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.15);
            outline: none;
        }

        .movie-thumbnail {
            width: 75px;
            height: 110px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .action-buttons .btn {
            padding: 8px 15px;
            margin: 0 4px;
            border-radius: 6px;
            font-size: 0.9em;
        }

        .action-buttons .btn-success {
            background-color: var(--success-color);
            border-color: var(--success-color);
        }

        .action-buttons .btn-warning {
            background-color: var(--warning-color);
            border-color: var(--warning-color);
        }

        .action-buttons .btn-danger {
            background-color: var(--danger-color);
            border-color: var(--danger-color);
        }
    </style>
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="avatar">
                    <img src="resources/WhatsApp Image 2024-07-14 at 15.13.43_15cab1e4.jpg" alt="Admin Avatar">
                    <h5>Welcome, Pavithra</h5>
                </div>
                <nav class="nav flex-column mt-4">
                    <a class="nav-link active" href="adminPanel.php" onclick="window.location.reload()"><i class="fas fa-film"></i> Movies</a>
                    <a class="nav-link" href="categories.php"><i class="fas fa-tags"></i> Categories</a>
                    <a class="nav-link" href="users.php"><i class="fas fa-users"></i> Users</a>
                    <a class="nav-link" href="settings.php"><i class="fas fa-cog"></i> Settings</a>
                    <a class="nav-link" href="adminchat.php"><i class="fas fa-comments"></i> Admin Chat User</a>
                    <a class="nav-link" href="index.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <!-- Top Bar -->
                <div class="top-bar d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Movie Management</h4>
                    <div class="d-flex align-items-center">
                        <div class="input-group me-3" style="width: 300px;">
                            <input type="text" class="form-control" placeholder="Search movies...">
                            <button class="btn btn-outline-secondary" type="button">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Movie List -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-film"></i> Movie List</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Thumbnail</th>
                                        <th>Title</th>
                                        <th>Genre</th>
                                        <th>Year</th>
                                        <th>Rating</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                            $poster = $row['poster'] ?? '';
                                            if (!empty($poster)): ?>
                                                <td><img src="<?= htmlspecialchars($poster) ?>" alt="" width="100"></td>
                                            <?php else: ?>
                                                <td></td>
                                            <?php endif;
                                            echo '<tr>
                                                <td>'.$row['id'].'</td>
                                                <td>'.$row['title'].'</td>
                                                <td>'.$row['genre'].'</td>
                                                <td>'.($row['release_date'] ?? '').'</td>
                                                <td>'.($row['rating'] ?? '').'</td>
                                                <td class="action-buttons">
                                                    <a href="edit_movie.php?id='.$row['id'].'" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="delete_movie.php?id='.$row['id'].'" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure?\')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>';
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Add New Movie Form -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-plus"></i> Add New Movie</h5>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label"><i class="fas fa-film"></i> Movie Title</label>
                                        <input type="text" class="form-control" name="title" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label"><i class="fas fa-calendar"></i> Release Date</label>
                                        <input type="date" class="form-control" name="release_date" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label"><i class="fas fa-clock"></i> Duration (minutes)</label>
                                        <input type="number" class="form-control" name="duration" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label"><i class="fas fa-tag"></i> Genre</label>
                                        <input type="text" class="form-control" name="genre" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label"><i class="fas fa-star"></i> Rating</label>
                                        <input type="number" class="form-control" name="rating" step="0.1" min="0" max="10" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label"><i class="fas fa-link"></i> Download Link</label>
                                        <input type="text" class="form-control" name="download_link">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label"><i class="fas fa-link"></i> Trailer Link</label>
                                        <input type="text" class="form-control" name="trailer_link">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label"><i class="fas fa-image"></i> Poster</label>
                                        <input type="file" class="form-control" name="poster" required accept="image/*">
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-align-left"></i> Description</label>
                                <textarea class="form-control" name="description" rows="4" required></textarea>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Save Movie
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>