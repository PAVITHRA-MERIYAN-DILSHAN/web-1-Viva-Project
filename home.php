<?php
include 'config.php';
include 'header.php';

// Get filter parameters
$genre = isset($_GET['genre']) ? mysqli_real_escape_string($conn, $_GET['genre']) : 'all genres';
$year = isset($_GET['year']) ? mysqli_real_escape_string($conn, $_GET['year']) : 'all years';
$language = isset($_GET['language']) ? mysqli_real_escape_string($conn, $_GET['language']) : 'all languages';

// Build the query with filters
$query = "SELECT m.*, 
          GROUP_CONCAT(DISTINCT c.name) as cast_names,
          GROUP_CONCAT(DISTINCT d.name) as director_names
          FROM movies m
          LEFT JOIN movie_cast mc ON m.id = mc.movie_id
          LEFT JOIN `cast` c ON mc.cast_id = c.id
          LEFT JOIN movie_director md ON m.id = md.movie_id
          LEFT JOIN director d ON md.director_id = d.id
          WHERE 1=1";

// Add genre filter
if ($genre !== 'all genres') {
    $query .= " AND m.genre LIKE '%$genre%'";
}

// Add year filter
if ($year !== 'all years') {
    list($startYear, $endYear) = explode('-', $year);
    $query .= " AND YEAR(m.release_date) BETWEEN $startYear AND $endYear";
}

// Add language filter
if ($language !== 'all languages') {
    $query .= " AND m.language = '$language'";
}

$query .= " GROUP BY m.id ORDER BY m.release_date DESC";

$result = mysqli_query($conn, $query);
?>

<main>
    <section class="banner-enhanced">
        <div class="container">
            <h1 class="netflix-title-enhanced">Welcome to Darko</h1>
            <p class="netflix-subtitle-enhanced">Your ultimate destination for movies and TV shows</p>
        </div>
    </section>

    <section class="movie-grid-section-enhanced">
        <div class="container">
            <div class="movie-grid-netflix-enhanced">
                <?php while($movie = mysqli_fetch_assoc($result)): ?>
                    <div class="movie-card-netflix-enhanced">
                        <div class="movie-poster-netflix-enhanced">
                            <img src="<?php echo htmlspecialchars($movie['poster']); ?>" 
                                 alt="<?php echo htmlspecialchars($movie['title']); ?>"
                                 loading="lazy">
                            <button class="play-btn" title="Play"><i class="fa fa-play"></i></button>
                            <button class="fav-btn" title="Add to Favorites"><i class="fa fa-heart"></i></button>
                            <div class="movie-overlay-netflix-enhanced">
                                <h3><?php echo htmlspecialchars($movie['title']); ?></h3>
                                <div class="movie-meta-netflix-enhanced">
                                    <span><?php echo date('Y', strtotime($movie['release_date'])); ?></span>
                                    <span>•</span>
                                    <span><?php echo htmlspecialchars($movie['genre']); ?></span>
                                    <span>•</span>
                                    <span><?php echo htmlspecialchars($movie['language'] ?? 'EN'); ?></span>
                                    <span>•</span>
                                    <span><?php echo htmlspecialchars($movie['country'] ?? 'US'); ?></span>
                                    <span>•</span>
                                    <span class="movie-rating">★ <?php echo htmlspecialchars($movie['rating']); ?>/10</span>
                                </div>
                                <div class="movie-cast-netflix-enhanced">
                                    <strong>Cast:</strong> <?php echo htmlspecialchars($movie['cast_names'] ?? 'N/A'); ?>
                                </div>
                                <div class="movie-actions-netflix-enhanced">
                                    <a href="SingleProduct.php?id=<?php echo $movie['id']; ?>" class="btn btn-primary">View Details</a>
                                    <a href="<?php echo htmlspecialchars($movie['download_link']); ?>" class="btn btn-secondary">Download</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>

