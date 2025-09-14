<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Library Managment System</title>
  <link rel="icon" type="image"  href="images/logo.PNG">
  <link rel="stylesheet" href="bootstrap.css">
  <link rel="stylesheet" href="style.css">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>
<body>
<!--navbar-->
<nav class="navbar navbar-expand-lg custom-navbar fixed-top">
  
        <a class="navbar-brand  mx-5" href="#">
            <img src="images/logo.PNG" class="img" alt="The Librarian Logo" style="max-height: 100px;"> <!-- Adjusted logo size -->
            <span class="navbar-text" style="color: #333; font-size: 20px; font-weight:bold">The Librarian</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mx-auto mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'index.php') echo 'active'; ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php if(basename($_SERVER['PHP_SELF']) == 'catalog.php') echo 'active'; ?>" href="catalog.php">Catalog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php if(basename($_SERVER['PHP_SELF']) == 'return.php') echo 'active'; ?>" href="return.php">Return/Borrow</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php if(basename($_SERVER['PHP_SELF']) == 'about.php') echo 'active'; ?>" href="about.php">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php if(basename($_SERVER['PHP_SELF']) == 'contact.php') echo 'active'; ?>" href="contact.php">Contact us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php if(basename($_SERVER['PHP_SELF']) == 'login.php') echo 'active'; ?>" href="login.php">User Login/Register</a>
                </li>
            </ul>
        </div>
    
    </nav>
<!--munubar-->
<section class="sub-menubar mt-5" style="height: 50%; background-color:  #451e72f8; padding-top:70px;"> <!-- Increased height and changed background color -->
    <div class="row mx-5" style="background-color:  #451e72f8;"> <!-- Set background color for the entire row -->
        <div class="col-lg-12">
            <h1 class="sub-heading" style="font-weight: bold; color: white;">Home</h1> <!-- Bold and changed text color -->
            <p style="color: white;">Home / <span class="yellow-text"></span></p> <!-- Changed text color -->
        </div>
    </div>
</section>
<!--welcome-->
<div id="carouselExampleDark" class="carousel carousel-dark slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active" data-bs-interval="10000">
      <img src="images/p1.avif" class="d-block w-100" alt="...">
      <div class="carousel-caption  d-none d-md-block">
      <h1>Welcome to Our Website!</h1>
        <p>We're excited to have you here. Feel free to explore our collection.</p>
        <a href="catalog.php" class="cta-button btn btn-primary">Browse Catalog</a>
      </div>
    </div>
    <div class="carousel-item" data-bs-interval="2000">
      <img src="images/p2.avif" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
      <h1>Welcome to Our Website!</h1>
        <p>We're excited to have you here. Feel free to explore our collection.</p>
        <a href="catalog.php" class="cta-button btn btn-primary">Browse Catalog</a>
      </div>
    </div>
    <div class="carousel-item">
      <img src="images/p3.avif" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
      <h1>Welcome to Our Website!</h1>
        <p>We're excited to have you here. Feel free to explore our collection.</p>
        <a href="catalog.php" class="cta-button btn btn-primary">Browse Catalog</a>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
<!--collection of book-->
<div class="container">
    <h1 class="mb-5 my-5">Popular Books</h1>
    <div class="row">
        <div class="col-md-4">
            
                <img src="images/p17.avif" class="card-img-top img-fluid" alt="Book Cover">
                <div class="card-body text-start"> <!-- Align text to the left -->
                <h5 class="card-title my-3">The Great Gatsby</h5>
                <h6 class="card-subtitle mb-2 my-2 text-muted">F. Scott Fitzgerald</h6>
                <p class="card-text">A timeless classic exploring themes of decadence, idealism, and the American Dream.</p>
</div>
            
        </div>
        <div class="col-md-4">
                
                    <img src="images/p16.avif" class="card-img-top img-fluid" alt="Book Cover">
                <div class="card-body text-start">
                    <h5 class="card-title  my-3">To Kill a Mockingbird</h5>
                    <h6 class="card-subtitle mb-2  my-2 text-muted">Harper Lee</h6>
                    <p class="card-text">An American novel of race relations and moral growth, set in the Deep South.</p>
               
                </div>
        </div>
        <div class="col-md-4">
           
                <img src="images/p15.avif" class="card-img-top img-fluid" alt="Book Cover">
                <div class="card-body text-start"> <!-- Align text to the left -->
                    <h5 class="card-title  my-3">William </h5>
                    <h6 class="card-subtitle mb-2 text-muted  my-2">George Orwell</h6>
                    <p class="card-text">A dystopian novel portraying a totalitarian regime and the struggle for freedom.</p>
                </div>
           
        </div>
    </div>
