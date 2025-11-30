

<!-- Student Registration -->

      <?php
      include('studentRegistration.php');
      ?>
      <div class="modal-footer">
        <span id="successMsg"></span>
      <button type="button" class="btn btn-primary" onClick="addStud()">Register</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
</div>
<!-- End Student Regitration Form -->



<!-- Student Login Form -->
 <!-- Modal -->
<div class="modal fade" id="stuLoginModal" tabindex="-1" aria-labelledby="stuLoginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="stuLoginModalLabel">WELCOME BACK!</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <!-- Student Login Form Start -->

      <form id="stuLoginForm">
  <div class="form-group">
    <i class="fas fa-envelope"></i><label for="stuLogemail" class="pl-2 font-weight-bold">Email</label><input type="email"
    class ="form-control" placeholder="Email" name="stuLogemail" id="stuLogemail" required>
  </div>
  <div class="form-group">
    <i class="fas fa-key"></i><label for="stuLogpass" class="pl-2 font-weight-bold">Password</label><input type="password"
    class ="form-control" placeholder="Password" name="stuLogpass" id="stuLogpass" required>
  </div>
</form>
      </div>
      <div class="modal-footer">
        <small id="statusLogMsg"></small>
      <button type="button" class="btn btn-primary" id="stuLoginBtn" onClick="checkStuLogin()">Login</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
</div>
<!-- End of Student Login Form -->




<!-- Admin Login Modal -->
<div class="modal fade" id="adminLoginModal" tabindex="-1" aria-labelledby="adminLoginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="adminLoginModalLabel">Admin Login</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="adminLoginModalForm">
                    <div class="form-group">
                        <i class="fas fa-envelope"></i>
                        <label for="adminLogEmail">Email</label>
                        <input type="email" class="form-control" id="adminLogEmail" name="adminLogEmail" required>
                        <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
                    </div>
                    <div class="form-group">
                        <i class="fas fa-key"></i>
                        <label for="adminLogPass">Password</label>
                        <input type="password" class="form-control" id="adminLogPass" name="adminLogPass" required>
                    </div>
                </form>
                <div id="adminLoginMsg"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="adminLoginBtn" onclick="checkAdminLogin()">Login</button>
            </div>
        </div>
    </div>
</div>





<!-- Footer -->

<footer style="background-color: #343a40; color: #f1f1f1; padding: 0px;text-align: center; position: fixed; bottom: 0; width: 100%;">
    <p>&copy; <?php echo date("Y"); ?> MyPathshala Pvt Ltd. All rights reserved.  ||
    <?php 
        if(isset($_SESSION['is_admin_login'])){
            echo '<a href="Admin/adminDashboard.php" class="text-white">Admin Dashboard</a>';
        } else {
            echo '<a href="#" class="text-white" data-toggle="modal" data-target="#adminLoginModal">Admin Login</a>';
        }
    ?>
</footer>



<!-- Jquery & Bootstrap Javascript -->
<script src='js/jq.min.js'></script>
<script src='js/popper.min.js'></script>
<script src='js/bootstrap.min.js'></script>

<!-- CDN -->
<!-- CDN -->
<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script> -->

<!-- Font Awesome Js -->
<script src='js/all.min.js'></script>

<!-- Student Ajax -->
<script src='js/Ajaxrequest.js'></script>

<!-- Admin Ajax -->
 <script src='js/adminajaxrequest.js'></script>

<!-- Admin Login Script -->
<script type="text/javascript">
function checkAdminLogin() {
    var adminLogEmail = $("#adminLogEmail").val();
    var adminLogPass = $("#adminLogPass").val();
    
    $.ajax({
        url: "Admin/adminLogin.php",
        method: "POST",
        data: {
            checkLogemail: "checklogmail",
            adminLogEmail: adminLogEmail,
            adminLogPass: adminLogPass
        },
        success: function(data) {
            console.log(data); // Debug log
            try {
                var response = JSON.parse(data);
                if(response.status == 1) {
                    $("#adminLoginMsg").html('<div class="alert alert-success">Login Successful! Redirecting...</div>');
                    setTimeout(function() {
                        window.location.href = "Admin/adminDashboard.php";
                    }, 1000);
                } else {
                    $("#adminLoginMsg").html('<div class="alert alert-danger">Invalid Email or Password!</div>');
                }
            } catch(e) {
                console.error("Error parsing response:", e);
                $("#adminLoginMsg").html('<div class="alert alert-danger">An error occurred. Please try again.</div>');
            }
        },
        error: function(xhr, status, error) {
            console.error("Ajax error:", error);
            $("#adminLoginMsg").html('<div class="alert alert-danger">Connection error. Please try again.</div>');
        }
    });
}

$(document).ready(function() {
    // Allow form submission with Enter key
    $("#adminLoginModalForm").on("keypress", function(e) {
        if(e.which == 13) { // Enter key
            e.preventDefault();
            checkAdminLogin();
        }
    });
});
</script>

<!-- Copyright -->
<!-- <div class="container-fluid bg-dark text-center p-2">
    <small class="text-white">Copyright &copy; 2024 || Designed By MyPathshala || <?php 
        if(isset($_SESSION['is_admin_login'])){
            echo '<a href="Admin/adminDashboard.php" class="text-white">Admin Dashboard</a>';
        } else {
            echo '<a href="#" class="text-white" data-toggle="modal" data-target="#adminLoginModal">Admin Login</a>';
        }
    ?></small>
</div> -->

    
</body>
</html>