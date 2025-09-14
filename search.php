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
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
    <a class="navbar-brand" href="#">
            <img src="images/logo.PNG" class="img" alt="">
            
            <span class="navbar-text" style="color: #333; font-size: 20px; font-weight:bold">The Librarian</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php if(basename($_SERVER['PHP_SELF']) == 'about.php') echo 'active'; ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php if(basename($_SERVER['PHP_SELF']) == 'about.php') echo 'active'; ?>" href="about.php">Catalog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php if(basename($_SERVER['PHP_SELF']) == 'course.php') echo 'active'; ?>" href="course.php">Search</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php if(basename($_SERVER['PHP_SELF']) == 'student.php') echo 'active'; ?>" href="student.php">Borrow/Return</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php if(basename($_SERVER['PHP_SELF']) == 'about.php') echo 'active'; ?>" href="about.php">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php if(basename($_SERVER['PHP_SELF']) == 'contact.php') echo 'active'; ?>" href="contact.php">Contact us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php if(basename($_SERVER['PHP_SELF']) == 'contact.php') echo 'active'; ?>" href="contact.php">User Login/Register</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="sub-menubar">
<div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="sub-heading">Catalog</h1>
                <p>Home / <span class="yellow-text">Catalog</span></p>
            </div>

        </div>
</section>
<!--search-->

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <form action="search_results.php" method="get">
        <div class="input-group">
          <input type="text" class="form-control" name="query" placeholder="Search for books or resources">
          <div class="input-group-append">
            <button class="btn btn-primary" type="submit">Search</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<?php
// Check if query parameter is set
if(isset($_GET['query'])) {
    // Get search query
    $search_query = $_GET['query'];

    // Here you can perform search operations, such as querying a database
    // Example: Search for books in database
    // Example code: $results = mysqli_query($connection, "SELECT * FROM books WHERE title LIKE '%$search_query%'");
    
    // Dummy results for demonstration
    $results = array(
        "Book 1",
        "Book 2",
        "Book 3"
    );

    // Display search results
    if(count($results) > 0) {
        echo "<h2>Search Results:</h2>";
        echo "<ul>";
        foreach($results as $result) {
            echo "<li>$result</li>";
        }
        echo "</ul>";
    } else {
        echo "No results found.";
    }
}
?>
<!--return book-->

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <h2>Return Book</h2>
      <form action="return_process.php" method="post">
        <div class="form-group">
          <label for="libraryCardNumber">Library Card Number</label>
          <input type="text" class="form-control" id="libraryCardNumber" name="libraryCardNumber" required>
        </div>
        <div class="form-group">
          <label for="bookID">Book ID</label>
          <input type="text" class="form-control" id="bookID" name="bookID" required>
        </div>
        <button type="submit" class="btn btn-primary my-3">Return Book</button>
      </form>
    </div>
  </div>
</div>
<?php
// Connect to database or include necessary files for processing return transaction

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $libraryCardNumber = $_POST["libraryCardNumber"];
    $bookID = $_POST["bookID"];
    
    // Validate form data (you can add more validation as needed)
    if (empty($libraryCardNumber) || empty($bookID)) {
        // Handle empty fields
        echo "Please fill all required fields.";
    } else {
        // Process return transaction (write your logic here, like updating database)
        // Example: Update database to mark book as returned
        // Example code: mysqli_query($connection, "UPDATE books SET status='available' WHERE id='$bookID'");
        
        // Display success message
        echo "Book returned successfully!";
    }
}
?>


<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  


  

</body>
</html>

/html/body/div[1]/main/section[3]/div/ul