<?php

include "connection.php";

require "SMTP.php";
require "PHPMailer.php";
require "Exception.php";

use PHPMailer\PHPMailer\PHPMailer;

if(isset($_POST["e"])){

    $email = $_POST["e"];

    $admin_rs = Database::search("SELECT * FROM `admin` WHERE `email`='".$email."'");
    $admin_num = $admin_rs->num_rows;

    if($admin_num == 1){
        $admin_data = $admin_rs->fetch_assoc();

        $code = uniqid();
        Database::iud("UPDATE `admin` SET `vcode`='".$code."' WHERE `email`='".$email."'");

        //EMAIL CODE - Mailtrap SMTP
        $mail = new PHPMailer;
        $mail->IsSMTP();
        $mail->Host = 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth = true;
       $mail->Username = '57981b23e5c74b'; // Replace with your Mailtrap SMTP username
        $mail->Password = '708a1b77306584';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 2525;
        $mail->setFrom('meriyandilshan323@gmail.com', 'Darko Admin');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Admin Verification Code';
        $bodyContent = '<h1 style="color:red;">Your verification code is '.$code.'</h1>';
        $mail->Body = $bodyContent;

        if(!$mail->send()){
            echo ("Verification Sending Failed.");
        }else{
            echo ("Success");
        }

    }else{
        echo ("Invalid User.");
    }

}else{
    echo ("Please insert your Email.");
}

?>
