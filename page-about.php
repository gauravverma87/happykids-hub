<!-- <!doctype html>
<html lang="en">
 <>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="dit/css/style.css">  
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"> -->

    <style>
     
     .vision-wrap{
      background: #fcf7ee;
     }
      .mission{
        border: 2px dashed #e84545;
         padding: 30px 30px;
          border-radius: 20px;
          position: relative;
          margin-top: 50px;
          background-color: #fff
      }
      .mission-right{
        margin-right: 7rem;
        
      }
      .mission-right img{
        position: absolute !important;
        right: 0;
        bottom: 0;

      }
      .value{
       border: 2px dashed #8C1AD9;
        padding: 30px 30px;
          border-radius: 20px;
          position: relative;
          margin-top: 50px;
           background-color: #fff
      }
      .value-right{
        margin-right: 7rem;
        
      }
      .value-right img{
        position: absolute !important;
        right: 0;
        bottom: 0;
      }
      .vission{
        border: 2px dashed #e84545;
        padding: 30px 30px;
        border-radius: 20px;
        position: relative;
        margin-top: 50px;
        background-color: #fff
          
      }
      .vission-right{
        margin-right: 7rem;
        
      }
      .vission-right img{
        position: absolute !important;
        right: 0;
        bottom: 0;
      }
      .owner.one {
         padding: 30px;
         text-align: center;
         height: 100%;
         border-radius: 10px;
         border: 2px dashed #e84545;
         transition: all 0.3s ease-in-out;
         
           background: #fefce8;
      }

      .owner.one .owner-icon-1 {
          width: 6.5rem;
          height: 6.5rem;
          margin: 0 auto 20px;
          display: flex;
          align-items: center;
          justify-content: center;
          border-radius: 50%;
          /* background-color: #9333ea; */
          background-color: #e84545;
          color: #fff;
          font-size: 45px;
          font-weight: 600;
      }
      .owner.two {
         padding: 30px;
         text-align: center;
         height: 100%;
         border-radius: 10px;
         border: 2px dashed #6b21a8;
         transition: all 0.3s ease-in-out;
         background: #e7d1fa;
      }

      .owner.two .owner-icon-2 {
          width: 6.5rem;
          height: 6.5rem;
          margin: 0 auto 20px;
          display: flex;
          align-items: center;
          justify-content: center;
          border-radius: 50%;
          background-color: #9333ea;
          color: #fff;
          font-size: 45px;
          font-weight: 600;
      }
      .owner-spec-1{
        font-size: 16px;
        font-weight: 600;
        color: #e84545;
      }
      .owner-spec-2{
        font-size: 16px;
        font-weight: 600;
        color: #8C1AD9;
      }
        
    </style>

 <!-- <div id="header-file"></div> -->

<?php
/*
Template Name: About Page
*/
get_header();
?>
<!-- header -->

 <section class="contact-banner" id="cont-banner">
    <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
              <p class="top-tag">About Us</p>
              <h1 class="fw-bold">Advanced Capabilities</h3>
              <p>Discover powerful features designed to elevate your business operations to the next level of excellence.</p>
            </div>
          </div>
 </section>

<!-- header -->

<section class="about-us" id="about">
   <div class="container">
      <div class="row justify-content-between">
        <div class="col-md-6">
            <p class="top-tag">About Us</p>
            <h2 class="common-head h3 fw-bold">Our Blogs Updates<span class="gradient-text"> With All</span> Informations</h2>
            <p class="mt-3">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quod rerum dignissimos sed illo, magni doloribus quibusdam eum cumque veritatis expedita beatae hic, minus fugiat? Sint voluptatibus soluta iste optio illum.</p>
            <p class="mt-3">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quod rerum dignissimos sed illo, magni doloribus quibusdam eum cumque veritatis expedita beatae hic, minus fugiat? Sint voluptatibus soluta iste optio illum.</p>
            
            </div>
            <div class="col-md-6">
                <img src="https://img.freepik.com/premium-vector/collaborative-brainstorming-session-about-us-page-concept_1263357-35648.jpg?ga=GA1.1.173822485.1746900927&semt=ais_hybrid&w=740&q=80" width="500"  alt="">
            </div>
      </div>
   </div>
</section>

<section class="vision-wrap" id="vision">
  <div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto text-center mb-5">
            <p class="top-tag">Client</p>
            <h3 class="fw-bold">Our Offices Location</h3>
            <p>Discover powerful features designed to elevate your business operations to the next level of excellence.</p>
       </div>
    </div>
    <div class="row">
       <div class="col-md-9">
         <div class="mission d-flex gap-5">
           <div class="mission-left">
             <h3 class="fw-bold">Our Mission</h3>
             <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugiat doloribus consequatur nihil corrupti beatae laboriosam repellat earum ea dolor laborum, quam distinctio illum sequi maiores explicabo adipisci reprehenderit voluptates odio recusandae quis soluta ullam nemo harum! Culpa, atque ut. Ipsum.</p>
           </div>
           <div class="mission-right">
                <img src="https://dtthemes.kinsta.cloud/a-for-apple/wp-content/uploads/sites/2/2024/01/textimage3.png" alt="">
           </div>
         </div>
       </div>
    </div>
    <div class="row mt-5 justify-content-end">
       <div class="col-md-9">
         <div class="value d-flex gap-5">
           <div class="value-left">
             <h3 class="fw-bold">Our Values</h3>
             <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugiat doloribus consequatur nihil corrupti beatae laboriosam repellat earum ea dolor laborum, quam distinctio illum sequi maiores explicabo adipisci reprehenderit voluptates odio recusandae quis soluta ullam nemo harum! Culpa, atque ut. Ipsum.</p>
           </div>
           <div class="value-right">
                <img src="https://dtthemes.kinsta.cloud/a-for-apple/wp-content/uploads/sites/2/2024/01/textimage1.png" alt="">
           </div>
         </div>
       </div>
    </div>
    <div class="row mt-5">
       <div class="col-md-9">
         <div class="vission d-flex gap-5">
           <div class="vission-left">
             <h3 class="fw-bold">Our Vision</h3>
             <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugiat doloribus consequatur nihil corrupti beatae laboriosam repellat earum ea dolor laborum, quam distinctio illum sequi maiores explicabo adipisci reprehenderit voluptates odio recusandae quis soluta ullam nemo harum! Culpa, atque ut. Ipsum.</p>
           </div>
           <div class="vission-right">
                <img src="https://dtthemes.kinsta.cloud/a-for-apple/wp-content/uploads/sites/2/2024/01/textimage2.png" alt="">
           </div>
         </div>
       </div>
    </div>

  </div>

