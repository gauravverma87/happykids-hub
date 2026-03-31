<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

if(isset($_POST['submit'])) {

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $location = $_POST['options'];
    $message = $_POST['message'];

    $mail = new PHPMailer(true);

    try {
        // SMTP settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'yourgmail@gmail.com'; // 🔥 apna Gmail
        $mail->Password   = 'your_app_password';   // 🔥 App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Sender & Receiver
        $mail->setFrom('yourgmail@gmail.com', 'Website Form');
        $mail->addAddress('yourgmail@gmail.com');

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'New Contact Form Message';
        $mail->Body    = "
            <h3>New Message</h3>
            <p><b>First Name:</b> $fname</p>
            <p><b>Last Name:</b> $lname</p>
            <p><b>Email:</b> $email</p>
            <p><b>Location:</b> $location</p>
            <p><b>Message:</b> $message</p>
        ";

        $mail->send();

        echo "✅ Message Sent Successfully";

    } catch (Exception $e) {
        echo "❌ Error: {$mail->ErrorInfo}";
    }
}