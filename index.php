<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- <link rel="preload" href="css/bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="css/bootstrap.min.css"></noscript> -->

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">

    <link rel="stylesheet" href="css/bootstrap.min.css">  

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Dosis:wght@200..800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/custom.css">

    <link rel="stylesheet" href="css/style.css">
    
    <link rel="icon" type="image.png" href="../Images/favicon.png">

    <title>Fast Maintenance</title>

    <style>

        .navbar-toggler .custom-gradient {
        background: linear-gradient(45deg, #fd8560, #e0d31c);
        border: none; 
    }
    
    </style>
    
</head>
<body>

    <!--navigation bar-->

  <nav class="navbar navbar-expand-sm navbar-dark pl-3 fixed-top">
   <img src="Images/logo.png" alt="Fast Maintenance Logo" width="135" height="85" class="d-inline-block align-top logo">

    <button type="button" class="navbar-toggler custom-gradient" data-toggle="collapse" data-target="#myMenu">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="myMenu">
        <ul class="navbar-nav pl-5 custom-nav">
            <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
            <li class="nav-item"><a href="#Services" class="nav-link">Services</a></li>
            <li class="nav-item"><a href="#Registration" class="nav-link">Registration</a></li>
            <li class="nav-item"><a href="Requester/RequesterLogin.php" class="nav-link">Login</a></li>
            <li class="nav-item"><a href="#Contact" class="nav-link">Contact Us</a></li>
            <li class="nav-item"><a href="Careers/careers.html" class="nav-link">Careers</a></li>
        </ul>          
    </div>
  </nav>   
  
  <!-- end nav-->




 <!-- jumbotron-->
  <header class="jumbotron back-image" style="background-image: url(Images/Technician2.jpg);">       
    <div class="content mt-2">
        <h1 class="font-weight-bold gradient-text mt-1">Welcome to Fast Maintenance</h1>
        <p class="font-italic"><small>Customer's Satisfaction is our Aim</small></p>
        <a class=" btn btn-success mr-4 btn-spacing" href="Requester/RequesterLogin.php">Login</a>
        <a class=" btn btn-danger mr-4 btn-spacing" href="#Registration">Sign-Up</a>        
    </div> 
  </header>



  
  <!-- <section id="carousel-section">
    <div class="carousel-item back-image" style="background-image: url('Images/Technician2.jpg');">
    </div>
    <div class="carousel-item content">
        <div class="content-wrapper">
            <h1 class="font-weight-bold gradient-text mt-1">Welcome to Fast Maintenance</h1>
            <p class="font-italic"><small>Customer's Satisfaction is our Aim</small></p>
            <a class="btn btn-success mr-4 btn-spacing" href="Requester/RequesterLogin.php">Login</a>
            <a class="btn btn-danger mr-4 btn-spacing" href="#Registration">Sign-Up</a>
        </div>
    </div>
  </section> -->



  <div class="container">
    <div class="jumbotron">
        <h3 class="text-center">About Us</h3><br>
            <p class="margin">Welcome to our <b>Fast Maintenance</b> group, where excellence and reliability have been our hallmarks since 2023. 
              Under the dynamic leadership of CEO <b>Abhichal Kumar Singh</b>, We've developed numerous robust reputation solutions.
              We recognize the vital role of maintaining your property and systems in top condition, and our dedicated team provides the best 
              solutions for your repair needs. Our expertise spans a diverse range of projects, enabling us to manage each task with accuracy and speed.
              Whether you need routine upkeep or urgent repairs, Fast Maintenance is your trusted partner in ensuring everything runs smoothly.            
            </p>        
    </div>
  </div>



 <div class="container-fluid text-center border-bottom" id="Services">    <!-- start service Section  -->
        <h2 class="custom-heading">Our Services</h2>

     <div class="row mt-3">
        <div class="col-sm-3 mb-4">
            <a href="building.html" class="service-icon"><i class="fa-solid fa-screwdriver-wrench fa-5x text-success"></i>
              <h4 class="mt-3 service-text" >Building Maintenance</h4>
              </a>
        </div>

        <div class="col-sm-3 mb-4">
            <a href="All-in-home/home.html" class="service-icon"><i class="fa-solid fa-gears fa-5x text-success"></i>
              <h4 class="mt-3 service-text" >All in Home Maintenance#Repair</h4>
            </a>
        </div>

        <div class="col-sm-3 mb-4">
            <a href="#" class="service-icon"><i class="fa-solid fa-hands-holding-circle fa-5x text-success"></i>
              <h4 class="mt-3 service-text" >Govt. Project Maintenance</h4>
            </a>
        </div>

        <div class="col-sm-3 mb-4">
            <a href="#" class="service-icon"><i class="fa-solid fa-industry fa-5x text-success"></i>
              <h4 class="mt-3 service-text" >Industry&Factory Maintenance</h4>
            </a>
        </div>

        <div class="col-sm-3 mb-4">
            <a href="Electronics/elc.html" class="service-icon"><i class="fa-solid fa-tv fa-5x text-success"></i>
              <h4 class="mt-3 service-text" >Electronics Maintenance</h4>
            </a>
        </div>

        <div class="col-sm-3 mb-4">
            <a href="Solar/solar.html" class="service-icon"><i class="fa-solid fa-solar-panel fa-5x text-success"></i>
              <h4 class="mt-3 service-text" >Solar Power Technology</h4>
            </a>
        </div>

        <div class="col-sm-3 mb-4">
            <a href="IT-Maintenance/it.html" class="service-icon"><i class="fa-solid fa-city fa-5x text-success"></i>
              <h4 class="mt-3 service-text" >IT Maintenance</h4>
            </a>
        </div>
        
        <div class="col-sm-3 mb-4">
            <a href="banquet/banquet.html" class="service-icon"><i class="fa-solid fa-hotel fa-5x text-success"></i>
              <h4 class="mt-3 service-text">Banquet Hall</h4>
            </a>
        </div>

        <div class="col-sm-3 mb-4">
            <a href="Travel/travel.html" class="service-icon"><i class="fa-solid fa-plane-departure fa-5x text-success"></i>
              <h4 class="mt-3 service-text">Tour & Travel</h4>
            </a>
        </div>

  </div>            
 </div>    <!-- end service Section  -->
       
 
 
<!-- start registration form  -->

<?php 
include('UserRegistration.php') 
?>

<!-- End registration form  -->


<!-- start happy customer's -->
<div id="carouselCaptions" class="carousel slide" data-ride="carousel" data-interval="2000">
<ol class="carousel-indicators">
    <li data-target="#carouselCaptions" data-slide-to="0" class="active"></li>
    <li data-target="#carouselCaptions" data-slide-to="1"></li>
    <li data-target="#carouselCaptions" data-slide-to="2"></li>
  </ol>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="Images/Customer_1.png" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <p>Every smile makes you a day younger.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="Images/customer_2(new).jpg" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <p>Your thumbs up can make a world of difference.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="Images/customer_3(new).jpg" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <p>Problems are not stop signs; they are guidelines.</p>
      </div>
    </div>
  </div>
  <a class="carousel-control-prev" href="#carouselCaptions" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true" style="filter: invert(1);"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselCaptions" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true" style="filter: invert(1);"></span>
    <span class="sr-only">Next</span>
  </a>
</div>         <!-- end happy customer's -->

 
<!-- start embed map  -->
<div class="text-center">
    <h1 class="mt-3 mb-3" style="color: black;">Our Location</h1>
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2604.989607825865!2d88.43384514217631!3d22.578668224654383!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a0275a5f3788d8f%3A0x44659fce4632e404!2sSidco%20Global%20Tower!5e0!3m2!1sen!2sin!4v1720590400213!5m2!1sen!2sin"
         width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>     <!-- end embed map  -->



<!-- start contact us part  -->

   <div class="container" id="Contact">
    <h1 class="text-center mb-4 mt-5" style="color: black;">Contact Us</h1>
    <div class="row">
          <!-- start 1st column -->
         <?php include('ContactForm.php') ?>
          <!-- end 1st column -->

       <div class="col-md-6 text-center">     <!-- start 2nd col  -->
              <strong>Headquarter:</strong><br>
              Sidco Global Tower,CN-8/2,UNIT NO-1603(16th Floor)<br>
              Sector-V,Saltlake,Near College More<br>
              Kolkata,PIN-700091<br>
              <i class="fa-solid fa-envelope"></i> groupfastmaintenance@gmail.com<br>
              <i class="fa-solid fa-phone-volume"></i>  9038501051<br>
              <i class="fa-solid fa-globe"></i> <a href="#" target="blank" style="text-decoration: none;">www.Fast Maintenance.com</a><br>
            </br> </br>
              <strong>Branch:</strong><br>
              Fast Maintenance Group,P-50/10<br>
              Benaras Road,Salkia<br>
              Howrah,PIN-711106<br>
              <i class="fa-solid fa-envelope"></i> groupfastmaintenance@gmail.com<br>
              <i class="fa-solid fa-phone-volume"></i> 033-2665-0200<br>
              <i class="fa-solid fa-globe"></i> <a href="#" target="blank" style="text-decoration: none;">www.Fast Maintenance.com</a><br>

       </div>    <!-- end 2nd col  -->
    </div>
   </div>      <!-- end contact us part  -->



         <!-- start footer  -->
     <footer class="bg-dark mt-4 text-white full-width">
        <div class="container">
            <div class="row py-3">
                <div class="col-md-6">     <!-- start 1st col  -->
                <span class="pr-2">Follow Us On :</span>
                  <a href="https://www.facebook.com/profile.php?id=61560012401309&mibextid=ZbWKwL" target="blank" class="fi-color pr-2" style="margin-right: 10px;"><i class="fa-brands fa-facebook"></i></a>
                  <a href="https://www.instagram.com/maintenance.fast?utm_source=qr&igsh=MThtc3p0YXdoY3lwNA==" target="blank" class="fi-color pr-2" style="margin-right: 10px;"><i class="fa-brands fa-square-instagram"></i></a>
                  <a href="https://www.linkedin.com/in/fast-maintenance-4a4a58327/" target="blank" class="fi-color pr-2" style="margin-right: 10px;"><i class="fa-brands fa-linkedin"></i></a>
                  <a href="https://studio.youtube.com/channel/UClmXrgKH1UxqkhfjDYvPtXw/videos/upload?filter=%5B%5D&sort=%7B%22columnType%22%3A%22date%22%2C%22sortOrder%22%3A%22DESCENDING%22%7D
                  " target="blank" class="fi-color pr-2" style="margin-right: 10px;"><i class="fa-brands fa-youtube"></i></a>
                </div>      <!-- end 1st col  -->

                <div class="col-md-6 text-right">    <!-- start 2nd col  --> 
                <small>Designed By Rismic Technology &copy; 2024</small>
                <small class="ml-2 myself"><a href="Admin/login.php">Admin</a></small>
                </div>    <!-- end 2nd col  -->
            </div>
        </div>
     </footer>
    

    <a href="https://wa.me/1234567890" target="_blank" class="whatsapp-float">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="Chat with us on WhatsApp" class="whatsapp-icon">
    </a>


    

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="js/all.min.js"></script>
    <script src="js/script.js"></script>
   

  

   
</body>
</html>