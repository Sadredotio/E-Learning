<?php
if(!isset($_SESSION)){ 
    session_start(); 
}

include('../dbConnection.php');
include('./adminInclude/header.php');

// Check if admin is logged in
if(!isset($_SESSION['is_admin_login']) || !isset($_SESSION['adminLogEmail'])){
    echo "<script> location.href='../index.php'; </script>";
    exit;
}

$adminEmail = $_SESSION['adminLogEmail'];

// Count total courses
$sql = "SELECT COUNT(*) as total_courses FROM course";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$total_courses = $row['total_courses'];

// Count total students
$sql = "SELECT COUNT(*) as total_students FROM student";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$total_students = $row['total_students'];

// Count total contacts
$sql = "SELECT COUNT(*) as total_contacts FROM contact";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$total_contacts = $row['total_contacts'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compitable" content="ie=edge">

    <title>DASHBOARD</title>
     
    <!-- Bootstrap Css -->
    <link rel="stylesheet" href="../Css/bootstrap.min.css">

    <!-- Font Awesome -->
    <!-- <link rel='stylesheet' href='../Css/all.min.css'> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

     
     <!-- Google Font -->
     <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@700&display=swap" rel="stylesheet">
    <!-- Custom Css -->
    <link rel='stylesheet' href='../Css/adminstyle.css'>

</head>
<body>

        <!-- Top Navbar -->

      <!-- adminheader starts -->
                <?php
               include('./admininclude/adminheader.php');

                ?>

                <!-- header ends -->
                <div class="col-sm-9 mt-5">
                    <div class="row mx-5 text-center">
                        <div class="col-sm-4 mt-5">
                            <div class="card text-white bg-danger mb-3" style="max-width: 18rem;">
                                <div class="card-header">Courses</div>
                                <div class="card-body">
                                    <h4 class="card-title"><?php echo $total_courses; ?></h4>
                                    <a class="btn text-white" href="courses.php">View</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4 mt-5">
                            <div class="card text-white bg-success mb-3" style="max-width: 18rem;">
                                <div class="card-header">Students</div>
                                <div class="card-body">
                                    <h4 class="card-title"><?php echo $total_students; ?></h4>
                                    <a class="btn text-white" href="students.php">View</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4 mt-5">
                            <div class="card text-white bg-info mb-3" style="max-width: 18rem;">
                                <div class="card-header">Contact Queries</div>
                                <div class="card-body">
                                    <h4 class="card-title"><?php echo $total_contacts; ?></h4>
                                    <a class="btn text-white" href="contact.php">View</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mx-5 mt-5 text-center">
                        <!-- Table -->
                         <p class="bg-dark text-white p-2">Course Ordered</p>
                         <?php
                         $sql = "SELECT * FROM courseorder";
                         $result = $conn->query($sql);
                         if($result->num_rows > 0){
                         ?>
                         <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Order ID</th>
                                    <th scope="col">Course ID</th>
                                    <th scope="col">Student Email</th>
                                    <th scope="col">Order Date</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>    
                        </tbody>    
                        <?php while($row = $result->fetch_assoc()){ 
                        echo '<tr>';
                            echo '<th scope="row">'.$row["order_id"].'</th>';
                            echo '<td>'.$row["course_id"].'</td>';
                            echo '<td>'.$row["stu_email"].'</td>';
                            echo '<td>'.$row["order_date"].'</td>';
                            echo '<td>'.$row["amount"].'</td>';
                            echo '<td><form action="" method="POST" class="d-inline"><input type="hidden" name="id" value='.$row["co_id"].'><button type="submit" class="btn btn-secondary" name="delete" value="Delete"><i class="far fa-trash-alt"></i></button></form></td>';
                        echo '</tr>';
                        } ?>
                    </tbody>
                </table>
                <?php } ?>
                    </div>
                </div>
            </div>
         </div>

</div>
</div>


<!-- adminfooter starts -->

<?php
include('./admininclude/adminfooter.php');
?>

<!-- adminfooter ends -->