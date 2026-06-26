<?php
include 'config.php';
include 'header.php';

// Get search query
$search = isset($_GET['query']) ? mysqli_real_escape_string($conn, $_GET['query']) : '';

// Search query
$query = "SELECT m.*, 
          GROUP_CONCAT(DISTINCT c.name) as cast_names,
          GROUP_CONCAT(DISTINCT d.name) as director_names
          FROM movies m
          LEFT JOIN movie_cast mc ON m.id = mc.movie_id
          LEFT JOIN cast c ON mc.cast_id = c.id
          LEFT JOIN movie_director md ON m.id = md.movie_id
          LEFT JOIN director d ON md.director_id = d.id
          WHERE m.title LIKE '%$search%' 
          OR m.description LIKE '%$search%'
          OR m.genre LIKE '%$search%'
          OR c.name LIKE '%$search%'
          OR d.name LIKE '%$search%'
          GROUP BY m.id
          ORDER BY m.release_date DESC";

$result = mysqli_query($conn, $query);
?>

<main>
    <section class="search-results">
        <div class="container">
            <h1>Search Results for "<?php echo htmlspecialchars($search); ?>"</h1>
            
            <?php if (mysqli_num_rows($result) > 0): ?>
                <div class="movie-grid">
                    <div class="grid">
                        <?php while($movie = mysqli_fetch_assoc($result)): ?>
                            <div class="movie-card">
                                <div class="movie-poster">
                                    <img src="<?php echo htmlspecialchars($movie['poster']); ?>" 
                                         alt="<?php echo htmlspecialchars($movie['title']); ?>"
                                         loading="lazy">
                                    <div class="movie-overlay">
                                        <div class="movie-info">
                                            <h3><?php echo htmlspecialchars($movie['title']); ?></h3>
                                            <p class="movie-year"><?php echo date('Y', strtotime($movie['release_date'])); ?></p>
                                            <div class="movie-meta">
                                                <span class="movie-rating"><?php echo htmlspecialchars($movie['rating']); ?>/10</span>
                                                <span class="movie-duration"><?php echo htmlspecialchars($movie['duration']); ?> min</span>
                                            </div>
                                            <p class="movie-genre"><?php echo htmlspecialchars($movie['genre']); ?></p>
                                            <div class="movie-cast">
                                                <strong>Cast:</strong> <?php echo htmlspecialchars($movie['cast_names'] ?? 'N/A'); ?>
                                            </div>
                                            <div class="movie-director">
                                                <strong>Director:</strong> <?php echo htmlspecialchars($movie['director_names'] ?? 'N/A'); ?>
                                            </div>
                                            <div class="movie-actions">
                                                <a href="SingleProduct.php?id=<?php echo $movie['id']; ?>" class="btn btn-primary">View Details</a>
                                                <a href="<?php echo htmlspecialchars($movie['download_link']); ?>" class="btn btn-secondary">Download</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="no-results">
                    <p>No movies found matching your search criteria.</p>
                    <a href="home.php" class="btn btn-primary">Back to Home</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?> 