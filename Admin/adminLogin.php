<?php
if(!isset($_SESSION)){
    session_start();
}

include_once('../dbConnection.php');

// If already logged in, redirect to admin dashboard
if(isset($_SESSION['is_admin_login'])){
    if(!isset($_POST['checkLogemail'])) { // Only redirect for non-AJAX requests
        echo "<script> location.href='./adminDashboard.php'; </script>";
        exit;
    }
}

// Handle AJAX Login Request
if(isset($_POST['checkLogemail'])){
    $adminLogEmail = mysqli_real_escape_string($conn, trim($_POST['adminLogEmail']));
    $adminLogPass = mysqli_real_escape_string($conn, trim($_POST['adminLogPass']));

    $sql = "SELECT * FROM admin WHERE admin_email='$adminLogEmail' AND admin_pass='$adminLogPass'";
    $result = $conn->query($sql);

    if($result->num_rows == 1){
        $row = $result->fetch_assoc();
        $_SESSION['is_admin_login'] = true;
        $_SESSION['adminLogEmail'] = $row['admin_email'];
        $_SESSION['admin_name'] = $row['admin_name'];
        echo json_encode(["status" => 1, "message" => "Login Successful"]);
    } else {
        echo json_encode(["status" => 0, "message" => "Invalid Email or Password"]);
    }
    exit;
}

// Handle Direct Form Submission
$msg = '';
if(isset($_POST['login'])){
    $adminLogEmail = mysqli_real_escape_string($conn, trim($_POST['adminLogEmail']));
    $adminLogPass = mysqli_real_escape_string($conn, trim($_POST['adminLogPass']));

    $sql = "SELECT * FROM admin WHERE admin_email='$adminLogEmail' AND admin_pass='$adminLogPass'";
    $result = $conn->query($sql);

    if($result->num_rows == 1){
        $row = $result->fetch_assoc();
        $_SESSION['is_admin_login'] = true;
        $_SESSION['adminLogEmail'] = $row['admin_email'];
        $_SESSION['admin_name'] = $row['admin_name'];
        header("Location: adminDashboard.php");
        exit;
    } else {
        $msg = '<div class="alert alert-danger">Invalid Email or Password!</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/adminstyle.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-center">
                        <h3>Admin Login</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="form-group">
                                <i class="fas fa-envelope"></i>
                                <label for="adminLogEmail">Email</label>
                                <input type="email" class="form-control" id="adminLogEmail" name="adminLogEmail" value="admin@gmail.com" required>
                            </div>
                            <div class="form-group">
                                <i class="fas fa-key"></i>
                                <label for="adminLogPass">Password</label>
                                <input type="password" class="form-control" id="adminLogPass" name="adminLogPass" value="admin123" required>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary" name="login">Login</button>
                            </div>
                            <?php if(!empty($msg)) { echo $msg; } ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery and Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.min.js"></script>
</body>
</html> 