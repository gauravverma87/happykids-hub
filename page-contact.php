<!-- <!doctype html>
<html lang="en">
 <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="dit/css/style.css">  
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"> -->
<?php get_header(); ?>
    <style>
       .info-card.one {
         padding: 30px;
         text-align: center;
         height: 100%;
         border-radius: 10px;
         border: 2px dashed #e84545;
         transition: all 0.3s ease-in-out;
      }

      .info-card.one .icon-box {
         width: 56px;
         height: 56px;
         margin: 0 auto 20px;
         display: flex;
         align-items: center;
         justify-content: center;
         border-radius: 50%;
         background-color: #fbede5;
      }
      .info-card.two .icon-box {
         width: 56px;
         height: 56px;
         margin: 0 auto 20px;
         display: flex;
         align-items: center;
         justify-content: center;
         border-radius: 50%;
         background-color: #c2c9e9;
         
      }

      .contact .info-card .icon-box i {
         font-size: 24px;
         color: var(--accent-color);
      }

      .info-card.two {
         padding: 30px;
         text-align: center;
         height: 100%;
         border-radius: 10px;
         border: 2px dashed #8C1AD9;
         transition: all 0.3s ease-in-out;
      }

      .php-email-form{
         /* border: 3px dashed #e84545; */
         padding: 30px;
         background-color: #c2c9e9;
      }

        .form-section{
                background-color: #fcf7ee;
        }
      .form-section .php-email-form button[type=submit] {
        background: #F57C00;
        border: 0;
        padding: 10px 24px;
        color: #fff;
        transition: 0.4s;
        border-radius: 5px;
    }
    .map-1 i{
         color: #973fea;
    }
    .map-2 i{
        color: #F57C00;
    }
    .map-1{
         padding: 20px;
         border: 2px dashed #8C1AD9;
         border-radius: 20px;
    }
    .map-2{
        border: 2px dashed #e84545;
        padding: 20px;
        border-radius: 20px;
    }
    </style>
  </head>
  <body>

 <div id="header-file"></div>


