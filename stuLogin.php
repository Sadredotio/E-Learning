<!-- Header Start -->
<?php
// Only start session if not already started
if (!isset($_SESSION)) {
    session_start();
}

include('./dbConnection.php');
include('./Main/Header.php');

// Clear any existing session data
session_unset();
?>
<!-- Header End -->

<div class="container-fluid bg-dark">
    <div class="row">
        <img src="./images/courses.jpeg" alt="courses" style="height:500px; width:100%; object-fit:cover; box-shadow:10px;" />
    </div>
</div>

<!-- Login Form -->
<div class="container mt-5">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="text-center">Student Login</h4>
                </div>
                <div class="card-body">
                    <form action="" method="POST">
                        <div class="form-group">
                            <label for="stuLogEmail">Email</label>
                            <input type="email" class="form-control" id="stuLogEmail" name="stuLogEmail" required>
                        </div>
                        <div class="form-group">
                            <label for="stuLogPass">Password</label>
                            <input type="password" class="form-control" id="stuLogPass" name="stuLogPass" required>
                        </div>
                        <button type="submit" class="btn btn-primary" name="stuLogBtn">Login</button>
                        <small class="ml-2">Don't have an account? <a href="#" data-toggle="modal" data-target="#stuRegModal">Sign Up</a></small>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
if(isset($_POST['stuLogBtn'])) {
    $stuLogEmail = $_POST['stuLogEmail'];
    $stuLogPass = $_POST['stuLogPass'];
    
    $sql = "SELECT stu_email, stu_pass FROM student WHERE stu_email = '".$stuLogEmail."' AND stu_pass = '".$stuLogPass."'";
    $result = $conn->query($sql);
    
    if($result->num_rows > 0) {
        $_SESSION['is_login'] = true;
        $_SESSION['stuLogMail'] = $stuLogEmail;
        
        // Debug information
        error_log("Login successful for: " . $stuLogEmail);
        error_log("Session variables set: " . print_r($_SESSION, true));
        
        echo "<script> location.href='index.php'; </script>";
    } else {
        echo '<div class="alert alert-danger mt-3" role="alert">Invalid Email or Password</div>';
    }
}
?>

<!-- Footer Start -->
<?php
include('./Main/Footer.php');
?>
<!-- Footer End --> 