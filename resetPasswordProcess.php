<?php

include "connection.php";

if (isset($_POST["e"]) && isset($_POST["np"]) && isset($_POST["rp"]) && isset($_POST["v"])) {
    $email = trim($_POST["e"]);
    $newPassword = trim($_POST["np"]);
    $retypePassword = trim($_POST["rp"]);
    $vcode = trim($_POST["v"]);

    if (empty($email) || empty($newPassword) || empty($retypePassword) || empty($vcode)) {
        echo "All fields are required.";
        exit();
    }

    if ($newPassword !== $retypePassword) {
        echo "Passwords do not match.";
        exit();
    }

    // Check if user exists and vcode matches
    $user_rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $email . "' AND `vcode`='" . $vcode . "'");
    if ($user_rs->num_rows == 1) {
        // Store the new password as plain text (not hashed)
        $plainPassword = $newPassword;
        // Update password and clear vcode
        Database::iud("UPDATE `user` SET `password`='" . $plainPassword . "', `vcode`=NULL WHERE `email`='" . $email . "'");
        echo "success";
    } else {
        echo "Invalid verification code or email.";
    }
} else {
    echo "Invalid request.";
} 