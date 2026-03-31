<?php

// ✅ Menu Register
function mytheme_register_menus() {
    register_nav_menus(array(
        'primary' => 'Top Menu'
    ));
}
add_action('after_setup_theme', 'mytheme_register_menus');


// ✅ Form Handler Hook
add_action('admin_post_nopriv_custom_form', 'handle_custom_form');
add_action('admin_post_custom_form', 'handle_custom_form');

function handle_custom_form() {

    // ✅ Security check
    if (!isset($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        wp_die("Invalid Email");
    }

    // ✅ Sanitize Data
    $fname    = sanitize_text_field($_POST['fname']);
    $lname    = sanitize_text_field($_POST['lname']);
    $email    = sanitize_email($_POST['email']);
    $location = sanitize_text_field($_POST['options']);
    $message  = sanitize_textarea_field($_POST['message']);

    // ✅ PHPMailer include
    require get_template_directory() . '/phpmailer/src/Exception.php';
    require get_template_directory() . '/phpmailer/src/PHPMailer.php';
    require get_template_directory() . '/phpmailer/src/SMTP.php';

    // =========================
    // ✅ ADMIN MAIL
    // =========================
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'gauravverma68186@gmail.com';
        $mail->Password   = 'nlho wrzv eqil vtsb';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Sender
        $mail->setFrom('gauravverma68186@gmail.com', 'Website Form');

        // Admin receive
        $mail->addAddress('gauravverma68186@gmail.com');

        // Reply-to user
        $mail->addReplyTo($email, $fname);

        $mail->isHTML(true);
        $mail->Subject = 'New Contact Form Message';
        $mail->Body = "
            <h3>New Message</h3>
            <p><b>Name:</b> {$fname} {$lname}</p>
            <p><b>Email:</b> {$email}</p>
            <p><b>Location:</b> {$location}</p>
            <p><b>Message:</b><br>{$message}</p>
        ";

        $mail->send();

    } catch (Exception $e) {
        wp_die("Admin Mail Error: " . $mail->ErrorInfo);
    }


    // =========================
    // ✅ USER CONFIRMATION MAIL
    // =========================
    $userMail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {

        $userMail->isSMTP();
        $userMail->Host       = 'smtp.gmail.com';
        $userMail->SMTPAuth   = true;
        $userMail->Username   = 'gauravverma68186@gmail.com';
        $userMail->Password   = 'nlho wrzv eqil vtsb';
        $userMail->SMTPSecure = 'tls';
        $userMail->Port       = 587;

        // Sender
        $userMail->setFrom('gauravverma68186@gmail.com', 'HappyKids Hub');

        // User receive
        $userMail->addAddress($email, $fname);

        $userMail->isHTML(true);
        $userMail->Subject = 'Thanks for contacting us!';

        $userMail->Body = "
<div style='font-family: Arial, sans-serif; background:#f4f6f8; padding:20px;'>

  <div style='max-width:600px; margin:auto; background:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 5px 15px rgba(0,0,0,0.1);'>
    
    <!-- Header -->
    <div style='background:#4CAF50; color:#fff; padding:20px; text-align:center;'>
      <h2 style='margin:0;'>HappyKids Hub</h2>
      <p style='margin:0; font-size:14px;'>We received your message 🎉</p>
    </div>

    <!-- Body -->
    <div style='padding:25px; color:#333;'>
      <h3>Hi {$fname} 👋</h3>
      <p>Thank you for contacting us. Our team will get back to you soon.</p>

      <div style='margin-top:20px; padding:15px; background:#f9f9f9; border-left:4px solid #4CAF50; border-radius:5px;'>
        <p><strong>Your Message:</strong></p>
        <p style='margin:0;'>{$message}</p>
      </div>

      <p style='margin-top:20px;'>If you have any urgent queries, feel free to reply to this email.</p>
    </div>

    <!-- Footer -->
    <div style='background:#f1f1f1; padding:15px; text-align:center; font-size:13px; color:#777;'>
      <p style='margin:0;'>© ".date('Y')." HappyKids Hub</p>
      <p style='margin:0;'>Made with ❤️ for kids & parents</p>
    </div>

  </div>

</div>
";

        $userMail->send();

    } catch (Exception $e) {
        // ignore user mail error
    }

    wp_redirect(home_url('/index.php/thank-you'));
exit();
}
?>