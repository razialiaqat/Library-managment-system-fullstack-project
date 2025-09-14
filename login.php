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
            <h1 class="sub-heading" style="font-weight: bold; color: white;">Login</h1> <!-- Bold and changed text color -->
            <p style="color: white;">Home / <span class="yellow-text">Login</span></p> <!-- Changed text color -->
        </div>
    </div>
</section>
<!--login-->
<?php
$servername = "localhost";
$username = "root";
$password = "";
$databasename = "library";

$error = "";

$errorEmail = "";
$errorpassword = "";

$success = "";

$conn = new mysqli($servername, $username, $password, $databasename);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      
        $proceed = true;
       
        $email = $_POST["email"];
        $password = $_POST["password"];
        

        echo "<script>console.log('Debug Objects: ".$email.",".$password.",". "' );</script>";

        
        if ($email == "") {
            $errorEmail = "Email is required";
            $proceed = false;
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorEmail = "Invalid email format";
            $proceed = false;
        } 
        if ($password == "") {
            $errorpassword = "Password is required";
            $proceed = false;
        } 
        
        if($proceed) {
            $query = "INSERT INTO `users` (`email`, `password`) VALUES ('$email', '$password')";
            
            if (mysqli_query($conn, $query)) {
                $success = "Login in successfully";
                //echo "<script>alert('Signed up successfully!');</script>";
            } else {
                $error = "Error: " . $query . "<br>" . mysqli_error($conn);
            }
        }
    }
}
?>

<section class="form">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
             <h1 class="text my-5"> Library Management System Login</h1>
                <p class="paragraph-1">Welcome to the Library Management System login portal. Access your account by entering your username and password in the designated fields below. Ensure secure access by verifying your credentials, and don't forget to check the "Remember Me" option for quick login next time. If you encounter any issues or need assistance, please click on the "Forgot Password?" link for further instructions. Thank you for choosing our system to manage your library resources efficiently.</p>
            </div>
        </div>
        <div class="row justify-content-center text-start">
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        
            <div class="col-lg-4 mx-auto">
            <div class="mb-3">
                    <label for="exampleInputemail" class="form-label">Email</label>
                    <input type="email" class="form-control" id="exampleInputemail" aria-describedby="emailHelp" name="email" value="<?php if(isset($_POST['email'])){echo $_POST['email'];}?>">
                    <?php if ($errorEmail != "") echo "<div class='alert alert-danger mt-3' role='alert'>$errorEmail</div>"; ?>
                </div>
            </div>
            <div class="col-lg-4  mx-auto">
                <div class="mb-3">
                    <label for="exampleInputpassword" class="form-label">Password</label>
                    <input type="text" class="form-control" id="exampleInputpassword" aria-describedby="passwordHelp" name="password" value="<?php if(isset($_POST['password'])){echo $_POST['password'];}?>">
                    <?php if ($errorpassword != "") echo "<div class='alert alert-danger mt-3' role='alert'>$errorpassword</div>"; ?>
                </div>
            </div>
            <div class="col-lg-12 text-center">
                <button type="submit" class="btn  mb-5" style="background-color: #6a0dad; color:white">login in</button>
            </div>
                <?php if ($success != "") echo "<div class='col-lg-4 mx-auto alert alert-success text-center mt-3' role='alert'>$success</div>"; ?>
                <?php if ($error != "") echo "<div class='col-lg-4 mx-auto  alert alert-danger mt-3' role='alert'>$error</div>"; ?>
            </div>
        </form>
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