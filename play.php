<?php
$url = $_GET['url'] ?? '';
$url = urldecode($url);
if (!$url) {
    echo '<!DOCTYPE html><html><head><title>No Video URL</title><meta name="viewport" content="width=device-width, initial-scale=1.0"><style>body{background:linear-gradient(135deg,#232526 0%,#414345 100%);margin:0;height:100vh;display:flex;align-items:center;justify-content:center;font-family:sans-serif;} .error-card{background:#222;color:#fff;padding:40px 32px;border-radius:18px;box-shadow:0 4px 32px #0005;text-align:center;} .error-card h1{font-size:2.2rem;margin-bottom:12px;} .error-card p{font-size:1.1rem;opacity:0.8;} </style></head><body><div class="error-card"><h1>🚫 No Video URL</h1><p>Sorry, no video link was provided.<br>Please go back and try again.</p></div></body></html>';
    exit;
}
function is_youtube($url) {
    return preg_match('/(youtube\\.com|youtu\\.be)/i', $url);
}
function is_vimeo($url) {
    return preg_match('/vimeo\\.com/i', $url);
}
function is_direct_video($url) {
    return preg_match('/\\.(mp4|webm|ogg)$/i', $url);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Redirecting to Video...</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="1;url=<?php echo htmlspecialchars($url); ?>">
    <style>
        body {
            background: linear-gradient(135deg, #232526 0%, #414345 100%);
            margin: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Montserrat', 'Segoe UI', Arial, sans-serif;
        }
        .redirect-card {
            background: #181818;
            color: #fff;
            padding: 48px 38px 38px 38px;
            border-radius: 18px;
            box-shadow: 0 8px 32px #0005;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 320px;
            max-width: 90vw;
        }
        .redirect-card h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 18px;
            letter-spacing: -1px;
        }
        .redirect-card p {
            font-size: 1.13rem;
            opacity: 0.85;
            margin-bottom: 28px;
        }
        .spinner {
            width: 54px;
            height: 54px;
            border: 6px solid #e50914;
            border-top: 6px solid #fff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 18px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .redirect-link {
            color: #e50914;
            text-decoration: underline;
            font-size: 1.05rem;
            margin-top: 10px;
            opacity: 0.8;
        }
        .redirect-link:hover { opacity: 1; }
    </style>
    <script>
        setTimeout(function() {
            window.location.replace("<?php echo htmlspecialchars($url); ?>");
        }, 1000);
    </script>
</head>
<body>
    <div class="redirect-card">
        <div class="spinner"></div>
        <h1>Redirecting...</h1>
        <p>Hang tight! We're taking you to your video.<br>If you are not redirected, <a class="redirect-link" href="<?php echo htmlspecialchars($url); ?>">click here</a>.</p>
    </div>
</body>
</html> 