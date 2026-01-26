<?php
require_once 'database/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    
      <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link rel = "stylesheet" href = "css/styles.css">
    <link rel = "stylesheet" href = "css/content.css">
    <link rel = "stylesheet" href = "css/modal.css">
    <link rel = "stylesheet" href = "css/hero.css">
    <link rel = "stylesheet" href = "css/footer.css">
    <link rel="stylesheet" href="css/service.css">
    <link rel = "stylesheet" href = "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Website</title>

</head>
<body>
    <div class="nav-container">
        <nav class="navbar">
            <h1 id="navbar-logo"><i class="fa-solid fa-book-open-reader"></i>CopyForward Publishing</h1>

            <div class="menu-toggle" id="mobile-menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>

            <ul class="nav-menu">
            
        <li>
            <?php if (isset($_SESSION['member_ID'])): ?>
                <a href="member/member_dashboard.php" class="nav-links">Home</a>
            <?php else: ?>
                <a href="index.php" class="nav-links">Home</a>
            <?php endif; ?>
        </li>

 
            <li><a href="library/titles.php" class="nav-links">Titles</a></li>
            <li><a href="member/member_action/donate/charities.php" class="nav-links">Charities</a></li>
            <li><a href="login/login.php" class="nav-links">Login</a></li>
            <li><a href="login/signup.php" class="nav-links nav-links-btn">Sign Up!</a></li>
           
            </ul>
        </nav>
    </div>

    <!------Home page------>
    <div class="main" id = "home">
        <div class="main-container">
            <div class="main-content">
                <h1>Read, share, improve - that's CopyForward</h1>
                <p>CopyForward Publishing provides knowledge for all, support for those who create it.</p>
                <button class="main-btn" ><a href="login/signup.php">Get Started</a></button>
            </div>

            <div class="main-img-container">
                <img src="Images/Pic_1.svg" alt="" id="main-img">
            </div>
        </div>
    </div>

   
          

        </div>
    </div>


    <!---About Us--->
    <div class="hero" id="about">
        <div class="hero__container">
            <div class="hero__img--container">
                <div class="hero__img--card"><i class="fa-solid fa-swatchbook"></i></div>
            </div>

            <div class="hero__content">
                <h1>Welcome to CopyForward Publishing</h1>
                <h2>Empowering Global Access to Knowledge</h2>
                <p>CFP is a non-profit digital library dedicated to providing open access to texts and scholary works.</p>
                <button class="hero__btn"><a href="#">Explore</a></button>
            </div>
        </div>
    </div>


    <!----Services Section--->
    <div class="services" id="services">
        <h1>Our Services</h1>

        <div class="services__wrapper">
            <div class="services__card">
                <h2>Join Committees</h2>
                <p>Become a voice in our mission</p>
                <button class="service-btn">Get Started</button>
            </div>

            <div class="services__card">
                <h2>Donation</h2>
                <p>Support Knowledge, Share Impact</p>
                <button class="service-btn">Get Started</button>
            </div>

            <div class="services__card">
                <h2>Explore Content</h2>
                <p>Contribute today</p>
                <button class="service-btn">Get Started</button>
            </div>
        </div>
    </div>
    <!---Footer Section---->
    <div class="footer__container">
        <div class="footer__links">

            <!---About us footer-->
            <div class="footer__link--wrapper">
                <div class="footer__link--items">
                    <h2>About Us</h2>
                    <a href="#">How it works</a>
                    <a href="#">Careers</a>
                    <a href="#">Mission & Vision</a>
                    <a href="#">FAQ's</a>
                </div>
            </div>

            <!---Contact us footer-->
            <div class="footer__link--wrapper">
                <div class="footer__link--items">
                    <h2>Contact Us</h2>
                    <a href="#">Contact Us</a>
                    <a href="#">report an issue</a>
                    <a href="#">Help Center</a>
                </div>
            </div>

            <!---contribution footer-->
            <div class="footer__link--wrapper">
                <div class="footer__link--items">
                    <h2>Contribution</h2>
                    <a href="member/member_action/committee/committee.php">Join a comittee</a>
                    <a href="#">Submit Research</a>
                    <a href="#">Become a reviewer</a>
                </div>
            </div>

            <!---Social Media footer-->
            <div class="footer__link--wrapper">
                <div class="footer__link--items">
                    <h2>Social Media</h2>
                    <a href="#">Instagram</a>
                    <a href="#">Youtube</a>
                    <a href="#">X(Twitter)</a>
                </div>
            </div>
        </div>

        <div class="social__media">
            <div class="social__media--wrap">
                <div class="footer__logo">
                    <a href="/" id="footer__logo"><i class="fa-solid fa-book-open-reader"></i>CFP</a>
                </div>

                <p class="website__right">CFP 2025. All rights reserved</p>

                <div class="social__icons">
                    <a href="/" class="social__icon--link" target = "_blank">
                        <i class="fab fa-facebook"></i>
                    </a>

                     <a href="/" class="social__icon--link" target = "_blank">
                        <i class="fab fa-instagram"></i>
                    </a>

                     <a href="/" class="social__icon--link" target = "_blank">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src = "js/script.js"></script>
</body>
</html>
