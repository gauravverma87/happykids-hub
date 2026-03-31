
<?php
/*
Template Name: Thank You Page
*/
 get_header(); ?>

<div style="min-height:80vh; display:flex; align-items:center; justify-content:center; background:#f4f6f8; padding:20px;">

  <div style="max-width:500px; width:100%; background:#fff; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); text-align:center; padding:30px;">
    
    <!-- Success Icon -->
    <div style="font-size:50px; color:#4CAF50;">
      ✔
    </div>

    <!-- Heading -->
    <h2 style="margin-top:10px; color:#333;">Thank You!</h2>

    <!-- Message -->
    <p style="color:#666; font-size:15px;">
      Your message has been successfully sent.  
      We will get back to you shortly.
    </p>

    <!-- Button -->
    <a href="<?php echo home_url(); ?>" 
    style="display:inline-block; margin-top:20px; padding:10px 20px; background:#4CAF50; color:#fff; text-decoration:none; border-radius:5px;">
      Go Back Home
    </a>

  </div>

</div>

<?php get_footer(); ?>