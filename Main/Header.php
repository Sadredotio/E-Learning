<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyPathshala</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">
    
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="./Css/style.css">

    <!-- jQuery and Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.min.js"></script>
</head>
<body>

    <!-- Start Navigation -->
    <nav class="navbar navbar-expand-md navbar-dark pl-5 fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">MyPathshala</a>
            <span class="navbar-text">Learn and Implement</span>
            
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Left Side Menu -->
                <ul class="navbar-nav custom-nav pl-5">
                    <li class="nav-item custom-nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item custom-nav-item">
                        <a class="nav-link" href="Courses.php">Courses</a>
                    </li>
                    <li class="nav-item custom-nav-item">
                        <a class="nav-link" href="Payment.php">Payment Status</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#Students-Feedback">Feedback</a>
                    </li>
                </ul>

                <!-- Right Side Login/Register -->
                <ul class="navbar-nav ml-auto">
                    <?php 
                    if (!isset($_SESSION)) {
                        session_start();
                    }
                    if(isset($_SESSION['is_login'])){
                        echo '
                        <li class="nav-item custom-nav-item">
                            <a class="nav-link" href="Student/StudentProfile.php">My Profile</a>
                        </li>
                        <li class="nav-item custom-nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>';
                    } else {
                        echo '
                        <li class="nav-item custom-nav-item">
                            <a class="nav-link" href="#" data-toggle="modal" data-target="#stuLoginModal">Login</a>
                        </li>
                        <li class="nav-item custom-nav-item">
                            <a class="nav-link" href="#" data-toggle="modal" data-target="#stuRegModal">Register</a>
                        </li>';
                    }
                    ?>
                </ul>
            </div>
        </div>
    </nav>
    <!-- End Navigation -->

</body>
</html>