<!-- header -->

 <section class="contact-banner" id="cont-banner">
    <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
              <p class="top-tag">Contact Us</p>
              <h1 class="fw-bold">Advanced Capabilities</h3>
              <p>Discover powerful features designed to elevate your business operations to the next level of excellence.</p>
            </div>
          </div>
 </section>

 <section class="contact-support pt-0" id="support">
     <div class="container contact-box">
        <div class="row">
            <div class="col-lg-4">
               <div class="info-card one">
                  <div class="icon-box">
                  <i class="fa-solid fa-location-dot"></i>
               </div>
                <h3>Call Us</h3>
                <p>2847 Rainbow Road, Springfield, IL 62701, USA</p>
              </div>
            </div>

              <div class="col-md-4">
                 <div class="info-card two">
                  <div class="icon-box">
                    <i class="fa-solid fa-location-dot"></i>
                 </div>
                  <h3>Call Us</h3>
                 <p>2847 Rainbow Road, Springfield, IL 62701, USA</p>
              </div>
              </div>

             <div class="col-md-4">
                <div class="info-card one">
              <div class="icon-box">
                  <i class="fa-solid fa-location-dot"></i>
                </div>
                <h3>Call Us</h3>
                <p>2847 Rainbow Road, Springfield, IL 62701, USA</p>
            </div>
             </div>
            </div>
        </div>
     </div>
 </section>

 <!-- form section -->

 <section class="form-section" id="form">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-md-5">
                 <p class="top-tag">Form</p>
                  <h3 class="common-head fw-bold">Our Blogs Updates<span class="gradient-text"> With All</span> Informations</h3>
                  <p class="mt-3">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quod rerum dignissimos sed illo, magni doloribus quibusdam eum cumque veritatis expedita beatae hic, minus fugiat? Sint voluptatibus soluta iste optio illum.</p>
                  <a href="#" class="read-more"><span>Explore Blogs</span><i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="col-lg-6">
              <form action="<?php echo admin_url('admin-post.php'); ?>" method="post">
                <div class="row">   
                  <div class="col-md-6 form-group mt-4">
                    <input type="text" name="fname" class="form-control" id="inputname" placeholder="First Name" required="">
                  </div>
                  <div class="col-md-6 form-group mt-4">
                    <input type="text" name="lname" class="form-control" id="inputname" placeholder="Last Name" required="">
                  </div>
                  <div class="form-group mt-4">
                    <input type="email" class="form-control" name="email" id="inputEmail4" placeholder="Your Email" required="">
                  </div>
                  <input type="hidden" name="action" value="custom_form">
                  <div class="form-group mt-4">
                    <select class="form-select" name="options" id="inlineFormCustomSelectPref" required="">
                    <option value="" selected="selected">Select location</option>
                      <option value="United States">United States</option>
                      <option value="United Kingdom">United Kingdom</option>
                      <option value="Afghanistan">Afghanistan</option>
                      <option value="Albania">Albania</option>
                      <option value="Algeria">Algeria</option>
                      <option value="American Samoa">American Samoa</option>
                      <option value="Andorra">Andorra</option>
                      <option value="Angola">Angola</option>
                      <option value="Anguilla">Anguilla</option>
                      <option value="Antarctica">Antarctica</option>
                      <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                      <option value="Argentina">Argentina</option>
                      <option value="Armenia">Armenia</option>
                      <option value="Aruba">Aruba</option>
                      <option value="Australia">Australia</option>
                      <option value="Austria">Austria</option>
                      <option value="Azerbaijan">Azerbaijan</option>
                      <option value="Bahamas">Bahamas</option>
                      <option value="Bahrain">Bahrain</option>
                      <option value="Bangladesh">Bangladesh</option>
                      <option value="Barbados">Barbados</option>
                      <option value="Belarus">Belarus</option>
                      <option value="Belgium">Belgium</option>
                      <option value="Belize">Belize</option>
                      <option value="Benin">Benin</option>
                      <option value="Bermuda">Bermuda</option>
                      <option value="Bhutan">Bhutan</option>
                      <option value="Bolivia">Bolivia</option>
                      <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                      <option value="Botswana">Botswana</option>
                      <option value="Bouvet Island">Bouvet Island</option>
                      <option value="Brazil">Brazil</option>
                      <option value="British Indian Ocean Territory">British Indian Ocean Territory</option>
                      <option value="Brunei Darussalam">Brunei Darussalam</option>
                      <option value="Bulgaria">Bulgaria</option>
                      <option value="Burkina Faso">Burkina Faso</option>
                      <option value="Burundi">Burundi</option>
                      <option value="Cambodia">Cambodia</option>
                      <option value="Cameroon">Cameroon</option>
                      <option value="Canada">Canada</option>
                      <option value="Cape Verde">Cape Verde</option>
                      <option value="Cayman Islands">Cayman Islands</option>
                      <option value="Central African Republic">Central African Republic</option>
                      <option value="Chad">Chad</option>
                      <option value="Chile">Chile</option>
                      <option value="China">China</option>
                      <option value="Christmas Island">Christmas Island</option>
                      <option value="Cocos (Keeling) Islands">Cocos (Keeling) Islands</option>
                      <option value="Colombia">Colombia</option>
                      <option value="Comoros">Comoros</option>
                      <option value="Congo">Congo</option>
                      <option value="Congo, The Democratic Republic of The">Congo, The Democratic Republic of The</option>
                      <option value="Cook Islands">Cook Islands</option>
                      <option value="Costa Rica">Costa Rica</option>
                      <option value="Cote D'ivoire">Cote D'ivoire</option>
                      <option value="Croatia">Croatia</option>
                      <option value="Cuba">Cuba</option>
                      <option value="Cyprus">Cyprus</option>
                      <option value="Czech Republic">Czech Republic</option>
                      <option value="Denmark">Denmark</option>
                      <option value="Djibouti">Djibouti</option>
                      <option value="Dominica">Dominica</option>
                      <option value="Dominican Republic">Dominican Republic</option>
                      <option value="Ecuador">Ecuador</option>
                      <option value="Egypt">Egypt</option>
                      <option value="El Salvador">El Salvador</option>
                      <option value="Equatorial Guinea">Equatorial Guinea</option>
                      <option value="Eritrea">Eritrea</option>
                      <option value="Estonia">Estonia</option>
                      <option value="Ethiopia">Ethiopia</option>
                      <option value="Falkland Islands (Malvinas)">Falkland Islands (Malvinas)</option>
                      <option value="Faroe Islands">Faroe Islands</option>
                      <option value="Fiji">Fiji</option>
                      <option value="Finland">Finland</option>
                      <option value="France">France</option>
                      <option value="French Guiana">French Guiana</option>
                      <option value="French Polynesia">French Polynesia</option>
                      <option value="French Southern Territories">French Southern Territories</option>
                      <option value="Gabon">Gabon</option>
                      <option value="Gambia">Gambia</option>
                      <option value="Georgia">Georgia</option>
                      <option value="Germany">Germany</option>
                      <option value="Ghana">Ghana</option>
                      <option value="Gibraltar">Gibraltar</option>
                      <option value="Greece">Greece</option>
                      <option value="Greenland">Greenland</option>
                      <option value="Grenada">Grenada</option>
                      <option value="Guadeloupe">Guadeloupe</option>
                      <option value="Guam">Guam</option>
                      <option value="Guatemala">Guatemala</option>
                      <option value="Guinea">Guinea</option>
                      <option value="Guinea-bissau">Guinea-bissau</option>
                      <option value="Guyana">Guyana</option>
                      <option value="Haiti">Haiti</option>
                      <option value="Heard Island and Mcdonald Islands">Heard Island and Mcdonald Islands</option>
                      <option value="Holy See (Vatican City State)">Holy See (Vatican City State)</option>
                      <option value="Honduras">Honduras</option>
                      <option value="Hong Kong">Hong Kong</option>
                      <option value="Hungary">Hungary</option>
                      <option value="Iceland">Iceland</option>
                      <option value="India">India</option>
                      <option value="Indonesia">Indonesia</option>
                      <option value="Iran, Islamic Republic of">Iran, Islamic Republic of</option>
                      <option value="Iraq">Iraq</option>
                      <option value="Ireland">Ireland</option>
                      <option value="Israel">Israel</option>
                      <option value="Italy">Italy</option>
                      <option value="Jamaica">Jamaica</option>
                      <option value="Japan">Japan</option>
                      <option value="Jordan">Jordan</option>
                      <option value="Kazakhstan">Kazakhstan</option>
                      <option value="Kenya">Kenya</option>
                      <option value="Kiribati">Kiribati</option>
                      <option value="Korea, Democratic People's Republic of">Korea, Democratic People's Republic of</option>
                      <option value="Korea, Republic of">Korea, Republic of</option>
                      <option value="Kuwait">Kuwait</option>
                      <option value="Kyrgyzstan">Kyrgyzstan</option>
                      <option value="Lao People's Democratic Republic">Lao People's Democratic Republic</option>
                      <option value="Latvia">Latvia</option>
                      <option value="Lebanon">Lebanon</option>
                      <option value="Lesotho">Lesotho</option>
                      <option value="Liberia">Liberia</option>
                      <option value="Libyan Arab Jamahiriya">Libyan Arab Jamahiriya</option>
                      <option value="Liechtenstein">Liechtenstein</option>
                      <option value="Lithuania">Lithuania</option>
                      <option value="Luxembourg">Luxembourg</option>
                      <option value="Macao">Macao</option>
                      <option value="Macedonia, The Former Yugoslav Republic of">Macedonia, The Former Yugoslav Republic of</option>
                      <option value="Madagascar">Madagascar</option>
                      <option value="Malawi">Malawi</option>
                      <option value="Malaysia">Malaysia</option>
                      <option value="Maldives">Maldives</option>
                      <option value="Mali">Mali</option>
                      <option value="Malta">Malta</option>
                      <option value="Marshall Islands">Marshall Islands</option>
                      <option value="Martinique">Martinique</option>
                      <option value="Mauritania">Mauritania</option>
                      <option value="Mauritius">Mauritius</option>
                      <option value="Mayotte">Mayotte</option>
                      <option value="Mexico">Mexico</option>
                      <option value="Micronesia, Federated States of">Micronesia, Federated States of</option>
                      <option value="Moldova, Republic of">Moldova, Republic of</option>
                      <option value="Monaco">Monaco</option>
                      <option value="Mongolia">Mongolia</option>
                      <option value="Montenegro">Montenegro</option>
                      <option value="Montserrat">Montserrat</option>
                      <option value="Morocco">Morocco</option>
                      <option value="Mozambique">Mozambique</option>
                      <option value="Myanmar">Myanmar</option>
                      <option value="Namibia">Namibia</option>
                      <option value="Nauru">Nauru</option>
                      <option value="Nepal">Nepal</option>
                      <option value="Netherlands">Netherlands</option>
                      <option value="Netherlands Antilles">Netherlands Antilles</option>
                      <option value="New Caledonia">New Caledonia</option>
                      <option value="New Zealand">New Zealand</option>
                      <option value="Nicaragua">Nicaragua</option>
                      <option value="Niger">Niger</option>
                      <option value="Nigeria">Nigeria</option>
                      <option value="Niue">Niue</option>
                      <option value="Norfolk Island">Norfolk Island</option>
                      <option value="Northern Mariana Islands">Northern Mariana Islands</option>
                      <option value="Norway">Norway</option>
                      <option value="Oman">Oman</option>
                      <option value="Pakistan">Pakistan</option>
                      <option value="Palau">Palau</option>
                      <option value="Palestinian Territory, Occupied">Palestinian Territory, Occupied</option>
                      <option value="Panama">Panama</option>
                      <option value="Papua New Guinea">Papua New Guinea</option>
                      <option value="Paraguay">Paraguay</option>
                      <option value="Peru">Peru</option>
                      <option value="Philippines">Philippines</option>
                      <option value="Pitcairn">Pitcairn</option>
                      <option value="Poland">Poland</option>
                      <option value="Portugal">Portugal</option>
                      <option value="Puerto Rico">Puerto Rico</option>
                      <option value="Qatar">Qatar</option>
                      <option value="Reunion">Reunion</option>
                      <option value="Romania">Romania</option>
                      <option value="Russian Federation">Russian Federation</option>
                      <option value="Rwanda">Rwanda</option>
                      <option value="Saint Helena">Saint Helena</option>
                      <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                      <option value="Saint Lucia">Saint Lucia</option>
                      <option value="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
                      <option value="Saint Vincent and The Grenadines">Saint Vincent and The Grenadines</option>
                      <option value="Samoa">Samoa</option>
                      <option value="San Marino">San Marino</option>
                      <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                      <option value="Saudi Arabia">Saudi Arabia</option>
                      <option value="Senegal">Senegal</option>
                      <option value="Serbia">Serbia</option>
                      <option value="Seychelles">Seychelles</option>
                      <option value="Sierra Leone">Sierra Leone</option>
                      <option value="Singapore">Singapore</option>
                      <option value="Slovakia">Slovakia</option>
                      <option value="Slovenia">Slovenia</option>
                      <option value="Solomon Islands">Solomon Islands</option>
                      <option value="Somalia">Somalia</option>
                      <option value="South Africa">South Africa</option>
                      <option value="South Georgia and The South Sandwich Islands">South Georgia and The South Sandwich Islands</option>
                      <option value="South Sudan">South Sudan</option>
                      <option value="Spain">Spain</option>
                      <option value="Sri Lanka">Sri Lanka</option>
                      <option value="Sudan">Sudan</option>
                      <option value="Suriname">Suriname</option>
                      <option value="Svalbard and Jan Mayen">Svalbard and Jan Mayen</option>
                      <option value="Swaziland">Swaziland</option>
                      <option value="Sweden">Sweden</option>
                      <option value="Switzerland">Switzerland</option>
                      <option value="Syrian Arab Republic">Syrian Arab Republic</option>
                      <option value="Taiwan, Republic of China">Taiwan, Republic of China</option>
                      <option value="Tajikistan">Tajikistan</option>
                      <option value="Tanzania, United Republic of">Tanzania, United Republic of</option>
                      <option value="Thailand">Thailand</option>
                      <option value="Timor-leste">Timor-leste</option>
                      <option value="Togo">Togo</option>
                      <option value="Tokelau">Tokelau</option>
                      <option value="Tonga">Tonga</option>
                      <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                      <option value="Tunisia">Tunisia</option>
                      <option value="Turkey">Turkey</option>
                      <option value="Turkmenistan">Turkmenistan</option>
                      <option value="Turks and Caicos Islands">Turks and Caicos Islands</option>
                      <option value="Tuvalu">Tuvalu</option>
                      <option value="Uganda">Uganda</option>
                      <option value="Ukraine">Ukraine</option>
                      <option value="United Arab Emirates">United Arab Emirates</option>
                      <option value="United Kingdom">United Kingdom</option>
                      <option value="United States">United States</option>
                      <option value="United States Minor Outlying Islands">United States Minor Outlying Islands</option>
                      <option value="Uruguay">Uruguay</option>
                      <option value="Uzbekistan">Uzbekistan</option>
                      <option value="Vanuatu">Vanuatu</option>
                      <option value="Venezuela">Venezuela</option>
                      <option value="Viet Nam">Viet Nam</option>
                      <option value="Virgin Islands, British">Virgin Islands, British</option>
                      <option value="Virgin Islands, U.S.">Virgin Islands, U.S.</option>
                      <option value="Wallis and Futuna">Wallis and Futuna</option>
                      <option value="Western Sahara">Western Sahara</option>
                      <option value="Yemen">Yemen</option>
                      <option value="Zambia">Zambia</option>
                      <option value="Zimbabwe">Zimbabwe</option>
                    </select>
                </div>
                </div>
                
                <div class="form-group mt-4">
                  <textarea class="form-control" name="message" rows="3" placeholder="Message" id="exampleFormControlTextarea1" required=""></textarea>
                </div>
               
                <div class="my-4">
          
                </div>
                <div class="text-center"><button type="submit" value="Submit" name="submit">Send Message</button></div>
              </form>
            </div>
        </div>
    </div>
 </section>
 <!-- form section -->

