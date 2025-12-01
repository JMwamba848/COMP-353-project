







<?php
// --- Configuration and Connection (from previous tutorial) ---
define('DB_HOST', 'evc353.encs.concordia.ca');
define('DB_USER', 'evc353_2'); // **CHANGE THIS**
define('DB_PASS', 'megafarm36'); // **CHANGE THIS**
define('DB_NAME', 'evc353_2');      // **CHANGE THIS**

$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
     $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (\PDOException $e) {
     die("ERROR: Could not connect to the database. " . $e->getMessage());
}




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
    <link rel = "stylesheet" href = "css/footer.css">
    <title>Website Navbar</title>
    

</head>
<body>


    <div class="nav-container">
        <nav class="navbar">
            <h1 id="navbar-logo">CopyForward Publishing</h1>

            <div class="menu-toggle" id="mobile-menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>

            <ul class="nav-menu">
        
            <li><a href="index.php" class="nav-links">Home</a></li>
            <li><a href="about.php" class="nav-links">Titles</a></li>
            <li><a href="charities.php" class="nav-links">Charities</a></li>
            <li><a href="login.php" class="nav-links">Login</a></li>
            <li><a href="signup.php" class="nav-links nav-links-btn">Sign Up!</a></li>
            <li><a href="logout.php" class="nav-links">Logout</a></li>
            </ul>
        </nav>
    </div>

    <div class="main">
        <div class="main-container">
            <div class="main-content">
                <h1>Read, share, improve - that's CopyForward</h1>
                <p>CopyForward Publishing provides knowledge for all, support for those who create it.</p>
                <button class="main-btn"><a href="#">Get Sttarted</a></button>
            </div>

            <div class="main-img-container">
                <img src="images/Pic_1.svg" alt="" id="main-img">
            </div>
        </div>
    </div>

    <div class="modal" id="email-modal">
        <div class="modal-content">
            
            <span class="close-btn">&times;</span>

            <div class="modal-content-left">
                <img id = "modal-img" src="images/Pic_2.svg" alt="">
            </div>

            <div class="modal-content-right">

            
                <form action="signup.php" method="post" class="modal-form" id="form">
                     <h1>Get started with us today! Create your account by filling out the information below.</h1>

                     <div class="form-validation">
                        <input type="text" class="modal-input" id="name" name="name" placeholder="Enter your name">
                        <p>Error Message</p>
                     </div>

                     <div class="form-validation">
                        <input type="email" class="modal-input" id="email" name="email" placeholder="Enter your email">
                        <p>Error Message</p>
                    </div>

                     <div class="form-validation">
                        <input type="password" class="modal-input" id="password" name="password" placeholder="Enter your password">
                        <p>Error Message</p>
                    </div>

                     <div class="form-validation">
                        <input type="password" class="modal-input" id="confirm-password" name="confirm-password" placeholder="Confirm your password">
                        <p>Error Message</p>    
                    </div>
                     
                     
                    <button type="submit" class="modal-input-btn">Creater account</button>

                     <span class="modal-input-login">Already have an account? Login <a href="login.php">here</a></span>
                </form>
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

            <!---About us footer-->
            <div class="footer__link--wrapper">
                <div class="footer__link--items">
                    <h2>Contact Us</h2>
                    <a href="#">Contact Us</a>
                    <a href="#">report an issue</a>
                    <a href="#">Help Center</a>
                </div>
            </div>

            <!---About us footer-->
            <div class="footer__link--wrapper">
                <div class="footer__link--items">
                    <h2>Contribution</h2>
                    <a href="#">Join a comittee</a>
                    <a href="#">Submit Research</a>
                    <a href="#">Become a reviewer</a>
                </div>
            </div>

            <!---About us footer-->
            <div class="footer__link--wrapper">
                <div class="footer__link--items">
                    <h2>Social Media</h2>
                    <a href="#">Instagram</a>
                    <a href="#">Youtube</a>
                    <a href="#">X</a>
                </div>
            </div>
        </div>

        <div class="social__media">
            
        </div>
    </div>

    <script src = "js/script.js"></script>
</body>


</html>
