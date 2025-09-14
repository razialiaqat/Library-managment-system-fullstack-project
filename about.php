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
            <h1 class="sub-heading" style="font-weight: bold; color: white;">About</h1> <!-- Bold and changed text color -->
            <p style="color: white;">Home / <span class="yellow-text">About</span></p> <!-- Changed text color -->
        </div>
    </div>
</section>
<!--search-->

<div class="container-fluid my-5">
    <div class="row justify-content-center ">
        <div class="col-md-4">
        <div class="card">
        <img src="images/m2.avif" class="card-img-top" alt="...">
            <div class="card-body">
            <h2 class="card-title">Mission Statement</h2>
            <p class="card-text">Our library is committed to providing access to knowledge and information, fostering literacy and lifelong learning, and serving as a hub for our community's intellectual and cultural life. We strive to create a welcoming and inclusive environment where all members of our community can explore, discover, and grow Our library is committed to providing access to knowledge and information, fostering literacy and lifelong learning, and serving as a hub for our community's intellectual and cultural life. We strive to create a welcoming and inclusive environment where all.</p>
            </div>
        </div>
        </div>
    
   
        <div class="col-md-4">
        <div class="card">
        <img src="images/h4.avif" class="card-img-top" alt="...">
            <div class="card-body">
            <h2 class="card-title">Library History</h2>
            <p class="card-text">Our library was founded in [year of establishment] with the goal of providing access to knowledge and fostering a culture of learning within our community. Since then, we have grown to become a cornerstone of our community, serving thousands of patrons every year. Over the years, we have achieved several milestones, including [mention important milestones, such as expansion of the library, introduction of new services, etc.]. Our commitment to serving our community remains unwavering, and we look forward to continuing to grow and evolve to meet the needs of our patrons.</p>
            </div>
        </div>
        </div>
        <div class="col-md-4">
        <div class="card">
        <img src="images/s1.avif" class="card-img-top" alt="...">
            <div class="card-body">
            <h2 class="card-title">Library Services</h2>
            <p class="card-text">Our library was founded in [year of establishment] with the goal of providing access to knowledge and fostering a culture of learning within our community. Since then, we have grown to become a cornerstone of our community, serving thousands of patrons every year. Over the years, we have achieved several milestones, including [mention important milestones, such as expansion of the library, introduction of new services, etc.]. Our commitment to serving our community remains unwavering, and we look forward to continuing to grow and evolve to meet the needs of our patrons.</p>
            </div>
        </div>
        </div>
    </div>
</div>



<div class="row text-center mt-5">
  <h1>Library Team</h1>
  </div>

  <div class="container-fluid">
    <div class="row my-5">
    <div class="col-md-4">
        <div class="card">
        <img src="images/s1.avif" class="card-img-top" alt="...">
            <div class="card-body">
            <h5 class="card-title">John Doe</h5>
            <p class="card-text">Librarian</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
        <img src="images/s3.avif" class="card-img-top" alt="...">
            <div class="card-body">
            <h5 class="card-title">John Doe</h5>
            <p class="card-text">Librarian</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
      <div class="card">
      <img src="images/s4.avif" class="card-img-top" alt="...">
      <div class="card-body">
         <h5 class="card-title">Michael Johnson</h5>
        <p class="card-text">Library Technician</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!--contactform-->


<?php
    // Database connection
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "library";

    $conn = new mysqli($servername, $username, $password, $database);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Form submit hone par data insert karna
    $success_message = "";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $address = $_POST["address"];
        $phonenumber = $_POST["phonenumber"];
        $email = $_POST["email"];
      
        $sql = "INSERT INTO contactdetail (address, phonenumber, email)
        VALUES ('$address', '$phonenumber', '$email')";

        if ($conn->query($sql) === TRUE) {
            $success_message = "New record inserted successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
?>
<!--contactform-->
<div class="container-fluid">
    <div class="row">
    <h2 class="text-center ">Contact Information</h2>
   
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <div class="form-group col-lg-8 mx-auto">
            <label for="address">Address:</label>
            <input type="text" class="form-control" id="address" name="address">
        </div>
        <div class="form-group col-lg-8 mx-auto ">
            <label for="phone_number">Phone Number:</label>
            <input type="text" class="form-control" id="phonenumber" name="phonenumber">
        </div>
        <div class="form-group col-lg-8 mx-auto ">
            <label for="email_address">Email Address:</label>
            <input type="email" class="form-control" id="email" name="email">
        </div>
            
        <button type="submit" class="btn  my-3 mx-auto d-block" style="background-color: #6a0dad; color:white">Submit</button>
    </form>

    <?php if (!empty($success_message)): ?>
    <div class="alert alert-success mt-3 col-lg-4 mx-auto text-center" role="alert">
        <?php echo $success_message; ?>
    </div>
    <?php endif; ?>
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
document.addEventListener("DOMContentLoaded", function() {
    var circleButton = document.getElementById('circleButton');
    
    // Add click event listener to the button
    circleButton.addEventListener('click', function() {
        // Scroll to the top of the page smoothly
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
});

</script>
<script src="bootstrap.js"></script>

<script src="all.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>
</html>