<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - MyPathshala</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="Css/bootstrap.min.css">
    
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="Css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Animate.css for animations -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
</head>
<body>

<?php
if (!isset($_SESSION)) {
    session_start();
}
include('./dbConnection.php');
include('./Main/Header.php');

// Handle form submission
if(isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $comments = mysqli_real_escape_string($conn, $_POST['comments']);

    // Insert into database
    $sql = "INSERT INTO contact (name, email, address, phone, comments) VALUES ('$name', '$email', '$address', '$phone', '$comments')";
    if($conn->query($sql)) {
        $msg = '<div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeIn" role="alert">
                    <i class="fas fa-check-circle me-3 fs-5"></i> Message sent successfully! Redirecting to Google Form...
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';
        echo '<script>
            setTimeout(function() {
                document.getElementById("googleForm").submit();
            }, 2000);
        </script>';
    } else {
        $msg = '<div class="alert alert-danger alert-dismissible fade show animate__animated animate__fadeIn" role="alert">
                    <i class="fas fa-times-circle me-3 fs-5"></i> Error sending message. Please try again.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';
    }
}
?>

<div class="container mt-5 mb-5" style="padding-top: 100px;">
    <h2 class="text-center mb-5 fw-bold">Contact Us</h2>
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg border-0 rounded-4 glass-card">
                <div class="card-body p-4">
                    <?php if(isset($msg)) { echo $msg; } ?>
                    <!-- Hidden Google Form for submission -->
                    <form id="googleForm" action="https://docs.google.com/forms/d/e/1FAIpQLSesdVJaxs60Qht85yszGbLluw9Nw689srCDCDlek6RJV6QPCQ/formResponse" method="POST" target="_blank" style="display:none;">
                        <input type="text" name="entry.2005620554" id="google_name">
                        <input type="email" name="entry.1045781291" id="google_email">
                        <input type="text" name="entry.1065046570" id="google_address">
                        <input type="tel" name="entry.1166974658" id="google_phone">
                        <textarea name="entry.839337160" id="google_comments"></textarea>
                    </form>

                    <!-- Main visible form -->
                    <form method="POST" action="" onsubmit="copyToGoogleForm(event)">
                        <div class="form-group mb-4">
                            <label for="name" class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control custom-input" id="name" name="name" required>
                        </div>
                        <div class="form-group mb-4">
                            <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control custom-input" id="email" name="email" required>
                        </div>
                        <div class="form-group mb-4">
                            <label for="address" class="form-label fw-semibold">Address <span class="text-danger">*</span></label>
                            <input type="text" class="form-control custom-input" id="address" name="address" required>
                        </div>
                        <div class="form-group mb-4">
                            <label for="phone" class="form-label fw-semibold">Phone Number</label>
                            <input type="tel" class="form-control custom-input" id="phone" name="phone">
                        </div>
                        <div class="form-group mb-4">
                            <label for="comments" class="form-label fw-semibold">Comments</label>
                            <textarea class="form-control custom-input" id="comments" name="comments" rows="4"></textarea>
                        </div>
                        <button type="submit" name="submit" class="btn btn-primary btn-gradient w-100 rounded-pill py-2">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Styles -->
<style>
    /* Body Background */
    body {
        font-family: 'Inter', sans-serif;
        background: #87CEEB; /* Light Sky Blue */
    }

    /* Glassmorphism Card */
    .glass-card {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .glass-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    /* Form Inputs */
    .custom-input {
        border: 2px solid rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        padding: 10px;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.5);
    }

    .custom-input:focus {
        border-color: #1e3c72;
        box-shadow: 0 0 8px rgba(30, 60, 114, 0.3);
        background: rgba(255, 255, 255, 0.8);
        outline: none;
    }

    /* Gradient Button */
    .btn-gradient {
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        border: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-gradient:hover {
        background: linear-gradient(135deg, #2a5298, #1e3c72);
        transform: scale(1.05);
        box-shadow: 0 4px 10px rgba(30, 60, 114, 0.3);
    }

    /* Alert Styling */
    .alert {
        border-radius: 10px;
        padding: 15px;
        font-weight: 500;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .alert-success {
        background: linear-gradient(135deg, #28a745, #71e68e);
        color: #1a3c34;
    }

    .alert-danger {
        background: linear-gradient(135deg, #dc3545, #ff7581);
        color: #3a0d12;
    }

    .btn-close {
        filter: invert(0.6);
    }

    /* Typography */
    h2 {
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #1e3c72;
    }

    .form-label {
        color: #495057;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .container {
            padding-top: 80px;
        }

        .card-body {
            padding: 20px;
        }

        .custom-input {
            padding: 8px;
        }

        .btn-gradient {
            padding: 10px;
        }
    }
</style>

<script>
function copyToGoogleForm(event) {
    // Copy values to Google form
    document.getElementById('google_name').value = document.getElementById('name').value;
    document.getElementById('google_email').value = document.getElementById('email').value;
    document.getElementById('google_address').value = document.getElementById('address').value;
    document.getElementById('google_phone').value = document.getElementById('phone').value;
    document.getElementById('google_comments').value = document.getElementById('comments').value;
}
</script>

<!-- Include Footer -->
<?php
include('./Main/Footer.php');
?>

<!-- jQuery and Bootstrap JS -->
<script src="js/jquery.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/all.min.js"></script>

</body>
</html>