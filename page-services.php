<!-- <!doctype html>
<html lang="en">

<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Bootstrap demo</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
      integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
   <link rel="stylesheet" href="dit/css/style.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"> -->
   <!-- header  -->
    <?php get_header(); ?>
   <style>
      /* default icon circle */
      .icon-circle {
         width: 60px;
         height: 60px;
         margin: 0 auto 10px;
         border-radius: 50%;
         background: #f2f2f2;
         display: flex;
         align-items: center;
         justify-content: center;
         font-size: 22px;
         color: #333;
         transition: all 0.3s ease;
      }

      .nav-pills .nav-link {
         border: none !important;
         background: transparent !important;
         color: #333 !important;
         font-weight: 500;
         display: flex;
         flex-direction: column;
         align-items: center;
      }

      /* remove default bootstrap button look */
      .nav-pills .nav-link {
         border: none;
         background: transparent;
         color: #333;
         font-weight: 500;
      }

      /* active tab icon bg color */
      .tab-sec .nav-pills .nav-link.active .icon-circle {
         background: #e84545 !important;
         color: #fff;
         box-shadow: 0 4px 10px #e845454a;
      }

      /* active text color */
      .tab-sec .nav-pills .nav-link.active span {
         color: #e84545;
      }

      /* responsive text */
      .nav-pills .nav-link span {
         display: block;
         font-size: 14px;
      }

      /* spacing */
      .nav-item {
         flex: 1;
         min-width: 120px;
      }

      .box-head {
         display: flex;
         flex-direction: row;
      }
      .card-box{
         background-color: #ffffff;
         padding: 40px;
         box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;
         border-radius: 10px;
         margin-bottom: 25px;
      }
      .list-icons li{
         position: relative;
          left: 24px;

      }
      .list-icons li::before {
    font-family: "FontAwesome";
    content: "\f14a";
    position: absolute;
    left: -23px;
    font-size: 16px;
    top: 3px;
  
    color: green;
    background-clip: text;
}
.industy {
    display: flex
;
    background-color: #ece1ff;
    flex-direction: row;
    border-radius: 5px;
    padding: 20px 40px;
    margin-bottom: 20px;
    align-items: center;
}
.industy .icons {
    display: inline-block;
    font-size: 23px;
    color: #fff;
    height: 50px;
    width: 50px;
    line-height: 50px;
    text-align: center;
    margin-right: 23px;
    background-color: #e84545;
    border-radius: 100%;
}
.sp-card { transition: transform .25s, box-shadow .25s; }
  .sp-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,.08); }

  .sp-badge{
    width: 96px; height: 96px; line-height: 96px;
    border-radius: 50%;
    background: #ff6600;
    color:#fff; font-weight:800; font-size:28px;
    box-shadow: 0 10px 20px #ff66002f;
  }

  @media (max-width: 575.98px){
    .sp-badge{ width:84px; height:84px; line-height:84px; font-size:24px; }
  }
  /* CTA Section */
