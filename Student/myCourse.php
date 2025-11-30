<?php
if (!isset($_SESSION)) {
    session_start();
}

include_once(__DIR__ . '/../dbConnection.php');
include('./stuInclude/Header.php');

if (isset($_SESSION['is_login'])) {
    $stuEmail = $_SESSION['stuLogMail'];
} else {
    echo "<script> location.href='../index.php'; </script>";
    exit;
}

// Get student's enrolled courses
$sql = "SELECT c.* FROM course c 
        JOIN enrolled_courses ec ON c.course_id = ec.course_id 
        JOIN student s ON ec.stu_id = s.stu_id 
        WHERE s.stu_email = '$stuEmail'";
$result = $conn->query($sql);
?>

<div class="container mt-5">
    <h1 class="text-center">My Courses</h1>
    <div class="row">
        <?php
        if($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                // Fix image path
                $course_image = $row['course_img'];
                if (strpos($course_image, '../') === 0) {
                    $course_image = substr($course_image, 3); // Remove '../'
                } else {
                    $course_image = '../' . $course_image; // Add '../' to make it relative to the current directory
                }
                
                echo '
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="'.$course_image.'" class="card-img-top" alt="Course Image" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title">'.$row['course_name'].'</h5>
                            <p class="card-text">'.$row['course_desc'].'</p>
                        </div>
                        <div class="card-footer">
                            <p class="card-text d-inline">Price: <small><del>&#8377 '.$row['course_original_price'].' </del></small>
                            <span class="font-weight-bold">&#8377 '.$row['course_price'].'</span></p>
                            <a class="btn btn-primary text-white font-weight-bold float-right" href="../CourseDetails.php?course_id='.$row['course_id'].'">View Course</a>
                        </div>
                    </div>
                </div>';
            }
        } else {
            echo '<div class="col-12">
                    <div class="alert alert-info">You have not enrolled in any courses yet.</div>
                  </div>';
        }
        ?>
    </div>
</div>

<!-- Footer -->
<?php
include('./stuInclude/footer.php');
?> 