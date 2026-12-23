<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Design & Development Services | SKCINFOTECH </title>
    <meta name="description" content="SKCINFOTECH offers innovative, responsive, and user-friendly website design and development services to help your business grow online.">
    <meta name="keywords" content="website design, web development, responsive websites, SKCINFOTECH, business websites, user-friendly, innovative web solutions, Kolkata web design">
    <meta name="author" content="SKCINFOTECH">
    <link rel="icon" type="image/x-icon" href="images/logo.png">

    <!------------bootstrap-css---------------------->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!------------------main-css------------------------->
    <link href="css/responsive.css" rel="stylesheet">
    <link href="css/style.css"  rel="stylesheet">

    <!--------------------------fonts----------------------------->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css " rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400..800&display=swap" rel="stylesheet">
   
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <!---------------------------owl------------------------------->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!------------------custom-css-for-updated-sections------------------------->
    <style>
        /* Why Choose Us Section */
        .why {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 60px 0;
            border-radius: 15px;
            margin: 60px 0;
        }
        
        .app-box {
            background: #ffffff;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .app-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }
        .app-box img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            transition: transform 0.3s ease;
        }
        .app-box:hover img {
            transform: scale(1.2);
        }
        .app-lines h4 {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--hdcolor);
            margin-bottom: 10px;
        }
        .app-lines p {
            color: #555;
            line-height: 1.6;
        }

        /* Website Gallery Section */
        .owl-carousel .item {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
        }
        .owl-carousel .item img {
            width: 100%;
            height: auto;
            transition: transform 0.3s ease;
        }
        .owl-carousel .item:hover img {
            transform: scale(1.1);
        }
        .owl-carousel .item .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .owl-carousel .item:hover .overlay {
            opacity: 1;
        }
        .owl-carousel .item .overlay span {
            color: #fff;
            font-size: 1.5rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .web .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .web img:hover .overlay {
            opacity: 1;
        }
        .web img.overlay span {
            color: #fff;
            font-size: 1.5rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
  
   <!----------------top-nav------------------->  
   <section class="top">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 col-md-12 col-sm-12">
          <div class="top_rt">
            <a href=""><i class="fa-solid fa-phone"></i> +91 9830048230 / +91 9674635687</a>
          </div>
        </div>
        <div class="col-lg-6 col-md-12 col-sm-12">
          <div class="top_lft">
            <a href=""><i class="fa-solid fa-envelope"></i> info@skcinfotech.in / support@skcinfotech.in</a>
          </div>
        </div>
      </div>
    </div>
  </section>
    <!----------------nav--------------------------->
  <section>
      <nav class="navbar navbar-expand-xl p-0">
        <div class="container">
          <a class="navbar-brand" href="index.php"><img src="images/logo.gif" alt="image"></a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav ms-auto my-nav">              
              <li class="nav-item">
                <a class="nav-link" href="index.php">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="about.php">About</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="app.php">Apps</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="software.php">Software</a>
              </li>
              <li class="nav-item">
                <a class="nav-link active" href="website.php">websites</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="client.php">clients</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="career.php">Career</a>
              </li>
              <li class="nav-item" class="mybtn">
                <a class="nav-link" href="contact.php">Contact</a>
              </li>
              <!--li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Dropdown link
                </a>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="#">Action</a></li>
                  <li><a class="dropdown-item" href="#">Another action</a></li>
                  <li><a class="dropdown-item" href="#">Something else here</a></li>
                </ul>
              </li--->
            </ul>
          </div>
        </div>
      </nav>
    </section>
  <!-------------------banner----------------------->  
  <section class="small_banner">
    <img src="images/banner/web-ban.png" alt="img" class="img-fluid">
    <div class="container">
        <div class="row">
           <div class="col-lg-6 col-md-12 col-sm-12">
            <div class="small-items">   
              <h3>One-Stop Solution For All Your Business Needs</h3>          
              <h1>Crafting Responsive and Intuitive Web Experiences</h1>   
              <div class="links">
                <a href="index.php">Home /&nbsp;</a>
                <a href="about.php">Websites</a>
              </div>            
            </div>
           </div>
        </div>
    </div>
  </section> 
  <!-----------------software--------------------->
  <section class="mt-5">
    <div class="container">
      <div class="row mt-5">
        <div class="col-lg-12 col-md-12 col-sm-12">
          <div class="app-details mb-5">
            <h4>About Our Website</h4>
            <h1>Designs That Deliver Beauty, Function, and Flexibility</h1>
            <p class="para1">We blend innovation with design precision, ensuring your website not only looks stunning but also functions seamlessly across all platforms.</p>
            <p class="para1">Our Web Design services are meticulously crafted to create visually stunning and user-friendly digital experiences. We understand that a well-designed website is more than just aesthetics; it’s about creating an intuitive journey for your users. By blending creativity with the latest design trends and technologies, we ensure that your online presence not only captivates your audience but also drives meaningful engagement and conversions.</p>            
          </div>
        </div>
        <div class="col-lg-6 col-md-12 col-sm-12">
          <div class="web">
            <img src="images/web-page/side1.png" alt="image">
           
          </div>                
        </div>
        <div class="col-lg-6 col-md-12 col-sm-12">
          <div class="web">
            <img src="images/web-page/side2.png" alt="image">
            
          </div>                
        </div>
      </div>
    </div>
  </section>   
  <!-----------------------software-gallery------------------------>
  <section class="mt-5">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12">
          <div class="app-details">
            <h4 class="text-center">SCREENSHOTS</h4>
            <h1 class="text-center">WEBSITES</h1>
            <div class="row mt-5 mb-5">
              <div class="owl-carousel owl-theme" id="webowl">
                <div class="item">
                  <img src="images/web-page/ecom.png" alt="img">
                  <div class="overlay"><span>E-Commerce</span></div>
                </div>
                <div class="item">
                  <img src="images/web-page/cargo.png" alt="img">
                  <div class="overlay"><span>Cargo</span></div>
                </div>
                <div class="item">
                  <img src="images/web-page/education.png" alt="img">
                  <div class="overlay"><span>Education</span></div>
                </div>
                <div class="item">
                  <img src="images/web-page/finance.png" alt="img">
                  <div class="overlay"><span>Finance</span></div>
                </div>
                <div class="item">
                  <img src="images/web-page/travel.png" alt="img">
                  <div class="overlay"><span>Travel</span></div>
                </div>
                <div class="item">
                  <img src="images/web-page/real.png" alt="img">
                  <div class="overlay"><span>Real Estate</span></div>
                </div>
                <div class="item">
                  <img src="images/web-page/industry.png" alt="img">
                  <div class="overlay"><span>Industry</span></div>
                </div>
                <div class="item">
                  <img src="images/web-page/human.png" alt="img">
                  <div class="overlay"><span>Job Portal</span></div>
                </div>
                <div class="item">
                  <img src="images/web-page/Engineer.png" alt="img">
                  <div class="overlay"><span>Engineering</span></div>
                </div>
                <div class="item">
                  <img src="images/web-page/chess.png" alt="img">
                  <div class="overlay"><span>Chess Academy</span></div>
                </div>
                <div class="item">
                  <img src="images/web-page/ngo.png" alt="img">
                  <div class="overlay"><span>NGO</span></div>
                </div>
                <div class="item">
                  <img src="images/web-page/health.png" alt="img">
                  <div class="overlay"><span>Healthcare</span></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>  
   <!------------------web-services--------------------->
  <section class="websit pt-5 pb-5 mt-5">
    <div class="container">
      <h3 class="text-center" style="color: #fff;">Why Choose Us?</h3>
      <h1 class="text-center" style="color: #fff;">Our Website Features</h1>
      <div class="row justify-content-center mt-5">
        <div class="col-lg-6 col-md-6 col-sm-12">
          <div class="app-box">
            <img src="images/icons/app1.png" alt="img">            
            <div class="app-lines">
              <h4>Marketing-Focused</h4>
              <p class="para1">A beautiful website isn’t enough—it must work beautifully too. We design responsive, brand-aligned websites that deliver seamless user experiences and help convert visitors into customers.</p>              
            </div>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12">
          <div class="app-box">
            <img src="images/icons/app2.png" alt="img">            
            <div class="app-lines">
              <h4>Creative & Engaging</h4>
              <p class="para1">From mobile to desktop, our designs adapt beautifully across devices. We build user-friendly interfaces that reflect your brand's essence, blending aesthetics with performance to help you stand out in the digital crowd.</p>              
            </div>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12">
          <div class="app-box">
            <img src="images/icons/app3.png" alt="img">           
            <div class="app-lines">
              <h4>Concise & Impactful</h4>
              <p class="para1">We design responsive, user-centric websites that align with your brand’s vision. Our goal: to create interfaces that are attractive, intuitive, and accessible—helping you shine in a competitive online space.</p>              
            </div>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12">
          <div class="app-box">
            <img src="images/icons/app3.png" alt="img">           
            <div class="app-lines">
              <h4>Professional & Clear</h4>
              <p class="para1">We craft responsive designs that seamlessly adjust to all devices, coupled with intuitive user interfaces tailored to your brand's specific goals. Our focus is on creating digital experiences that are visually compelling, highly functional, and accessible to all.</p>              
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
    <!----------------------footer----------------------->
    <section class="media">
      <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-12">
                <img src="images/logo.gif" width="350px" alt="Company Logo" class="logo-img">
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
              <div class="footer-quick-links">
                  <h4 class="footer-title">Quick Links</h4>
                  <div class="row">
                    <div class="col-6">
                      <ul>
                        <li><a href="index.php" class="footer-link"><i class="fas fa-angle-double-right"></i> Home</a></li>
                        <li><a href="about.php" class="footer-link"><i class="fas fa-angle-double-right"></i> About</a></li>
                        <li><a href="app.php" class="footer-link"><i class="fas fa-angle-double-right"></i> Apps</a></li>
                        <li><a href="software.php" class="footer-link"><i class="fas fa-angle-double-right"></i> Software</a></li>
                      </ul>
                    </div>
                    <div class="col-6">
                      <ul>
                        <li><a href="website.php" class="footer-link"><i class="fas fa-angle-double-right"></i> Websites</a></li>
                        <li><a href="client.php" class="footer-link"><i class="fas fa-angle-double-right"></i> Clients</a></li>
                        <li><a href="career.php" class="footer-link"><i class="fas fa-angle-double-right"></i> Career</a></li>
                        <li><a href="contact.php" class="footer-link"><i class="fas fa-angle-double-right"></i> Contact</a></li>
                      </ul>
                    </div>

                  </div>
              </div>
            </div>


            <div class="col-lg-4 col-md-6 col-sm-12 footer-contact">
              <div class="contact-item">
                <span class="footer-contact__title">Address</span>
                <div class="contact-content">
                  <i class="fas fa-map-marker-alt"></i>
                  <a href="https://maps.google.com/?q=21/4,+K.B.Basu+Road,+Barasat,+Kolkata-700124" target="_blank" class="footer-contact__link">21/4, K.B. Basu Road, Barasat, Kolkata-700124, <br> West Bengal, India</a>
                </div>
              </div>
              <div class="contact-item">
                
                <div class="contact-content">
                  <i class="fas fa-phone"></i>
                  <a href="tel:+919830048230" class="footer-contact__link">+91 9830048230</a>
                  <a href="tel:+919674635687" class="footer-contact__link">+91 9674635687</a>
                </div>
              </div>
              <div class="contact-item">
              
                <div class="contact-content">
                  <i class="fas fa-envelope"></i>
                  <a href="mailto:info@skcinfotech.in" class="footer-contact__link">info@skcinfotech.in</a>
                  <a href="mailto:support@skcinfotech.in" class="footer-contact__link">support@skcinfotech.in</a>
                </div>
              </div>
            </div>
        </div>
      </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.js"></script>

    <script> 
     //owl for projects
     $('#webowl').owlCarousel({
        loop: true,
        autoplay: true,
        autoplayTimeout: 1000,
        autoplayHoverPause: true,
        margin: 10,
        nav: true,
        responsive: {
            0: {
                items: 2
            },
            600: {
                items: 3
            },
            1000: {
                items: 3
            }
        }
     });
    </script>   
 
</body>
</html>