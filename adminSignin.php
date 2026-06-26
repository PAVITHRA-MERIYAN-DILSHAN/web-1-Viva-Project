<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin SignIn | eShop</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link class="logo1" rel="icon" href="resources/logo.svg" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(120deg, #0f2027 0%, #2c5364 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        .admin-bg-anim {
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            z-index: 0;
            pointer-events: none;
            background: radial-gradient(circle at 20% 30%, rgba(4,54,101,0.18) 0, transparent 60%),
                        radial-gradient(circle at 80% 70%, rgba(14,81,67,0.18) 0, transparent 60%);
            animation: bgmove 18s linear infinite alternate;
        }
        @keyframes bgmove {
            0% { background-position: 20% 30%, 80% 70%; }
            100% { background-position: 30% 40%, 70% 60%; }
        }
        .admin-card {
            position: relative;
            z-index: 1;
            background: rgba(255,255,255,0.07);
            box-shadow: 0 8px 32px 0 rgba(31,38,135,0.37);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 24px;
            padding: 48px 32px 32px 32px;
            max-width: 400px;
            width: 100%;
            margin: 32px 0;
            box-sizing: border-box;
        }
        .admin-card .admin-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            top: -40px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(45deg, #043665, #0e5143);
            color: #fff;
            border-radius: 50%;
            width: 72px;
            height: 72px;
            box-shadow: 0 4px 16px rgba(4,54,101,0.18);
            font-size: 2.2rem;
            border: 4px solid #fff;
        }
        .admin-card h2 {
            text-align: center;
            margin-top: 48px;
            margin-bottom: 8px;
            font-size: 1.5rem;
            font-weight: 600;
            letter-spacing: 1px;
            color: #fff;
        }
        .admin-card .admin-signin-title {
            text-align: right;
            font-style: italic;
            font-size: 1.2rem;
            color: #fff;
            margin-bottom: 18px;
        }
        .form-label {
            font-weight: 500;
            color: #fff;
            margin-bottom: 6px;
        }
        .input-group {
            margin-bottom: 18px;
        }
        .form-control {
            background: rgba(255,255,255,0.13);
            border: 1px solid rgba(4,54,101,0.18);
            color: #fff;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 1rem;
            transition: border 0.2s, box-shadow 0.2s;
        }
        .form-control:focus {
            border: 1.5px solid #0e5143;
            background: rgba(255,255,255,0.18);
            color: #fff;
            box-shadow: 0 0 0 2px rgba(4,54,101,0.13);
        }
        .form-control::placeholder {
            color: #b3e0ff;
            opacity: 0.7;
        }
        .admin-btn-row {
            display: flex;
            gap: 12px;
            margin-top: 8px;
        }
        .btn {
            font-weight: 500;
            font-size: 1rem;
            border-radius: 10px;
            padding: 12px 0;
            width: 100%;
            transition: background 0.2s, box-shadow 0.2s, color 0.2s;
            box-shadow: 0 2px 8px rgba(4,54,101,0.08);
        }
        .btn-primary {
            background: linear-gradient(45deg, #007bff, #043665);
            border: none;
            color: #fff;
        }
        .btn-primary:hover {
            background: linear-gradient(45deg, #0056b3, #0e5143);
            color: #fff;
        }
        .btn-danger {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            border: none;
            color: #fff;
        }
        .btn-danger:hover {
            background: linear-gradient(45deg, #c0392b, #e74c3c);
            color: #fff;
        }
        /* Modal Glassmorphism */
        .modal-content {
            background: rgba(30,40,60,0.95) !important;
            backdrop-filter: blur(16px) !important;
            -webkit-backdrop-filter: blur(16px) !important;
            border-radius: 18px !important;
            border: 1px solid rgba(255,255,255,0.18) !important;
            color: #fff !important;
        }
        .modal-header, .modal-footer {
            border: none !important;
        }
        .modal-title {
            font-weight: 600;
            color: #2196f3 !important;
        }
        .modal-body label {
            color: #fff !important;
            font-weight: 500;
        }
        .modal-body input.form-control {
            background: rgba(255,255,255,0.18);
            color: #fff !important;
            border-radius: 8px;
            font-weight: 500;
        }
        .modal-body input.form-control:focus {
            border: 1.5px solid #0e5143;
            background: rgba(255,255,255,0.25);
            color: #fff !important;
        }
        .modal-footer .btn-primary {
            background: linear-gradient(45deg, #007bff, #043665);
            border: none;
            color: #fff !important;
        }
        .modal-footer .btn-secondary {
            background: #b3e0ff;
            color: #043665 !important;
            border: none;
        }
        @media (max-width: 480px) {
            .admin-card {
                padding: 32px 8px 24px 8px;
            }
            .admin-card .admin-badge {
                width: 56px;
                height: 56px;
                font-size: 1.5rem;
                top: -28px;
            }
            .admin-card h2 {
                margin-top: 36px;
            }
        }
    </style>
</head>

<body>
    <div class="admin-bg-anim"></div>
    <div class="admin-card">
        <div class="admin-badge">
            <i class="fas fa-user-shield"></i>
        </div>
        <h2>Hi, Welcome to Darko Admins.</h2>
        <div class="admin-signin-title">Sign In to your Account.</div>
        <form>
            <div class="mb-2">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" placeholder="ex : john@gmail.com" id="e" />
            </div>
            <div class="admin-btn-row">
                <button class="btn btn-primary" type="button" onclick="adminVerification();">Send Verification Code</button>
                <button class="btn btn-danger" type="button" onclick="window.location.href='login.php';">Back to Customer Log In</button>
            </div>
        </form>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="adminVerificationModal" tabindex="-1" aria-labelledby="adminVerificationModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="adminVerificationModalLabel">Admin Verification</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <label class="form-label">Enter Your Verification Code</label>
            <input type="text" class="form-control" id="vcode">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="verify();">Verify</button>
          </div>
        </div>
      </div>
    </div>
    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>