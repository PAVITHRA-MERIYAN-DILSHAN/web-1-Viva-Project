<?php

include "connection.php";

?>

<!DOCTYPE html>
<html lang="en ">

<head>
    <title>Darko</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="bootstrap.css" />

    <link rel="icon" href="resources/images.png" />

    <style>
        /* Glassmorphism for Forgot Password Modal */
        #fpmodal .modal-content {
            background: rgba(30,40,60,0.95) !important;
            backdrop-filter: blur(16px) !important;
            -webkit-backdrop-filter: blur(16px) !important;
            border-radius: 18px !important;
            border: 1px solid rgba(255,255,255,0.18) !important;
            color: #fff !important;
        }
        #fpmodal .modal-header, #fpmodal .modal-footer {
            border: none !important;
        }
        #fpmodal .modal-title {
            font-weight: 600;
            color: #2196f3 !important;
        }
        #fpmodal .form--label, #fpmodal .form-label {
            color: #fff !important;
            font-weight: 500;
        }
        #fpmodal .form-control {
            background: rgba(255,255,255,0.18);
            color: #fff !important;
            border-radius: 8px;
            font-weight: 500;
        }
        #fpmodal .form-control:focus {
            border: 1.5px solid #0e5143;
            background: rgba(255,255,255,0.25);
            color: #fff !important;
        }
        #fpmodal .btn-outline-success, #fpmodal .btn-outline-danger {
            color: #fff;
            border: 1.5px solid;
            background: rgba(255,255,255,0.10);
            font-weight: 500;
            border-radius: 8px;
            transition: background 0.2s, color 0.2s;
        }
        #fpmodal .btn-outline-success {
            border-color: #28a745;
        }
        #fpmodal .btn-outline-success:hover {
            background: #28a745;
            color: #fff;
        }
        #fpmodal .btn-outline-danger {
            border-color: #e74c3c;
        }
        #fpmodal .btn-outline-danger:hover {
            background: #e74c3c;
            color: #fff;
        }
        #fpmodal .modal-footer .btn-primary {
            background: linear-gradient(45deg, #007bff, #043665);
            border: none;
            color: #fff !important;
        }
        #fpmodal .modal-footer .btn-danger {
            background: #e74c3c;
            color: #fff !important;
            border: none;
        }
        #fpmodal p {
            color: #b3e0ff;
            margin-top: 1rem;
            margin-bottom: 0;
        }
        /* Beautiful Admin Button */
        .admin-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 18px 0;
            margin-top: 18px;
            font-size: 1.3rem;
            font-weight: 600;
            color: #fff !important;
            background: linear-gradient(90deg, #11998e 0%, #38ef7d 100%);
            border: none;
            border-radius: 2em;
            box-shadow: 0 4px 24px rgba(56,239,125,0.15);
            text-decoration: none;
            transition: background 0.3s, transform 0.2s, box-shadow 0.2s;
        }
        .admin-btn:hover, .admin-btn:focus {
            background: linear-gradient(90deg, #38ef7d 0%, #11998e 100%);
            color: #fff;
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 8px 32px rgba(56,239,125,0.25);
            text-decoration: none;
        }
        .admin-btn svg {
            margin-right: 12px;
            height: 28px;
            width: 28px;
        }
    </style>

</head>

<body class="main_body  ">

    <div class=" d1 container-fluid vh-100 d-flex justify-content-center">
        <div class="row align-content-center">

            <!--header-->
            <div class="col-12">
                <div class="row">
                    <div class="col-12 logo"></div>
                    <div class="col-12">
                        <p class="text-center title02"> Darko</p>

                    </div>
                </div>
            </div>
            <!--header-->
            <!--content-->
            <div class="col-8 p-3 ">
                <div class="row">

                    <div class="col-6 d-none d-lg-block background"></div>

                    <!--signUpBox-->
                    <div class="col-12 col-lg-6 d-none title01" id="signUpBox">
                        <div class="row g-2">

                            <div class="col-12">
                                <p class="title01">Create New Account</p>
                            </div>

                            <div class="col-12 d-none" id="msgdiv">
                                <div class="alert alert-danger" role="alert" id="msg">

                                </div>
                            </div>

                            <div class="col-6 ">
                                <label class="form-label ">First Name</label>
                                <input type="text" class="form-control" id="fname" />
                            </div>
                            <div class="col-6">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="lname" />
                            </div>

                            <div class="col-12">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" />
                            </div>
                            <div class="col-12">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" />
                            </div>
                            <div class="col-6">
                                <label class="form-label">Mobile</label>
                                <input type="text" class="form-control" id="mobile" />
                            </div>
                            <div class="col-6">
                                <label class="form-label">Gender</label>
                                <select class="form-select" id="gender">
                                    <?php
                                    $rs = Database::search("SELECT * FROM `gender`");
                                    $num = $rs->num_rows;

                                    for ($x = 0; $x < $num; $x++) {
                                        $data = $rs->fetch_assoc();
                                    ?>
                                        <option value="<?php echo $data["gender_id"]; ?>">
                                            <?php echo $data["gender_name"]; ?>
                                        </option>

                                    <?php

                                    }
                                    ?>

                                </select>
                            </div>

                            <div class="col-12 col-lg-6 d-grid">
                                <button class="btn btn-primary" onclick="signup();">Sign Up</button>
                            </div>
                            <div class="col-12 col-lg-6 d-grid">
                                <button class="btn btn-success" onclick="changeView();">Already Account? Sign in</button>
                            </div>


                        </div>
                    </div>
                    <!--signUpBox-->
                    <!--signInBox-->






                    <div class="col-12 col-lg-6 title01" id="signInBox">
                        <div class="row g-2">
                            <div class="col-12">
                                <p class="title01">Sign Into Darko</p>
                            </div>
                            <div class="col-12 d-none" id="msgdiv1">
                                <div class="alert alert-danger" role="alert" id="msg1">

                                </div>
                            </div>
                            <?php

                            $email = "";
                            $password = "";

                            if (isset($_COOKIE["email"])) {
                                $email = $_COOKIE["email"];
                            }
                            if (isset($_COOKIE["password"])) {
                                $password = $_COOKIE["password"];
                            }


                            ?>
                            <div class="col-12">
                                <label class="form-label">Email</label>
                                <input value="<?php echo $email; ?>" type="email" class="form-control" id="email2" />
                            </div>
                            <div class="col-12">
                                <label class="form-label">Password</label>
                                <input value="<?php echo $password; ?>" type="password" class="form-control" id="password2" />
                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="rememberMe" />
                                    <label class="form-check-label fw-bold">Remember Me</label>
                                </div>
                            </div>
                            <div class="col-6 text-end">
                                <a href="#" class="link-primary fw-bold" onclick="forgotPassword();">Forgot Password</a>
                            </div>
                            <div class="col-12 col-lg-6 d-grid">
                                <button class="btn btn-primary" onclick="signin();">Sign In</button>
                            </div>
                            <div class="col-12 col-lg-6 d-grid">
                                <button class="btn btn-danger" onclick="changeView();">Go to Darko? Sign Up</button>
                            </div>
                            <div class="col-12 mt-3">
                                <a href="adminSignin.php" class="admin-btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user-check"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><polyline points="16 11 18 13 22 9"></polyline></svg>
                                    Go to Darko Admins
                                </a>
                            </div>



                        </div>
                    </div>


                    
                    <!--signInBox-->

                </div>
            </div>
            <!--content-->

            <!--model-->
            <div class="modal" tabindex="-1" id="fpmodal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Forgot Password</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-12 col-lg-6">
                                    <label class="form--label">New Password</label>
                                    <div class="input-group mb-3">
                                        <input type="password" class="form-control" id="np" />
                                        <button class="btn btn-outline-success" type="button" id="npb" onclick="showPassword1();">show</button>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label class="form--label">Re-type Password</label>
                                    <div class="input-group mb-3">
                                        <input type="password" class="form-control" id="rp" />
                                        <button class="btn btn-outline-danger" type="button" id="rpb" onclick="showPassword();">Show</button>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Verification Code</label>
                                    <input type="text" class="form-control" id="vcode" />
                                </div>
                            </div>
                            <p>Modal body text goes here.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" onclick="resetPassword();">Reset Password</button>
                        </div>
                    </div>
                </div>
            </div>
            <!--model-->
            <!--footer-->
            <div class="col-12 flex-bottom mt-5">
                <p class="text-center ">&copy; Darko.lK || All Rights Reserved</p>
            </div>



            <!--footer-->
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="script.js"></script>
    <script src="bootstrap.js"></script>
</body>

</html>