<!-- Our location -->

<section class="map" id="map">
   <div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto text-center mb-5">
            <p class="top-tag">Client</p>
            <h3 class="fw-bold">Our Offices Location</h3>
            <p>Discover powerful features designed to elevate your business operations to the next level of excellence.</p>
       </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="map-1">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1751.4067191828797!2d77.3540338!3d28.605373099999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce58b15dd460d%3A0x9b393333f2fa3ae1!2sTHERAKids%20Noida%20Child%20Development%20Center!5e0!3m2!1sen!2sin!4v1755269629693!5m2!1sen!2sin" width="550" height="350" style="border:0; border-radius: 20px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

              <p class="h4 my-4 fw-bold">THERAKids Noida Center</p>
              <p><span><i class="fa-solid fa-location-dot me-2"></i></span> Sector 62, Noida, Uttar Pradesh 201309</p>
              <p><span><i class="fa-solid fa-phone me-2"></i></span> +91 93135 13313</p>
              <p><span><i class="fa-solid fa-envelope me-2"></i></span> noida@therakids.com</p>
              <p><span><i class="fa-solid fa-clock me-2"></i></span> 9:00 AM - 8:00 PM (Mon-Sat)</p>
            </div>
        </div>
        <div class="col-md-6">
          <div class="map-2">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3502.9931708039967!2d77.43331667375098!3d28.599981685561332!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cef6f6e138393%3A0xd0ab17dff19b75ac!2sTHERAKids%20Noida%20GNW%20-%20Child%20Development%20Center!5e0!3m2!1sen!2sin!4v1755269683158!5m2!1sen!2sin" width="550" height="350" style="border:0; border-radius: 20px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
             <p class="h4 my-4 fw-bold">THERAKids Greater Noida West Center</p>
              <p><span><i class="fa-solid fa-location-dot me-2"></i></span> Gaur City, Greater Noida West, Uttar Pradesh 201318</p>
              <p><span><i class="fa-solid fa-phone me-2"></i></span> +91 93135 13313</p>
              <p><span><i class="fa-solid fa-envelope me-2"></i></span> noida@therakids.com</p>
              <p><span><i class="fa-solid fa-clock me-2"></i></span> 9:00 AM - 8:00 PM (Mon-Sat)</p>
          </div>
        </div>
    </div>
   </div>
