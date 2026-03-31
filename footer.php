<footer id="new-footer" class="footer">
      <div class="container">
         <div class="row py-5">
            <div class="col-lg-4">
               <div class="foot-para">
                  <a class="navbar-brand" href="https://www.emailprohelp.com/">
                     <img src="https://www.therakidsnoida.com/resource/thera-kids-logo1.png" alt="logo" width="200px" height="44px" class="img-fluid mb-3">
                  </a>
                  <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quisquam, libero accusantium aliquam quo natus excepturi? Cum exercitationem deleniti impedit aliquam delectus quo quod, natus velit optio.</p>

                  <ul class="pt-3">
                     <li>
                        <a href="https://www.facebook.com/" aria-label="link to facebook"><i class="fa-brands fa-facebook"></i>
                        </a>
                     </li>
                     <li>
                        <a href="#" aria-label="link to twitter"><i class="fa-brands fa-square-twitter"></i></a>
                     </li>
                     <li>
                        <a href="https://www.linkedin.com/" aria-label="link to linkedin"><i class="fa-brands fa-linkedin"></i>
                        </a>
                     </li>
                     <li>
                        <a href="https://www.youtube.com/" aria-label="link to youtube"><i class="fa-brands fa-youtube"></i></a>
                     </li>
                  </ul>
               </div>
            </div>

            <!-- Footer columns (unchanged) -->
            <div class="col-lg-2">
               <div class="footer-column">
                  <p class="foot-head">Resources</p>
                  <ul class="custom-list">
                     <li><a href="#">Home</a></li>
                     <li><a href="#">About</a></li>
                     <li><a href="#">Blog</a></li>
                     
                  </ul>
               </div>
            </div>
            <div class="col-lg-2">
               <div class="footer-column">
                  <p class="foot-head">Useful Link</p>
                  <ul class="custom-list">
                     <li><a href="#">Refund Policy</a></li>
                     <li><a href="#">Privacy Policy</a></li>
                     <li><a href="#">Terms of Use</a></li>
                  </ul>
               </div>
            </div>
            <div class="col-lg-4">
               <div class="f-left">
                  <p><i class="fa-solid fa-location-dot"></i> 173 - ITEHARA, Near Nx-One Society, Greater Noida West, Uttar Pradesh 201306, India</p>
                  <!-- <p><i class="fa-solid fa-location-dot"></i> 2880 Zanker Road, Suite 203, San Jose, CA - 95134, USA</p> -->
                  <p><a href="tel:+91-8130504313"><i class="fa-solid fa-phone"></i> +91 9899338813 </a></p>
                  <p><a href="mailto:sales@cloudxena.com"><i class="fa-solid fa-envelope"></i> contact@therakidsnoida.com</a></p>
                  
               </div>
            </div>
         </div>
      </div>
      <div class="footer-bottom">
         <p class="mb-0  text-center">© Copyright <span id="copyrightOutput">2025</span> Therakids Noida.  All rights reserved.</p>
         <!-- <p class="mb-0">© Copyright 2025 CloudXena. All rights reserved.
         </p> -->
      </div>
   </footer>
     <!--footer-->
 

    
 <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>


    <script>
      // progress bar 
 function animateProgressBar(t){const e=t.getAttribute("data-value"),o=t.querySelector(".progress-bar"),a=t.querySelector(".progress-value");o.style.width=`${e}%`,a.textContent=`${e}%`,t.classList.remove("progress-animate")}function checkScroll(){const t=document.querySelectorAll(".progress-animate");t.forEach(t=>{const e=t.getBoundingClientRect();e.top<=window.innerHeight&&!t.animated&&(t.animated=!0,animateProgressBar(t))})}window.addEventListener("scroll",checkScroll);
// progress bar 
    </script>


   <script>
      $('.owl-carousel').owlCarousel({
         loop: true,
         margin: 10,
         nav: true,
         // autoplay: {
         //    delay: 2500,
         //    disableOnInteraction: false,
         // },
         responsive: {
            0: {
               items: 1
            },
            600: {
               items: 2
            },
            1000: {
               items: 3
            }
         }
      })
    $('.owl-carousel').owlCarousel({
  // your existing settings
  items: 1,
  dots: true,
  onInitialized: addDotLabels,
  onChanged: addDotLabels
});

function addDotLabels(event) {
  $('.owl-dot').each(function(index) {
    $(this).attr('aria-label', 'Go to slide ' + (index + 1));
  });
}
   </script>

   </script>
   
  </body>
</html>