<?php

include "connection.php";

include "SMTP.php";
include "PHPMailer.php";
include "Exception.php";

use PHPMailer\PHPMailer\PHPMailer;

if (isset($_GET["e"])) {

    $email = $_GET["e"];

    $user_rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $email . "'");
    $user_num = $user_rs->num_rows;

    if ($user_num == 1) {

        $code = uniqid();
        Database::iud("UPDATE `user` SET `vcode`='" . $code . "' WHERE `email`='" . $email . "'");

        //EMAIL CODE - Mailtrap SMTP
        $mail = new PHPMailer;
        $mail->IsSMTP();
        $mail->Host = 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth = true;
        $mail->Username = '57981b23e5c74b'; // Replace with your Mailtrap SMTP username
        $mail->Password = '708a1b77306584';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 2525;
        $mail->setFrom('meriyandilshan323@gmail.com', 'Darko Support');
        $mail->addReplyTo('meriyandilshan323@gmail.com', 'Darko Support');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Darko Forgot Password Verification Code';
        $bodyContent = '<h1 style="color:red;">Your verification code is '.$code.'</h1>';
        $mail->Body = $bodyContent;

        if(!$mail->send()){
            echo ("Verification Sending Failed.");
        }else{
            echo ("Success");
        }

    } else {
        echo ("Invalid Email Address.");
    }
} else {
    echo ("Please enter your Email Address.");
}
