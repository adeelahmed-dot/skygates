<?php
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/auth.php");
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/db.php");

?>



<?php 

$sql=mysqli_query($conn,"select * from users where id='".$_SESSION['user_id']."' ");

$sql1=mysqli_fetch_array($sql);

$sqql=mysqli_query($conn,"select * from bookings where user_id='".$_SESSION['user_id']."'  Limit 3 ");

?>

<!-- header and nav -->
<?php
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/header.php");

?>


<!-- About Section -->
 <section class="section text-center">
  <!--<div class="container">
       <h2>Welcome to your Dashboard</h2>------>


       <!------------------------------------->

<div class="container-fluid" style="border-top:1px groove gainsboro;border-bottom:1px groove gainsboro;margin-bottom:-60px;margin-top:20px;">
  <div class="row">
    
    <!-- Sidebar -->
    <nav class="col-md-2 d-none d-md-block bg-dark sidebar" style="">
      <ul class="nav flex-column text-white p-3">
        <li class="nav-item"><a class="nav-link text-white" href="http://localhost/airportResevationSystem/user/dashboard.php">Dashboard</a></li>
       <!-- <li class="nav-item"><a class="nav-link text-white" href="http://localhost/airportResevationSystem/search.php">Search Flights</a></li>-->
        <li class="nav-item"><a class="nav-link text-white" href="http://localhost/airportResevationSystem/user/myBooking.php">My Bookings</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="http://localhost/airportResevationSystem/bookings/booking.php">Book a Flight</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="http://localhost/airportResevationSystem/user/logout.php">Logout</a></li>
      </ul>
    </nav>


    <!-- Main Content -->
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="min-height: 500px">
      <h2 class="mt-4">Welcome to your Dashboard, <?php echo $sql1['name']?> !!!</h2>
      


<div class="card p-3 mb-4"  style="min-height: 200px;text-align: left;text-indent: 50px;">
  <!-- Profile Information -->
       <h2>👤 My Profile</h2>
       <h6 style=""></h6>
        <p><strong>Name:</strong> <?php echo $sql1['name']?></p>
        <p><strong>Email:</strong><?php echo $sql1['email']?></p>
        <p><strong>Phone:</strong> +<?php echo $sql1['phone']?></p>
        <p><strong>Passport:</strong> <?php echo $sql1['passport']?></p>
</div>
<div class="card p-3 mb-4"  style="min-height: 200px;text-align: left;text-indent: 50px;">
         <h2>📆 My Travel Calendar</h2>
  <h6 style="text-indent: 150px;">Your next 3 flights:</h6>
  <ul style="list-style-type: none">
    <?php  while($sqql1=mysqli_fetch_array($sqql)){ 
              $sqqql=mysqli_query($conn,"select * from flights where id='".$sqql1['flight_id']."' ");
              $sqqql1=mysqli_fetch_array($sqqql);
              ?>
    <li><?php echo $sqql1['booking_time']; ?> – <strong> <?php echo $sqqql1['flight_number']; ?></strong> – <?php echo $sqqql1['origin']; ?> to <?php echo $sqqql1['destination']; ?></li>


    <?php   }?>
  </ul>
  <!--<button class="calendar-export-btn">Export to Google Calendar</button>-->
     <!-- <h2>📂 Travel Documents</h2>
  <ul>
    <li><a href="#" download>Passport Copy.pdf</a></li>
    <li><a href="#" download>Visa Document.pdf</a></li>
    <li><a href="#" download>Travel Insurance.pdf</a></li>
  </ul>--->

      </div>

      <!-- Flight Search -->
 <!--<div class="card p-3 mb-4">
        <h5>Search Bookings</h5>
          <form class="row g-3">
          <div class="col-md-4"><input type="text" class="form-control" placeholder="From"></div>
          <div class="col-md-4"><input type="text" class="form-control" placeholder="To"></div>
          <div class="col-md-4"><input type="date" class="form-control"></div>
          <div class="col-md-12"><button class="btn btn-primary">Search</button></div>
        </form>
      </div>--> <!----end-->


      
     
    </main>
  </div>
</div>

       <!--------------------------------->
       <!---- <p class="lead mt-3">
        
<a href='http://localhost/airportResevationSystem/search.php'>Search Flights</a>
<a href='http://localhost/airportResevationSystem/bookings/history.php'>View My Bookings</a>
<a href='http://localhost/airportResevationSystem/user/logout.php'>Logout</a>

        </p>
    </div>----->
</section>

<!-- Footer -->

<?php
include($_SERVER['DOCUMENT_ROOT']."/airportResevationSystem/includes/footer.php");

?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
