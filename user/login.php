<?php
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/db.php");
session_start();

if (isset($_POST['email']) && isset($_POST['password'])  ) {
   
    $email = $_POST["email"];
$password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email ='". $email."' AND is_admin = 0 ";
 

$res = mysqli_query($conn, $sql);

if (mysqli_num_rows($res) === 1) {
    $user = mysqli_fetch_array($res);

    // Verify password
    if ($password==$user['password']) {
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['is_admin'] = $user['is_admin'];

        // Redirect to dashboard
        header("Location:http://localhost/airportResevationSystem/user/dashboard.php?LOGIN SUCCESSFUL!!!");
        exit;
    } else {
         header("Location:http://localhost/airportResevationSystem/user/login.php? LOGIN FAIL (Password Issue)!!!!");
    }
}
 else {
   
    header("Location:http://localhost/airportResevationSystem/user/Login.php? User not found!!!!");
}
}
else{
    echo "values are not set";
}
?>






<?php  
if(isset($_GET['x2'])){
?>
<script type="text/javascript">
alert("<?php echo $_GET['x2'];?>");
</script>
<?php
}
?>

<!-- header and nav -->
<?php
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/header.php");

?>


<!----->

<!-- Login Section -->

       <section class="section d-flex align-items-center ">
    <div class="container text-center">
       <br><br>

        <h2>Sign-In !!</h2>
    <center>  
<form method="POST" action="login.php" class="contact-form" action="your-server-endpoint">
    
   
    <div class="form-group">
      <label for="email">Email Address</label>
      <input type="email" name="email" required>
    </div>

    <div class="form-group">
      <label for="phone">Password</label>
      <input type="password" name="password" required>
    </div>

   

    <button type="submit" class="submit-btn">Login</button>
  </form>
</center>

    </div>
</section>
<br>
    <!----->
<!-- Footer -->

<?php
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/footer.php");

?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

