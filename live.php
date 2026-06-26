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

       <?php  include "header.php"; ?>


        <section class="live" id="live">
            <h2 class="section-heading">Live TV Shows</h2>

            <div class="live-grid">
                <div class="live-card">
                    <div class="card-head">
                        <img src="https://static.vecteezy.com/system/resources/thumbnails/011/170/846/small_2x/live-streaming-video-or-channel-icon-in-flat-style-vector.jpg" alt="image" class="card-img">
                        <div class="live-badge">LIVE</div>
                        <div class="total-viewers">305K viewers</div>
                        <div class="play">
                            <ion-icon name="play-circle-outline"></ion-icon>
                        </div>
                    </div>

                    <div class="card-body">
                        <img src="https://yt3.googleusercontent.com/ytc/AIdro_kdFSFaUrMKl1-R4r1J2XUBvWPTZJfUTCD4Y16SSczWCP4=s900-c-k-c0x00ffffff-no-rj" alt="image" class="avatar">
                        <h3 class="card-title">SUN TV <br> </h3>
                    </div>
                </div>

                <div class="live-card">
                    <div class="card-head">
                        <img src="https://static.vecteezy.com/system/resources/thumbnails/011/170/846/small_2x/live-streaming-video-or-channel-icon-in-flat-style-vector.jpg" alt="image" class="card-img">
                        <div class="live-badge">LIVE</div>
                        <div class="total-viewers">1.7M viewers</div>
                        <div class="play">
                            <ion-icon name="play-circle-outline"></ion-icon>
                        </div>
                    </div>

                    <div class="card-body">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/9/94/Logo_TV_Derana.jpg" alt="image" class="avatar">
                        <h3 class="card-title">K Tv <br> </h3>
                    </div>
                </div>

                <div class="live-card">
                    <div class="card-head">
                        <img src="https://static.vecteezy.com/system/resources/thumbnails/011/170/846/small_2x/live-streaming-video-or-channel-icon-in-flat-style-vector.jpg" alt="image" class="card-img">
                        <div class="live-badge">LIVE</div>
                        <div class="total-viewers">468K viewers</div>
                        <div class="play">
                            <ion-icon name="play-circle-outline"></ion-icon>
                        </div>
                    </div>

                    <div class="card-body">
                        <img src="https://cdn.newsfirst.lk/english-uploads/2022/03/68604ba8-655358_550x300_crop.jpg" alt="image" class="avatar">
                        <h3 class="card-title">News First <br> </h3>
                    </div>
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