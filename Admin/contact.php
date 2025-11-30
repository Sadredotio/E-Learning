<?php
if (!isset($_SESSION)) {
    session_start();
}
include('./adminInclude/header.php');
include('../dbConnection.php');

if (isset($_SESSION['is_admin_login'])) {
    $adminEmail = $_SESSION['adminLogEmail'];
} else {
    echo "<script> location.href='../index.php'; </script>";
}
?>

<div class="container-fluid px-4 py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <div class="card shadow-lg border-0 rounded-4 glass-card">
                <div class="card-header bg-gradient-primary text-white rounded-top-4 d-flex align-items-center justify-content-between p-4">
                    <h4 class="mb-0 d-flex align-items-center">
                        <i class="fas fa-envelope me-3"></i> Contact Form Submissions
                    </h4>
                </div>
                <div class="card-body p-4">
                    <?php
                    $sql = "SELECT * FROM contact ORDER BY submit_date DESC";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                    ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle custom-table">
                                <thead class="bg-light text-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Address</th>
                                        <th>Comments</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $result->fetch_assoc()) { ?>
                                        <tr class="table-row">
                                            <th scope="row"><?php echo $row['contact_id']; ?></th>
                                            <td class="fw-semibold"><?php echo $row['name']; ?></td>
                                            <td>
                                                <a href="mailto:<?php echo $row['email']; ?>" class="text-decoration-none text-primary fw-semibold">
                                                    <?php echo $row['email']; ?>
                                                </a>
                                            </td>
                                            <td><?php echo $row['phone']; ?></td>
                                            <td><?php echo $row['address']; ?></td>
                                            <td>
                                                <div class="text-wrap" style="max-width: 250px;"><?php echo $row['comments']; ?></div>
                                            </td>
                                            <td>
                                                <span class="badge bg-gradient-info text-dark px-3 py-2">
                                                    <?php echo date('d M Y, H:i', strtotime($row['submit_date'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <form action="" method="POST" class="d-inline">
                                                    <input type="hidden" name="id" value="<?php echo $row['contact_id']; ?>">
                                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill delete-btn" name="delete" value="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this submission?')">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php } else { ?>
                        <div class="alert alert-warning d-flex align-items-center animate__animated animate__fadeIn" role="alert">
                            <i class="fas fa-exclamation-triangle me-3 fs-5"></i>
                            No Contact Form Submissions Found!
                        </div>
                    <?php }
                   //delete from the contact
                    if (isset($_REQUEST['delete'])) {
                        $sql = "DELETE FROM contact WHERE contact_id = {$_REQUEST['id']}";
                        if ($conn->query($sql) === TRUE) {
                            echo '<div class="alert alert-success alert-dismissible fade show mt-3 animate__animated animate__fadeIn" role="alert">
                                    <i class="fas fa-check-circle me-3 fs-5"></i> Record deleted successfully!
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                  </div>';
                            echo '<meta http-equiv="refresh" content="2;URL=?" />';
                        } else {
                            echo '<div class="alert alert-danger alert-dismissible fade show mt-3 animate__animated animate__fadeIn" role="alert">
                                    <i class="fas fa-times-circle me-3 fs-5"></i> Unable to delete data.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                  </div>';
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Styles -->
<style>
    /* Glassmorphism Card */
    .glass-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .glass-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    /* Gradient Background */
    .bg-gradient-primary {
        background: linear-gradient(135deg, #2b4c8c, #1a315e);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    /* Add this new style for the page background */
    body {
        background-color: #f0f2f5;
    }

    .container-fluid {
        background-color: #f0f2f5;
    }

    /* Table Styling */
    .custom-table {
        border-collapse: separate;
        border-spacing: 0 10px;
        margin-top: 10px;
    }

    .custom-table th,
    .custom-table td {
        padding: 15px;
        vertical-align: middle;
        border: none;
    }

    .custom-table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.9rem;
        color: #1a315e;
        background-color: #e9ecef;
    }

    .table-row {
        background: #ffffff;
        border-radius: 10px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .table-row:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        background: #ffffff !important;
    }

    /* Badge Styling */
    .badge {
        font-size: 0.9rem;
        font-weight: 500;
        border-radius: 20px;
        padding: 8px 16px;
    }

    /* Button Styling */
    .delete-btn {
        border: 2px solid #dc3545;
        transition: all 0.3s ease;
        padding: 8px 14px;
    }

    .delete-btn:hover {
        background-color: #dc3545;
        color: white;
        transform: scale(1.1);
        box-shadow: 0 4px 10px rgba(220, 53, 69, 0.3);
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

    .alert-warning {
        background: linear-gradient(135deg, #ffc107, #ffe066);
        color: #453508;
    }

    .alert-danger {
        background: linear-gradient(135deg, #dc3545, #ff7581);
        color: #3a0d12;
    }

    .btn-close {
        filter: invert(0.6);
    }

    /* Typography */
    body {
        font-family: 'Inter', sans-serif;
    }

    h4 {
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .custom-table th,
        .custom-table td {
            padding: 10px;
            font-size: 0.85rem;
        }

        .badge {
            font-size: 0.8rem;
            padding: 6px 12px;
        }

        .delete-btn {
            padding: 6px 10px;
        }

        .text-wrap {
            max-width: 150px;
        }
    }
</style>

<!-- Include Animate.css for animations -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<!-- Include Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<?php
include('./adminInclude/adminfooter.php');
?>