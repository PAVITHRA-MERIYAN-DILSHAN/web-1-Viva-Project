<?php
include 'config.php';
include 'header.php';

if (!isset($_GET['id'])) {
    header('Location: home.php');
    exit();
}

$movie_id = mysqli_real_escape_string($conn, $_GET['id']);

// Fetch movie details with cast and director information
$query = "SELECT m.*, 
          GROUP_CONCAT(DISTINCT c.name) as cast_names,
          GROUP_CONCAT(DISTINCT d.name) as director_names
          FROM movies m
          LEFT JOIN movie_cast mc ON m.id = mc.movie_id
          LEFT JOIN `cast` c ON mc.cast_id = c.id
          LEFT JOIN movie_director md ON m.id = md.movie_id
          LEFT JOIN director d ON md.director_id = d.id
          WHERE m.id = '$movie_id'
          GROUP BY m.id";

$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    header('Location: home.php');
    exit();
}

$movie = mysqli_fetch_assoc($result);
?>

<main>
    <section class="single-movie-section-enhanced">
        <div class="container single-movie-container-enhanced">
            <div class="single-movie-poster-enhanced">
                <img src="<?php echo htmlspecialchars($movie['poster']); ?>" 
                     alt="<?php echo htmlspecialchars($movie['title']); ?>"
                     class="single-movie-img-enhanced">
                <button class="play-btn" title="Play"><i class="fa fa-play"></i></button>
                <button class="fav-btn" title="Add to Favorites"><i class="fa fa-heart"></i></button>
            </div>
            <div class="single-movie-details-enhanced">
                <h1 class="single-movie-title-enhanced"><?php echo htmlspecialchars($movie['title']); ?></h1>
                <div class="single-movie-meta-enhanced">
                    <span><?php echo date('Y', strtotime($movie['release_date'])); ?></span>
                    <span>•</span>
                    <span><?php echo htmlspecialchars($movie['genre']); ?></span>
                    <span>•</span>
                    <span><?php echo htmlspecialchars($movie['language'] ?? 'EN'); ?></span>
                    <span>•</span>
                    <span><?php echo htmlspecialchars($movie['country'] ?? 'US'); ?></span>
                    <span>•</span>
                    <span class="single-movie-rating">★ <?php echo htmlspecialchars($movie['rating']); ?>/10</span>
                    <span>•</span>
                    <span><?php echo htmlspecialchars($movie['duration']); ?> min</span>
                </div>
                <div class="single-movie-cast-enhanced">
                    <strong>Cast:</strong> <?php echo htmlspecialchars($movie['cast_names'] ?? 'N/A'); ?>
                </div>
                <div class="single-movie-director-enhanced">
                    <strong>Director:</strong> <?php echo htmlspecialchars($movie['director_names'] ?? 'N/A'); ?>
                </div>
                <div class="single-movie-description-enhanced">
                    <?php echo nl2br(htmlspecialchars($movie['description'])); ?>
                </div>
                <div class="single-movie-actions-enhanced">
                    <?php if (!empty($movie['download_link'])): ?>
                        <button class="btn single-btn-primary" onclick="window.open('play.php?url=<?= urlencode($movie['download_link']) ?>', '_blank', 'width=900,height=600')">Download Movie</button>
                    <?php endif; ?>
                    <?php if (!empty($movie['trailer_link'])): ?>
                        <button class="btn single-btn-secondary" onclick="window.open('play.php?url=<?= urlencode($movie['trailer_link']) ?>', '_blank', 'width=900,height=600')">Watch Trailer</button>
                    <?php endif; ?>
                </div>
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
.single-movie-section-enhanced {
    background: linear-gradient(120deg, #1a1a1a 60%, #e50914 100%);
    padding: 70px 0 90px 0;
}
.single-movie-container-enhanced {
    display: flex;
    gap: 56px;
    align-items: flex-start;
    max-width: 1200px;
    margin: 0 auto;
    background: rgba(20,20,20,0.98);
    border-radius: 24px;
    box-shadow: 0 4px 32px #e5091420;
    padding: 56px 40px;
}
.single-movie-poster-enhanced {
    flex: 0 0 380px;
    max-width: 380px;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 8px 32px #e5091440;
    background: #111;
    position: relative;
}
.single-movie-img-enhanced {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 18px;
    display: block;
}
.play-btn, .fav-btn {
    position: absolute;
    top: 22px;
    width: 54px;
    height: 54px;
    border-radius: 50%;
    border: none;
    background: #e50914;
    color: #fff;
    font-size: 2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 3;
    opacity: 0.92;
    transition: background 0.2s, transform 0.2s;
    cursor: pointer;
}
.play-btn { left: 22px; }
.fav-btn { right: 22px; background: #222; color: #e50914; }
.play-btn:hover, .fav-btn:hover { background: #fff; color: #e50914; transform: scale(1.12); }
.single-movie-details-enhanced {
    flex: 1;
    color: #fff;
}
.single-movie-title-enhanced {
    font-size: 2.7rem;
    font-weight: 800;
    margin-bottom: 1.1rem;
    letter-spacing: -2px;
    text-shadow: 0 2px 12px #e50914cc;
}
.single-movie-meta-enhanced {
    color: #e50914;
    font-size: 1.18rem;
    margin-bottom: 1.2rem;
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    align-items: center;
}
.single-movie-rating {
    color: #ffd700;
    font-weight: 700;
}
.single-movie-cast-enhanced, .single-movie-director-enhanced {
    color: #b3b3b3;
    font-size: 1.08rem;
    margin-bottom: 0.7rem;
}
.single-movie-description-enhanced {
    color: #e0e0e0;
    font-size: 1.13rem;
    margin-bottom: 2rem;
    line-height: 1.7;
    background: rgba(0,0,0,0.25);
    padding: 22px 24px;
    border-radius: 10px;
}
.single-movie-actions-enhanced {
    display: flex;
    gap: 22px;
    margin-top: 1.7rem;
}
.btn.single-btn-primary {
    background: #e50914;
    color: #fff;
    border: none;
    padding: 12px 36px;
    border-radius: 6px;
    font-weight: 700;
    font-size: 1.13rem;
    transition: background 0.2s;
    text-decoration: none;
}
.btn.single-btn-primary:hover {
    background: #b0060f;
}
.btn.single-btn-secondary {
    background: rgba(255,255,255,0.12);
    color: #fff;
    border: none;
    padding: 12px 36px;
    border-radius: 6px;
    font-weight: 700;
    font-size: 1.13rem;
    transition: background 0.2s;
    text-decoration: none;
}
.btn.single-btn-secondary:hover {
    background: rgba(255,255,255,0.22);
}
@media (max-width: 900px) {
    .single-movie-container-enhanced {
        flex-direction: column;
        gap: 36px;
        padding: 28px 10px;
    }
    .single-movie-poster-enhanced {
        max-width: 100%;
        width: 100%;
        margin: 0 auto;
    }
    .single-movie-title-enhanced {
        font-size: 1.7rem;
    }
}
@media (max-width: 600px) {
    .single-movie-section-enhanced {
        padding: 18px 0 30px 0;
    }
    .single-movie-title-enhanced {
        font-size: 1.1rem;
    }
    .single-movie-meta-enhanced {
        font-size: 0.98rem;
    }
    .single-movie-description-enhanced {
        font-size: 0.98rem;
        padding: 10px 8px;
    }
    .btn.single-btn-primary, .btn.single-btn-secondary {
        padding: 8px 12px;
        font-size: 0.98rem;
    }
    .play-btn, .fav-btn {
        width: 36px; height: 36px; font-size: 1.1rem; top: 10px; left: 10px; right: 10px; }
}
</style>