</section>

<!-- Our location -->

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
                    <img src="dit/img/client-1.webp" width="177" height="73" alt=" cleint">
                 </div>
              </div>
              <div class="col">
                 <div class="client-content">
                    <img src="dit/img/client-2.webp" width="177" height="73" alt=" cleint">
                 </div>
              </div>
              <div class="col">
                 <div class="client-content">
                    <img src="dit/img/client-3.webp" width="177" height="73" alt=" cleint">
                 </div>
              </div>
              <div class="col">
                 <div class="client-content">
                    <img src="dit/img/client-1.webp" width="177" height="73" alt=" cleint">
                 </div>
              </div>
              <div class="col">
                 <div class="client-content">
                    <img src="dit/img/client-2.webp" width="177" height="73" alt=" cleint">
                 </div>
              </div>
              <div class="col">
                 <div class="client-content">
                    <img src="dit/img/client-3.webp" width="177" height="73" alt=" cleint">
                 </div>
              </div>
              <div class="col">
                 <div class="client-content">
                    <img src="dit/img/client-1.webp" width="177" height="73" alt=" cleint">
                 </div>
              </div>
              <div class="col">
                 <div class="client-content">
                    <img src="dit/img/client-2.webp" width="177" height="73" alt=" cleint">
                 </div>
              </div>
              <div class="col">
                 <div class="client-content">
                    <img src="dit/img/client-3.webp" width="177" height="73" alt=" cleint">
                 </div>
              </div>
              <div class="col">
                 <div class="client-content">
                    <img src="dit/img/client-1.webp" width="177" height="73" alt=" cleint">
                 </div>
              </div>
             
           </div>
          </div>
      </section>
 <!-- client section -->

<?php get_footer(); ?>
<!-- header -->
<!-- 
 <div id="footer-file"></div>


     <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

   <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    
    <script>
         $(function(){
            $("#header-file").load("dit/inc/header.html");
            $("#footer-file").load("dit/inc/footer.html"); 
           });
      </script>
  </body>
</html> -->