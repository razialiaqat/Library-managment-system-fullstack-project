<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Library managment system</title>
  <link rel="icon" type="image"  href="images/logo.PNG">
  <link rel="stylesheet" href="bootstrap.css">
  <link rel="stylesheet" href="all.css">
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
            <h1 class="sub-heading" style="font-weight: bold; color: white;">Catalog</h1> <!-- Bold and changed text color -->
            <p style="color: white;">Home / <span class="yellow-text">Catalog</span></p> <!-- Changed text color -->
        </div>
    </div>
</section>
<!--cotagoriy-->
<div class="container mt-5">
<div class="row text-center my-5">
    <h2>Browse Categories</h2>
</div>
    <div class="row  text-start my-5">
        <div class="col-md-3">
            <img src="images/p15.avif" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title my-3">Fiction</h5>
                    <p class="card-text pb-2">Explore our collection of fictional works.</p>
                    <a href="#" class="btn" style="background-color: #6a0dad; color:white">View Books</a>
                </div>
            
        </div>
        <div class="col-md-3">
            <img src="images/p16.avif" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title my-3">Non-Fiction</h5>
                    <p class="card-text pb-2 ">Discover our non-fictional <br>literature.</p>
                    
                    <a href="#" class="btn" style="background-color: #6a0dad; color:white">View Books</a>
                </div>
    
        </div>
        <div class="col-md-3">
            <img src="images/p17.avif" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title my-3">Mystery</h5>
                    <p class="card-text pb-2">Unravel the mysteries with our collection.</p>
                    <a href="#" class="btn" style="background-color: #6a0dad; color:white">View Books</a>
                </div>
            </div>
        <div class="col-md-3">
            <img src="images/p21.avif" class="card-img-top" alt="...">
            <div class="card-body">
                    <h5 class="card-title my-3">Romance</h5>
                    <p class="card-text pb-2">Indulge in romantic <br>  tales.</p>
                    <a href="#" class="btn" style="background-color: #6a0dad; color:white">View Books</a>
                </div>
            </div>
        
        </div>
    </div>
</div>

<div class="container">
  <h1 class="mt-5 mb-4">Book Listings</h1>
  
  <div class="row  text-start my-5">
    <div class="col-md-4">
      
        <img src="images/p20.avif" class="img-fluid" alt="Book 1">
        <h4 class="mt-3">Book Title :Forums</h4>
        <p>Author: William Faulkne</p>
        <p>Description:  part of your book's metadata</p>
        <a href="#" class="btn" style="background-color: #6a0dad; color:white">More Info</a>
      
    </div>
    
    <div class="col-md-4">
      
        <img src="images/p21.avif" class="img-fluid" alt="Book 2">
        <h4 class="mt-3">Book Title: Reddit</h4>
        <p>Author: Robert Frost</p>
        <p>Description:  part of your book's metadata.</p>
        <a href="#" class="btn" style="background-color: #6a0dad; color:white">More Info</a>
     
    </div>
    
    <div class="col-md-4">
      
        <img src="images/p6.avif" class="img-fluid" alt="Book 3">
        <h4 class="mt-3">Book Title:Quora</h4>
        <p>Author: Mak Twain</p>
        <p>Description:  part of your book's metadata.</p>
        <a href="#" class="btn" style="background-color: #6a0dad; color:white">More Info</a>
      </div>
    
  </div>
  
</div>
<div class="container mt-5">
    <div class="row my-5">
    <div class="col-md-8">
    <img src="images/l2.avif" class="img-fluid" alt="Book 1" style="'width: 300px; height: 300px;"> <!-- Adjust the max-height value as needed -->
</div>
        <div class="col-md-4 mt-5 d-flex flex-column">
            <div class="mx-auto  text-start my-5 mx-5"> <!-- Aligns text to the bottom -->
                <h2>Book Title: Quora</h2>
                <p><strong>Author:</strong> Author Name Mak Twain</p>
                <p><strong>Description:</strong> Detailed description of Book 1.</p>
                <p><strong>ISBN:</strong> 1234567890</p>
                <p><strong>Publication Date:</strong> January 1, 2020</p>
            </div>
            <a href="#" class="btn  mt-3" style="background-color: #6a0dad; color:white">Back to Listings</a> <!-- Aligns to the bottom -->
        </div>
    </div>
</div>



    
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