</section>

<!-- owners section -->

<section class="company-owner" id="owners">
   <div class="container">
      <div class="row">
        <div class="col-md-5">
            <p class="top-tag">Our Owners</p>
            <h3 class="common-head h3 fw-bold">Our Experinced Owners</h3>
         </div>
      </div>
       <div class="row mt-5">
        <div class="col-md-6">
            <div class="owner one">
              <div class="owner-icon-1">
                <span>SR</span>
              </div>
              <p class="fs-4 fw-bold mb-1">Mr. Sandeep Rana</p>
              <p class="owner-spec-1">Chairman and Director</p>
              <p>With over 15 years of experience in healthcare management and child development, Mr. Sandeep Rana brings visionary leadership to THERAKids. His commitment to accessible, quality therapy services has shaped our mission to serve every child with dedication and excellence. Under his guidance, THERAKids has grown to become a trusted name in child development across Noida and Greater Noida West.</p>
            </div>
         </div>
        <div class="col-md-6">
             <div class="owner two">
              <div class="owner-icon-2">
                <span>AR</span>
              </div>
              <p class="fs-4 fw-bold m-1">Dr. Akanksha Rana</p>
              <p class="owner-spec-2">Senior Pediatric Occupational Therapist</p>
              <p>Dr. Akanksha Rana is a highly qualified pediatric occupational therapist with extensive experience in sensory integration, developmental delays, and autism spectrum disorders. Her evidence-based approach and compassionate care have helped thousands of children achieve their developmental milestones. She leads our clinical team with expertise, innovation, and an unwavering commitment to each child's success.</p>
            </div>
         </div>
      </div>
   </div>
</section>

<!-- owners section -->


 <!-- client section -->
<section class="client-wrap" id="client">
          <div class="container">
             <div class="row">
               <div class="col-lg-8 mx-auto text-center mb-5">
               <p class="top-tag">Client</p>
               <h3 class="fw-bold">Precious Client</h3>
               <p>Discover powerful features designed to elevate your business operations to the next level of excellence.</p>
             </div>
           </div>

           <div class="row">
              <div class="col">
                 <div class="client-content">
                    <img src="<?php  bloginfo('template_directory') ?> /dit/img/client-1.webp" width="177" height="73" alt=" cleint">
                 </div>
              </div>
              <div class="col">
                 <div class="client-content">
                    <img src="<?php  bloginfo('template_directory') ?> /dit/img/client-2.webp" width="177" height="73" alt=" cleint">
                 </div>
              </div>
              <div class="col">
                 <div class="client-content">
                    <img src="<?php  bloginfo('template_directory') ?> /dit/img/client-3.webp" width="177" height="73" alt=" cleint">
                 </div>
              </div>
              <div class="col">
                 <div class="client-content">
                    <img src="<?php  bloginfo('template_directory') ?> /dit/img/client-1.webp" width="177" height="73" alt=" cleint">
                 </div>
              </div>
              <div class="col">
                 <div class="client-content">
                    <img src="<?php  bloginfo('template_directory') ?> /dit/img/client-2.webp" width="177" height="73" alt=" cleint">
                 </div>
              </div>
              <div class="col">
                 <div class="client-content">
                    <img src="<?php  bloginfo('template_directory') ?> /dit/img/client-3.webp" width="177" height="73" alt=" cleint">
                 </div>
              </div>
              <div class="col">
                 <div class="client-content">
                    <img src="<?php  bloginfo('template_directory') ?> /dit/img/client-1.webp" width="177" height="73" alt=" cleint">
                 </div>
              </div>
              <div class="col">
                 <div class="client-content">
                    <img src="<?php  bloginfo('template_directory') ?> /dit/img/client-2.webp" width="177" height="73" alt=" cleint">
                 </div>
              </div>
              <div class="col">
                 <div class="client-content">
                    <img src="<?php  bloginfo('template_directory') ?> /dit/img/client-3.webp" width="177" height="73" alt=" cleint">
                 </div>
              </div>
              <div class="col">
                 <div class="client-content">
                    <img src="<?php  bloginfo('template_directory') ?> /dit/img/client-1.webp" width="177" height="73" alt=" cleint">
                 </div>
              </div>
             
           </div>
          </div>
      </section>
 <!-- client section -->


 <!-- <div id="footer-file"></div> -->
  <?php get_footer(); ?>


     <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

   <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    
    <!-- <script>
         $(function(){
            $("#header-file").load("dit/inc/header.html");
            $("#footer-file").load("dit/inc/footer.html"); 
           });
      </script> -->
  </body>
</html>