<style>
body {
    background: linear-gradient(135deg, #181818 0%, #1a1a1a 100%);
    font-family: 'Montserrat', 'Netflix Sans', 'Helvetica Neue', Arial, sans-serif;
    color: #fff;
}
.netflix-title-enhanced {
    font-size: 3.2rem;
    font-weight: 800;
    color: #fff;
    margin-bottom: 0.5rem;
    letter-spacing: -2px;
    text-shadow: 0 2px 12px #e50914cc;
}
.netflix-subtitle-enhanced {
    color: #e50914;
    font-size: 1.3rem;
    margin-bottom: 2.5rem;
    font-weight: 500;
}
.banner-enhanced {
    background: linear-gradient(120deg, #1a1a1a 60%, #e50914 100%);
    padding: 48px 0 24px 0;
    border-radius: 0 0 32px 32px;
}
.movie-grid-section-enhanced {
    background: transparent;
    padding: 48px 0 80px 0;
}
.movie-grid-netflix-enhanced {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 40px;
    position: relative;
    min-height: 200px;
}
.movie-grid-netflix-enhanced.loading::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1;
}
.movie-grid-netflix-enhanced.loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 40px;
    height: 40px;
    border: 4px solid #f3f3f3;
    border-top: 4px solid #e50914;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    z-index: 2;
}
@keyframes spin {
    0% { transform: translate(-50%, -50%) rotate(0deg); }
    100% { transform: translate(-50%, -50%) rotate(360deg); }
}
.movie-card-netflix-enhanced {
    background: #181818;
    border-radius: 18px;
    overflow: hidden;
    position: relative;
    box-shadow: 0 4px 24px #e5091420;
    transition: transform 0.3s cubic-bezier(.25,.8,.25,1), box-shadow 0.3s;
}
.movie-card-netflix-enhanced:hover {
    transform: scale(1.09);
    z-index: 2;
    box-shadow: 0 8px 32px #e5091440;
}
.movie-poster-netflix-enhanced {
    position: relative;
    width: 100%;
    padding-top: 155%;
    overflow: hidden;
    background: #111;
}
.movie-poster-netflix-enhanced img {
    position: absolute;
    top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;
    border-radius: 18px;
    transition: filter 0.3s;
}
.movie-card-netflix-enhanced:hover img {
    filter: brightness(0.4) blur(1.5px);
}
.movie-overlay-netflix-enhanced {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(20,20,20,0.92);
    opacity: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    padding: 32px 18px 18px 18px;
    transition: opacity 0.3s;
}
.movie-card-netflix-enhanced:hover .movie-overlay-netflix-enhanced {
    opacity: 1;
}
.movie-info-netflix-enhanced {
    color: #fff;
    text-align: center;
}
.movie-info-netflix-enhanced h3 {
    font-size: 1.3rem;
    margin-bottom: 0.7rem;
    font-weight: 700;
    letter-spacing: -1px;
}
.movie-meta-netflix-enhanced {
    color: #e50914;
    font-size: 1.05rem;
    margin-bottom: 0.7rem;
    display: flex;
    gap: 8px;
    justify-content: center;
    flex-wrap: wrap;
}
.movie-meta-netflix-enhanced .movie-rating {
    color: #ffd700;
    font-weight: 700;
}
.movie-cast-netflix-enhanced {
    color: #b3b3b3;
    font-size: 0.98rem;
    margin-bottom: 1.2rem;
}
.movie-actions-netflix-enhanced {
    display: flex;
    gap: 14px;
    justify-content: center;
}
.btn.btn-primary {
    background: #e50914;
    color: #fff;
    border: none;
    padding: 10px 22px;
    border-radius: 6px;
    font-weight: 700;
    font-size: 1.05rem;
    transition: background 0.2s;
    text-decoration: none;
}
.btn.btn-primary:hover {
    background: #b0060f;
}
.btn.btn-secondary {
    background: rgba(255,255,255,0.12);
    color: #fff;
    border: none;
    padding: 10px 22px;
    border-radius: 6px;
    font-weight: 700;
    font-size: 1.05rem;
    transition: background 0.2s;
    text-decoration: none;
}
.btn.btn-secondary:hover {
    background: rgba(255,255,255,0.22);
}
.play-btn, .fav-btn {
    position: absolute;
    top: 18px;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    border: none;
    background: #e50914;
    color: #fff;
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 3;
    opacity: 0.92;
    transition: background 0.2s, transform 0.2s;
    cursor: pointer;
}
.play-btn { left: 18px; }
.fav-btn { right: 18px; background: #222; color: #e50914; }
.play-btn:hover, .fav-btn:hover { background: #fff; color: #e50914; transform: scale(1.12); }
@media (max-width: 900px) {
    .movie-grid-netflix-enhanced {
        grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
        gap: 18px;
    }
    .netflix-title-enhanced {
        font-size: 2.1rem;
    }
    .banner-enhanced {
        padding: 32px 0 12px 0;
    }
}
@media (max-width: 600px) {
    .movie-grid-section-enhanced {
        padding: 18px 0 30px 0;
    }
    .btn.btn-primary, .btn.btn-secondary {
        font-size: 0.98rem;
        padding: 8px 10px;
    }
    .play-btn, .fav-btn {
        width: 36px; height: 36px; font-size: 1.1rem; top: 10px; left: 10px; right: 10px; }
}
</style>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
<script src="script.js"></script>
</rewritten_file>