<?php 
include "connection.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Welcome to Darko - Your Ultimate Digital Experience Platform">
    <title>Darko - Welcome to the Future</title>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Protest+Guerrilla&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="b1">
    <div class="container text-center">
        <div class="row justify-content-center align-items-center min-vh-100">
            <!-- SVG Section -->
            <div class="col-12">
                <svg viewBox="0 0 750 165">
                    <defs>
                        <pattern id="imagePattern" patternUnits="userSpaceOnUse" width="400" height="400">
                            <image href="" x="0" y="0" width="400" height="400" />
                        </pattern>
                        <filter id="glowFilter" x="-50%" y="-50%" width="200%" height="200%">
                            <feGaussianBlur in="SourceAlpha" stdDeviation="8" result="blurred" />
                            <feOffset in="blurred" dx="0" dy="0" result="offsetBlurred" />
                            <feFlood flood-color="cyan" result="glowColor" />
                            <feComposite in="glowColor" in2="offsetBlurred" operator="in" />
                            <feMerge>
                                <feMergeNode />
                                <feMergeNode in="SourceGraphic" />
                            </feMerge>
                        </filter>
                    </defs>
                    <text id="animatedText" x="5" y="150">DARKO</text>
                </svg>
                <p class="subtitle mt-3">Welcome to Darko Film Center</p>
            </div>

            <!-- Button Section -->
            <div class="col-12 mt-4 d-flex justify-content-center gap-4">
                <a href="login.php" class="cta-button register">
                    <i class="fas fa-user-plus"></i>
                    <span>Register Now</span>
                </a>
                
            </div>
        </div>
    </div>

    <script src="index.js"></script>
    <script src="bootstrap.js"></script>
    <script src="bootstrap.bundle.js"></script>
</body>

</html>