</div>

    <!--information-->
    <div class="container">
        <h1 class="text-center  my-5 mb-4">Library Information</h1>
        <div class="row  text-start">
            <div class="col-md-6">
                <h2>Operating Hours</h2>
                <p>Monday - Friday: 9:00 AM - 7:00 PM</p>
                <p>Saturday: 10:00 AM - 5:00 PM</p>
                <p>Sunday: Closed</p>
            </div>
            <div class="col-md-6">
                <h2>Contact Details</h2>
                <p>Address: 123 Library Street, City, Country</p>
                <p>Phone: +1234567890</p>
                <p>Email: info@examplelibrary.com</p>
            </div>
        </div>
        <div class="row  mt-4">
            <div class="col-md-6  text-start">
                <h2>Online Resources</h2>
                <ul>
                    <li><a href="https://examplelibrary.com/ebooks">E-Books</a></li>
                    <li><a href="https://examplelibrary.com/databases">Online Databases</a></li>
                    <!-- Add more online resources as needed -->
                </ul>
            </div>
        </div>
    </div>
     <!--testimonial-->
    
    <div class="container">
        <h1 class="text-center mb-4">User Testimonials</h1>
        <div class="row  text-start mb-5">
            <div class="col-md-6">
                <div class="testimonial ">
                    <p>"I love how easy it is to find the books I'm looking for. The library's collection is extensive!"</p>
                    <p><strong>- John Doe</strong></p>
                </div>            
                <div class="testimonial">
                    <p>"The online reservation system is a game-changer for me. I can reserve books from anywhere!"</p>
                    <p><strong>- Jane Smith</strong></p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="testimonial">
                    <p>"The staff is always friendly and helpful. They go above and beyond to assist me with my research."</p>
                    <p><strong>- David Johnson</strong></p>
                </div>
                <div class="testimonial">
                    <p>"I appreciate the inter-library loan service. It's convenient when I can't find a book in the local library."</p>
                    <p><strong>- Emily Brown</strong></p>
                </div>
            </div>
        </div>
    </div>
    <!--googl map-->
<section class="googl map text-center">
<h1>Location</h1>
    <div class="container-fluid">
        
        <div class="row my-5 text-center pb-3">
          <div class="col-lg-12">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d620.8290318702392!2d-0.13728523038174187!3d51.507416032959945!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x487604d6de7f9235%3A0xd281f6460b1bef59!2sThe%20London%20Library!5e0!3m2!1sen!2s!4v1714818840772!5m2!1sen!2s" width="1200" height="550" style="border:2;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
    </div>
</section>
   
   
<!-- Footer -->
<footer class="footer">
<div class="container">
        <div class="row text-start my-5 mb-5">
            <div class="col-md-4">
                <h3>Contact Information</h3>
                <p style="color: white;">Address: 123 Library Street, City, Country</p>
                <p style="color: white;">Phone: +1234567890</p>
                <p style="color: white;">Email: info@examplelibrary.com</p>
            </div>
            <div class="col-md-4 quick-links">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="catalog.php">Catalog</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                    <li><a href="terms.php">Terms of Service</a></li>
                </ul>
            </div>
            <div class="col-md-4 social-media">
                <h3>Social Media</h3>
                <ul>
                    <h2><li><i class="fa-brands fa-facebook" style="color: white;"></i></li>
                    <li><i class="fa-brands fa-twitter" style="color: white;"></i></li>
                     <i class="fa-brands fa-instagram" style="color: white;"></i></h2>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="text-center">
        <p style="color: white;">&copy; 2024 Library Management System | Designed by <a href="https://yourwebsite.com" style="color: white;">Razia Liaqat</a></p>
    </div>
    <button id="circleButton" class="btn btn-circle btn-lg btn-dark" style="position: fixed; bottom: 20px; right: 20px;">
        <i class="fas fa-arrow-up"></i>
    </button>
</footer>
   
<script type="text/javascript">
    // Wait for the document to be fully loaded
    document.addEventListener("DOMContentLoaded", function() {
        // Select the button
        var circleButton = document.getElementById('circleButton');

        // Add click event listener to the button
        circleButton.addEventListener('click', function() {
            // Scroll smoothly to the top of the page
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });
</script>
   
<script src="bootstrap.js"></script>

    <script src="all.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
  </body>
</html>