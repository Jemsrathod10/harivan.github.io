<?php

include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>About</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php include 'header.php'; ?>

<div class="about-heading">
   
   <h3>about us</h3>
   <p>Welcome to <strong>Harivan</strong>, Your Trusted Destination For Healthy, Vibrant, And Sustainable Plants.</p>
</div>

<section class="about">

   <div class="flex">

      <div class="image">
         <img src="images/p5.jpg" alt="">
      </div>

      <div class="content">
         <h3>Our Story</h3>
         <p>At HariVan, we’re all about more than decorating; we’re about "Adding Life to Your Spaces." 
            It all started in January 2025 when we noticed people embracing indoor plants in a new way. 
            Bringing nature indoors sparked a deeper appreciation for greenery—a trend that only grew 
            after the pandemic. This inspired us to launch HariVan in April 2025, a green decor brand with
            a mission to bring beautiful, stylish plant decor into every home.
            <br><br>
            Our goal is simple: blend natural beauty with aesthetic charm to create plants that thrive and 
            add a touch of elegance to every corner they grace. Each of our plants arrives in sturdy, 
            elegant planters, adding an aesthetic appeal to any space. To make plant care easy, we introduced 
            self-watering pots, taking the guesswork out of daily upkeep for both beginners and seasoned plant 
            lovers. 
            <br>
            HariVan is here for every step, helping you nurture lush, 
            green indoor plants that bring nature—and a little more life—into your space.
            </p>
      </div>
      

   </div>

   <br><br>

   
<div class="flex">

      
      <div class="content">
         <h3>Our Specialty</h3>
         <p>Caring for each plant with love, introducing stunning planters to enliven your interior landscape 
            & being with you every step of the way on your plant parenting journey. We take pride in being your
             guide through the world of plants.
              <br><br>
            Our team is dedicated to delivering the healthiest plants to you. Grown in nutritious Coco Peat soil 
            & nurtured with love, to turn your indoors into an exquisitely charming space.
            Our plants come bearing a number of gifts. Some purify air, while some relieve stress. 
            A few green beauties promote peace & positivity as well. And without a doubt, 
            every plant is beautiful in its own way.
            <br>
            To accommodate their needs to your busy lifestyle, 
            our plants are low maintenance. They thrive in indirect sunlight & do not require a lot of water.
             With extensive research, we put together small guides to help you look after your plant’s well-being.        
            </p>       
      </div>

   
           <div class="image1">
               <img src="images/p14.jpg" alt="">
           </div>
   </div> 

   
   <br><br>
<div class="flex">
 <div class="image2">
               <img src="images/p15.jpg" alt="">
           </div>
      
      <div class="content">
         <h3>The Teamwork</h3>
         <p>At HariVan, we are not just a team but a family. 
            Along with building our brand, we are building bonds, and friendships, and growing together.
            Achieving milestones, celebrating special occasions & creating a bundle of memories.
            <br><br>
            Our team works hard to ensure that all your needs related to plants are met. 
            With in-depth research about plants, we draft everything that you would need to keep your 
            plant healthy, happy & alive. Whether it is about the amount of water & sunlight they need or 
            protecting them from diseases, we have got everything covered. This amazing team of ours is a part 
            of our journey to success. With combined effort, we aspire to reach new heights 
            & deliver an exceptional customer experience.  
         </p>       
      </div>

   
          
   </div>

</section>


<?php include 'footer.php'; ?>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>