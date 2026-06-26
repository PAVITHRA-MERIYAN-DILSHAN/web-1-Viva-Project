<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Movie Website</title>

    <link rel="stylesheet" href="film.css">

</head>

<body>



    <div class="container">

      <?php include "header.php"; ?>


        <section class="category" id="category">
            <h2 class="section-heading">Category</h2>

            <div class="category-grid">
                <div class="category-card">
                    <img src="https://i.postimg.cc/JzfWFmfC/action.jpg" alt="image" class="card-img">
                    <div class="name">Action</div>
                    <div class="total">100</div>
                </div>

                <div class="category-card">
                    <img src="https://i.postimg.cc/CKpxqjL8/comedy.jpg" alt="image" class="card-img">
                    <div class="name">Comedy</div>
                    <div class="total">50</div>
                </div>

                <div class="category-card">
                    <img src="https://i.postimg.cc/3rfrBMxY/thriller.webp" alt="image" class="card-img">
                    <div class="name">Thriller</div>
                    <div class="total">20</div>
                </div>

                <div class="category-card">
                    <img src="https://i.postimg.cc/HkXpdV4k/horror.jpg" alt="image" class="card-img">
                    <div class="name">Horror</div>
                    <div class="total">80</div>
                </div>

                <div class="category-card">
                    <img src="https://i.postimg.cc/qRRVhRnn/adventure.jpg" alt="image" class="card-img">
                    <div class="name">Adventure</div>
                    <div class="total">100</div>
                </div>

                <div class="category-card">
                    <img src="https://i.postimg.cc/15pmZ8K5/animated.jpg" alt="image" class="card-img">
                    <div class="name">Animation</div>
                    <div class="total">50</div>
                </div>

                <div class="category-card">
                    <img src="https://i.postimg.cc/XvX6Xq95/crime.jpg" alt="image" class="card-img">
                    <div class="name">Crime</div>
                    <div class="total">20</div>
                </div>

                <div class="category-card">
                    <img src="https://i.postimg.cc/8568BYKP/sci-fi.jpg" alt="image" class="card-img">
                    <div class="name">Sci-fi</div>
                    <div class="total">80</div>
                </div>
            </div>
        </section>

    </div>


    <?php include "footer.php"; ?>
    
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="main.js"></script>
    <script src="script.js"></script>

</body>

</html>