.cta-section {
  background: linear-gradient(90deg, #ff6600, #ff5c00);
}
.btn-white {
  background: #fff;
  color: #d9480f !important;
  border-radius: 50px;
}
.btn-outline-white {
  border: 2px solid #fff;
  color: #fff !important;
  border-radius: 50px;
}
.btn-outline-white:hover{
   border: 2px solid #fff;
   background-color: #ffffff;
  color: #d9480f !important;
  border-radius: 50px;
}
.btn-white:hover {
  opacity: 0.9;
    background: #fff;
}

/* Media Partners Section */
.media-section {
  background: #1e293b; /* dark navy */
}
.partner-box {
  background: #fff;
  padding: 10px 20px;
  border-radius: 10px;
  font-weight: 500;
  display: inline-block;
}
   </style>
</head>

<body>
   <div id="header-file"></div>
   <!-- banner -->
   <section class="contact-banner" id="cont-banner">
      <div class="row">
         <div class="col-lg-8 mx-auto text-center mb-5">
            <p class="top-tag">Our Services</p>
            <h1 class="fw-bold">Advanced Capabilities</h1>
            <p>Discover powerful features designed to elevate your business operations to the next level of excellence.
            </p>
         </div>
      </div>
   </section>
   <section class="tab-sec py-5">
      <div class="container">
         <p class="text-center mb-4">Click on each step to explore our comprehensive approach</p>
         <ul class="nav nav-pills justify-content-between flex-wrap mb-4" id="pills-tab" role="tablist">
            <li class="nav-item col-md-2 text-center flex-fill" role="presentation">
               <button class="nav-link active" id="tab1" data-bs-toggle="pill" data-bs-target="#content1" type="button"
                  role="tab">
                  <div class="icon-circle"><i class="fa-solid fa-bullseye"></i></div>
                  <span>Assessment & Evaluation</span>
               </button>
            </li>
            <li class="nav-item col-md-2 text-center flex-fill" role="presentation">
               <button class="nav-link" id="tab2" data-bs-toggle="pill" data-bs-target="#content2" type="button"
                  role="tab">
                  <div class="icon-circle"><i class="fa-solid fa-users"></i></div>
                  <span>Individualized Treatment Planning</span>
               </button>
            </li>
            <li class="nav-item col-md-2 text-center flex-fill" role="presentation">
               <button class="nav-link" id="tab3" data-bs-toggle="pill" data-bs-target="#content3" type="button"
                  role="tab">
                  <div class="icon-circle"><i class="fa-solid fa-heart"></i></div>
                  <span>Integrated Therapy Sessions</span>
               </button>
            </li>
            <li class="nav-item col-md-2 text-center flex-fill" role="presentation">
               <button class="nav-link" id="tab4" data-bs-toggle="pill" data-bs-target="#content4" type="button"
                  role="tab">
                  <div class="icon-circle"><i class="fa-solid fa-ranking-star"></i></div>
                  <span>Parent/Caregiver Involvement</span>
               </button>
            </li>
            <li class="nav-item col-md-2 text-center flex-fill" role="presentation">
               <button class="nav-link" id="tab5" data-bs-toggle="pill" data-bs-target="#content5" type="button"
                  role="tab">
                  <div class="icon-circle"><i class="fa-solid fa-graduation-cap"></i></div>
                  <span>Progress Tracking & Documentation</span>
               </button>
            </li>
         </ul>

         <div class="tab-content">
            <div class="tab-pane fade show active" id="content1" role="tabpanel">
               <div class="row align-items-center">
                  <div class="col-md-6 mb-4">
                     <div class="d-flex align-items-center mb-2">
                        <i class="fa-solid fa-graduation-cap me-3"></i>
                        <span class="text-muted h4">Standardized developmental assessments</span>
                     </div>
                     <p class="text-muted mb-4">
                        Comprehensive evaluation using standardized assessment tools and clinical observations to
                        understand your child's unique strengths and challenges.
                     </p>
                  </div>
                  <div class="col-md-6 mb-4">
                     <h4 class="fw-semibold text-dark mb-3">Key Components:</h4>
                     <div class="d-flex flex-column gap-2">
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Standardized developmental assessments</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Sensory processing evaluations</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Behavioral observations</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Parent and teacher interviews</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Medical history review</span>
                        </div>
                        <div class="d-flex align-items-center">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Environmental assessments</span>
                        </div>
                     </div>
                  </div>
               </div>

               <!-- <div class="row">
                  <div class="col-md-6">
                     <div class="d-flex align-items-center mb-3">
                        <span class="icon-circle me-2">
                           <i class="fa-solid fa-graduation-cap"></i>
                        </span>
                        <h5 class="mb-0">Individualized Treatment Planning</h5>
                        
                     </div><p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nihil porro, debitis nostrum libero eos inventore? Ratione assumenda impedit sit blanditiis?</p>
                     
                  </div>
                  <div class="col-md-6">
                     <p>Lorem ipsum dolor sit amet.</p>
                     <ul>
                        <li>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dolore, nam.</li>
                        <li>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dolore, nam.</li>
                        <li>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dolore, nam.</li>
                        <li>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dolore, nam.</li>
                        <li>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dolore, nam.</li>
                        <li>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dolore, nam.</li>
                        <li>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dolore, nam.</li>
                     </ul>
                  </div>
               </div> -->
            </div>
            <div class="tab-pane fade" id="content2" role="tabpanel">
               <div class="row align-items-center">
                  <div class="col-md-6 mb-4">
                     <div class="d-flex align-items-center mb-2">
                        <i class="fa-solid fa-graduation-cap me-3"></i>
                        <span class="text-muted h4">Standardized developmental assessments</span>
                     </div>
                     <p class="text-muted mb-4">
                        Comprehensive evaluation using standardized assessment tools and clinical observations to
                        understand your child's unique strengths and challenges.
                     </p>
                  </div>
                  <div class="col-md-6 mb-4">
                     <h4 class="fw-semibold text-dark mb-3">Key Components:</h4>
                     <div class="d-flex flex-column gap-2">
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Standardized developmental assessments</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Sensory processing evaluations</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Behavioral observations</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Parent and teacher interviews</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Medical history review</span>
                        </div>
                        <div class="d-flex align-items-center">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Environmental assessments</span>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="tab-pane fade" id="content3" role="tabpanel">
               <div class="row align-items-center">
                  <div class="col-md-6 mb-4">
                     <div class="d-flex align-items-center mb-2">
                        <i class="fa-solid fa-graduation-cap me-3"></i>
                        <span class="text-muted h4">Standardized developmental assessments</span>
                     </div>
                     <p class="text-muted mb-4">
                        Comprehensive evaluation using standardized assessment tools and clinical observations to
                        understand your child's unique strengths and challenges.
                     </p>
                  </div>
                  <div class="col-md-6 mb-4">
                     <h4 class="fw-semibold text-dark mb-3">Key Components:</h4>
                     <div class="d-flex flex-column gap-2">
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Standardized developmental assessments</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Sensory processing evaluations</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Behavioral observations</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Parent and teacher interviews</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Medical history review</span>
                        </div>
                        <div class="d-flex align-items-center">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Environmental assessments</span>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="tab-pane fade" id="content4" role="tabpanel">
               <div class="row align-items-center">
                  <div class="col-md-6 mb-4">
                     <div class="d-flex align-items-center mb-2">
                        <i class="fa-solid fa-graduation-cap me-3"></i>
                        <span class="text-muted h4">Standardized developmental assessments</span>
                     </div>
                     <p class="text-muted mb-4">
                        Comprehensive evaluation using standardized assessment tools and clinical observations to
                        understand your child's unique strengths and challenges.
                     </p>
                  </div>
                  <div class="col-md-6 mb-4">
                     <h4 class="fw-semibold text-dark mb-3">Key Components:</h4>
                     <div class="d-flex flex-column gap-2">
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Standardized developmental assessments</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Sensory processing evaluations</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Behavioral observations</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Parent and teacher interviews</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Medical history review</span>
                        </div>
                        <div class="d-flex align-items-center">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Environmental assessments</span>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="tab-pane fade" id="content5" role="tabpanel">
               <div class="row align-items-center">
                  <div class="col-md-6 mb-4">
                     <div class="d-flex align-items-center mb-2">
                        <i class="fa-solid fa-graduation-cap me-3"></i>
                        <span class="text-muted h4">Standardized developmental assessments</span>
                     </div>
                     <p class="text-muted mb-4">
                        Comprehensive evaluation using standardized assessment tools and clinical observations to
                        understand your child's unique strengths and challenges.
                     </p>
                  </div>
                  <div class="col-md-6 mb-4">
                     <h4 class="fw-semibold text-dark mb-3">Key Components:</h4>
                     <div class="d-flex flex-column gap-2">
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Standardized developmental assessments</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Sensory processing evaluations</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Behavioral observations</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Parent and teacher interviews</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Medical history review</span>
                        </div>
                        <div class="d-flex align-items-center">
                           <i class="fa-solid fa-check-circle text-success me-2"></i>
                           <span class="text-muted">Environmental assessments</span>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <Section class="feature-section">
      <div class="container">
         <div class="row">
            <div class="col-md-6">
               <div class="card-box">
                  <div class="box-head">
                     <span class="box-icons me-3">
                        <img src="https://www.macsonik.com/dit/img/home-page-img/office-365-backup-tool.svg" alt="">
                     </span>
                     <div class="head-content">
                        <h5>Lorem ipsum dolor sit.</h5>
                        <div class="d-flex gap-2">
                           <p><i class="fa-solid fa-clock"></i><span class="ms-2">45-60 minutes </span></p>
                           <p><i class="fa-solid fa-users"></i><span class="ms-2">45-60 minutes </span></p>
                        </div>
                     </div>
                  </div>
                  <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dolore ratione architecto optio similique
                     reprehenderit, eveniet quaerat quibusdam! Omnis illo quidem inventore soluta porro veniam,
                     voluptates libero provident necessitatibus corrupti tempora!</p>
                  <div class="row">
                     <div class="col-6">
                        <ul class="list-unstyled list-icons">
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                        </ul>
                     </div>
                      <div class="col-6">
                        <ul class="list-unstyled list-icons">
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                        </ul>
                     </div>
                  </div>   
               </div>
            </div>
            <div class="col-md-6">
               <div class="card-box">
                  <div class="box-head">
                     <span class="box-icons me-3">
                        <img src="https://www.macsonik.com/dit/img/home-page-img/office-365-backup-tool.svg" alt="">
                     </span>
                     <div class="head-content">
                        <h5>Lorem ipsum dolor sit.</h5>
                        <div class="d-flex gap-2">
                           <p><i class="fa-solid fa-clock"></i><span class="ms-2">45-60 minutes </span></p>
                           <p><i class="fa-solid fa-users"></i><span class="ms-2">45-60 minutes </span></p>
                        </div>
                     </div>
                  </div>
                  <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dolore ratione architecto optio similique
                     reprehenderit, eveniet quaerat quibusdam! Omnis illo quidem inventore soluta porro veniam,
                     voluptates libero provident necessitatibus corrupti tempora!</p>
                  <div class="row">
                     <div class="col-6">
                        <ul class="list-unstyled list-icons">
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                        </ul>
                     </div>
                      <div class="col-6">
                        <ul class="list-unstyled list-icons">
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                        </ul>
                     </div>
                  </div>   
               </div>
            </div>
            <div class="col-md-6">
               <div class="card-box">
                  <div class="box-head">
                     <span class="box-icons me-3">
                        <img src="https://www.macsonik.com/dit/img/home-page-img/office-365-backup-tool.svg" alt="">
                     </span>
                     <div class="head-content">
                        <h5>Lorem ipsum dolor sit.</h5>
                        <div class="d-flex gap-2">
                           <p><i class="fa-solid fa-clock"></i><span class="ms-2">45-60 minutes </span></p>
                           <p><i class="fa-solid fa-users"></i><span class="ms-2">45-60 minutes </span></p>
                        </div>
                     </div>
                  </div>
                  <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dolore ratione architecto optio similique
                     reprehenderit, eveniet quaerat quibusdam! Omnis illo quidem inventore soluta porro veniam,
                     voluptates libero provident necessitatibus corrupti tempora!</p>
                  <div class="row">
                     <div class="col-6">
                        <ul class="list-unstyled list-icons">
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                        </ul>
                     </div>
                      <div class="col-6">
                        <ul class="list-unstyled list-icons">
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                        </ul>
                     </div>
                  </div>   
               </div>
            </div>
            <div class="col-md-6">
               <div class="card-box">
                  <div class="box-head">
                     <span class="box-icons me-3">
                        <img src="https://www.macsonik.com/dit/img/home-page-img/office-365-backup-tool.svg" alt="">
                     </span>
                     <div class="head-content">
                        <h5>Lorem ipsum dolor sit.</h5>
                        <div class="d-flex gap-2">
                           <p><i class="fa-solid fa-clock"></i><span class="ms-2">45-60 minutes </span></p>
                           <p><i class="fa-solid fa-users"></i><span class="ms-2">45-60 minutes </span></p>
                        </div>
                     </div>
                  </div>
                  <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dolore ratione architecto optio similique
                     reprehenderit, eveniet quaerat quibusdam! Omnis illo quidem inventore soluta porro veniam,
                     voluptates libero provident necessitatibus corrupti tempora!</p>
                  <div class="row">
                     <div class="col-6">
                        <ul class="list-unstyled list-icons">
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                        </ul>
                     </div>
                      <div class="col-6">
                        <ul class="list-unstyled list-icons">
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                        </ul>
                     </div>
                  </div>   
               </div>
            </div>
            <div class="col-md-6">
               <div class="card-box">
                  <div class="box-head">
                     <span class="box-icons me-3">
                        <img src="https://www.macsonik.com/dit/img/home-page-img/office-365-backup-tool.svg" alt="">
                     </span>
                     <div class="head-content">
                        <h5>Lorem ipsum dolor sit.</h5>
                        <div class="d-flex gap-2">
                           <p><i class="fa-solid fa-clock"></i><span class="ms-2">45-60 minutes </span></p>
                           <p><i class="fa-solid fa-users"></i><span class="ms-2">45-60 minutes </span></p>
                        </div>
                     </div>
                  </div>
                  <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dolore ratione architecto optio similique
                     reprehenderit, eveniet quaerat quibusdam! Omnis illo quidem inventore soluta porro veniam,
                     voluptates libero provident necessitatibus corrupti tempora!</p>
                  <div class="row">
                     <div class="col-6">
                        <ul class="list-unstyled list-icons">
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                        </ul>
                     </div>
                      <div class="col-6">
                        <ul class="list-unstyled list-icons">
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                        </ul>
                     </div>
                  </div>   
               </div>
            </div>
            <div class="col-md-6">
               <div class="card-box">
                  <div class="box-head">
                     <span class="box-icons me-3">
                        <img src="https://www.macsonik.com/dit/img/home-page-img/office-365-backup-tool.svg" alt="">
                     </span>
                     <div class="head-content">
                        <h5>Lorem ipsum dolor sit.</h5>
                        <div class="d-flex gap-2">
                           <p><i class="fa-solid fa-clock"></i><span class="ms-2">45-60 minutes </span></p>
                           <p><i class="fa-solid fa-users"></i><span class="ms-2">45-60 minutes </span></p>
                        </div>
                     </div>
                  </div>
                  <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dolore ratione architecto optio similique
                     reprehenderit, eveniet quaerat quibusdam! Omnis illo quidem inventore soluta porro veniam,
                     voluptates libero provident necessitatibus corrupti tempora!</p>
                  <div class="row">
                     <div class="col-6">
                        <ul class="list-unstyled list-icons">
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                        </ul>
                     </div>
                      <div class="col-6">
                        <ul class="list-unstyled list-icons">
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                           <li>Lorem ipsum dolor sit amet.</li>
                        </ul>
                     </div>
                  </div>   
               </div>
            </div>
         </div>
      </div>
   </Section>
   <section class="ind-section  py-5">
      <div class="container " style="text-align: center; color: #080808;">
         <span class="section-subtitle  text-dark">
            <i class="fa-solid fa-square"></i> Our Indurstry <i class="fa-solid fa-square"></i>
         </span>
         <h2 class="text-center mb-4">Industries We Serve</h2>
         <div class="row">
            <div class="col-lg-4">
               <div class="industy">
                  <div class="icons">
                     <i class="fa-solid fa-building"></i>
                  </div>
                  <div class="text">
                     <h5> Manufacturing</h5>
                  </div>
                  
               </div>
            </div>
            <div class="col-lg-4">
               <div class="industy">
                  <div class="icons">
                     <i class="fa-solid fa-building"></i>
                  </div>
                  <div class="text">
                     <h5> Manufacturing</h5>
                  </div>
               </div>
            </div>
            <div class="col-lg-4">
               <div class="industy">
                  <div class="icons">
                     <i class="fa-solid fa-building"></i>
                  </div>
                  <div class="text">
                     <h5> Manufacturing</h5>
                  </div>
               </div>
            </div>
            <div class="col-lg-4">
               <div class="industy">
                  <div class="icons">
                     <i class="fa-solid fa-building"></i>
                  </div>
                  <div class="text">
                     <h5> Manufacturing</h5>
                  </div>
               </div>
            </div>
            <div class="col-lg-4">
               <div class="industy">
                  <div class="icons">
                     <i class="fa-solid fa-building"></i>
                  </div>
                  <div class="text">
                     <h5> Manufacturing</h5>
                  </div>
               </div>
            </div>
            <div class="col-lg-4">
               <div class="industy">
                  <div class="icons">
                     <i class="fa-solid fa-building"></i>
                  </div>
                  <div class="text">
                     <h5> Manufacturing</h5>
                  </div>
               </div>
            </div>



         </div>
      </div>
   </section>
   <!-- Service Process Section -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="display-6 fw-bold mb-2">Our Service Process</h2>
      <p class="text-muted mb-0">How we ensure the best outcomes for your child</p>
    </div>

    <div class="row g-4 text-center">
      <!-- Card 1 -->
      <div class="col-12 col-md-6 col-lg-3">
        <div class="sp-card h-100 p-4 bg-white rounded-4 shadow-sm">
          <div class="sp-badge mx-auto mb-3">01</div>
          <h5 class="fw-bold mb-2">Initial Consultation</h5>
          <p class="mb-0 text-muted">Free consultation to understand your concerns and goals</p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-12 col-md-6 col-lg-3">
        <div class="sp-card h-100 p-4 bg-white rounded-4 shadow-sm">
          <div class="sp-badge mx-auto mb-3">02</div>
          <h5 class="fw-bold mb-2">Comprehensive Assessment</h5>
          <p class="mb-0 text-muted">Detailed evaluation using standardized tools and observations</p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-12 col-md-6 col-lg-3">
        <div class="sp-card h-100 p-4 bg-white rounded-4 shadow-sm">
          <div class="sp-badge mx-auto mb-3">03</div>
          <h5 class="fw-bold mb-2">Personalized Plan</h5>
          <p class="mb-0 text-muted">Customized treatment plan based on assessment results</p>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-12 col-md-6 col-lg-3">
        <div class="sp-card h-100 p-4 bg-white rounded-4 shadow-sm">
          <div class="sp-badge mx-auto mb-3">04</div>
          <h5 class="fw-bold mb-2">Ongoing Support</h5>
          <p class="mb-0 text-muted">Regular progress monitoring and plan adjustments</p>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- CTA Section -->
<section class="cta-section text-center text-white py-5">
  <div class="container">
    <h2 class="fw-bold mb-3">Not Sure Which Service is Right for Your Child?</h2>
    <p class="mb-4">Our experts will help you determine the best approach during your free consultation</p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="#" class="btn btn-white px-4 py-3 fw-bold">
        Book Your Free Consultation →
      </a>
      <a href="#" class="btn btn-outline-white px-4 py-3 fw-bold">
        Learn About Our Approach →
      </a>
    </div>
  </div>
</section>

<!-- Media Partners Section -->
<section class="media-section py-5 text-center">
  <div class="container">
    <h5 class="fw-bold text-white mb-4">Our Media Partners</h5>
    <div class="row justify-content-center g-3">
      <div class="col-auto">
        <div class="partner-box">Amar Ujala</div>
      </div>
      <div class="col-auto">
        <div class="partner-box">YourStory</div>
      </div>
      <div class="col-auto">
        <div class="partner-box">Josh Talks</div>
      </div>
      <div class="col-auto">
        <div class="partner-box">Noida Today</div>
      </div>
      <div class="col-auto">
        <div class="partner-box">Greater Noida News</div>
      </div>
      <div class="col-auto">
        <div class="partner-box">Delhi NCR Times</div>
      </div>
    </div>
  </div>
</section>
<?php get_footer(); ?>
   <!-- banner -->
   <!-- <div id="footer-file"></div>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
      integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
      crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
      crossorigin="anonymous"></script>
   <script>
      $(function () {
         $("#header-file").load("dit/inc/header.html");
         $("#footer-file").load("dit/inc/footer.html");
      });
   </script>
</body>

</html> -->