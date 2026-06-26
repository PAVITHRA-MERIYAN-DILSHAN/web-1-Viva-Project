<?php
include 'config.php';

if(!isset($_GET['id'])) {
    header("Location: home.php");
    exit();
}

$id = $_GET['id'];
$sql = "SELECT * FROM movies WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$movie = $result->fetch_assoc();

if(!$movie) {
    header("Location: home.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $movie['title']; ?> - Watch Online</title>
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link rel="stylesheet" href="style.css" />
    <link rel="icon" href="resources/logo.svg" />
    <link href="https://vjs.zencdn.net/7.20.3/video-js.css" rel="stylesheet" />
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="home.php" class="logo">
                <img src="resources/logo.svg" alt="Logo">
            </a>
            <div class="nav-links">
                <a href="home.php">Home</a>
                <a href="categories.php">Categories</a>
                <a href="favorites.php">Favorites</a>
                <a href="login.php" class="btn-login">Login</a>
            </div>
        </div>
    </nav>

    <!-- Video Player Section -->
    <section class="video-player-section">
        <div class="container">
            <div class="video-container">
                <video
                    id="movie-player"
                    class="video-js vjs-default-skin vjs-big-play-centered"
                    controls
                    preload="auto"
                    width="100%"
                    height="600"
                    poster="<?php echo $movie['thumbnail_path']; ?>"
                    data-setup='{"fluid": true}'
                >
                    <source src="<?php echo $movie['video_path']; ?>" type="video/mp4">
                    <p class="vjs-no-js">
                        To view this video please enable JavaScript, and consider upgrading to a
                        web browser that supports HTML5 video
                    </p>
                </video>
            </div>
        </div>
    </section>

    <!-- Movie Info Section -->
    <section class="movie-info-section">
        <div class="container">
            <div class="movie-details">
                <h1><?php echo $movie['title']; ?></h1>
                <div class="movie-meta">
                    <span><i class="fas fa-star"></i> <?php echo $movie['rating']; ?>/10</span>
                    <span><i class="fas fa-clock"></i> <?php echo $movie['duration']; ?> min</span>
                    <span><i class="fas fa-calendar"></i> <?php echo $movie['release_year']; ?></span>
                    <span><i class="fas fa-language"></i> <?php echo $movie['language']; ?></span>
                </div>
                <div class="movie-genre">
                    <i class="fas fa-tag"></i> <?php echo $movie['genre']; ?>
                </div>
                <div class="movie-cast">
                    <h3>Cast</h3>
                    <p><?php echo $movie['cast']; ?></p>
                </div>
                <div class="movie-director">
                    <h3>Director</h3>
                    <p><?php echo $movie['director']; ?></p>
                </div>
                <div class="movie-description">
                    <h3>Description</h3>
                    <p><?php echo $movie['description']; ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>About Us</h3>
                    <p>Your ultimate destination for streaming movies online.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="home.php">Home</a></li>
                        <li><a href="categories.php">Categories</a></li>
                        <li><a href="favorites.php">Favorites</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Connect With Us</h3>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Movie Streaming Platform. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://vjs.zencdn.net/7.20.3/video.min.js"></script>
    <script src="script.js"></script>
</body>
</html> 