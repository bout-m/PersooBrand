<?php
$servername = "localhost"; 
$username   = "root";
$password   = ""; 
$dbname     = "messages"; 

// une nouvelle connexion MySQL improved
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") { // ghadi tkhdem ghiir mli atkon methode POST ila kant GET laaa
    $name    = $conn->real_escape_string($_POST['name']);// (real_escape_string)  hadi kansta3mloha contre les injections SQL
    $email   = $conn->real_escape_string($_POST['email']);
    $phone   = $conn->real_escape_string($_POST['phone']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO message_site (name, email, phone, message)
            VALUES ('$name', '$email', '$phone', '$message')";

    if ($conn->query($sql) === TRUE) {  // (query): permet d’envoyer une requete SQL a la base de donnees
        echo "<p style='color:green; margin-top: 55px;'>✅ Message was sent successfully.</p>";
    } else {
        echo "<p style='color:red;'>❌ Error: " . $conn->error . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Personal Branding Agency - Marketing, Video Production, Brand Strategy">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  <link rel="icon" href="img/logo_brand.png">
  <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
  <title>Contact</title>
</head>
<body>

<div class="nav-b">
  <nav class="navbar">
  <div class="logo"><a href="index.html">PersooBrand</a></div>
  <ul class="nav-links">
    <li><a href="index.html">Home</a></li>
    <li><a href="about.html">About</a></li>
    <li><a href="services.html">Services</a></li>
    <li><a href="contact.php">Contact</a></li>
  </ul>
  <div class="btn-cont">
    <div class="btn-element">
      <a href="contact.php">Get Started</a>
    </div>
  </div>
  <div class="menu-toggle">
    <i class="fa-solid fa-bars"></i>
  </div>
</nav>
</div>

<div class="background-hero-contact">
    <div class="text-p-contact">
        <h1>LET'S <span>TALK</span></h1>
        <p>Got an idea, a question, or just want to say hello? Let's connect and make things happen.</p>
    </div>
</div>

<div class="section-formulaire-Contact">
    <form class="form" action="" method="POST" data-aos="fade-down">
      <h2>CONTACT US</h2>
      <p>Name<input type="text" name="name" placeholder="Write your full name here.." required></p>
      <p>Email<input type="email" name="email" placeholder="Let us know how to contact you back.." required></p>
      <p>Phone<input type="text" name="phone" placeholder="Let us know how to contact you back.. (not required)"></p>
      <p>Message<input type="text" name="message" placeholder="What would you like to tell us.." required></p>
      <button type="submit">Send Message</button>
    </form>
</div>

<div class="information-contact">
    <div class="cadre" data-aos="fade-down">
        <a href="mailto:oublouch@persoobrand.com" target="_blank">
            <i class="fa-solid fa-envelope"></i>
        </a>
        <h3>Mail here</h3>
        <p>oublouch@persoobrand.com</p>
    </div>
    <div class="cadre" data-aos="fade-down">
        <a href="https://maps.app.goo.gl/cxhZx39q3PvwZhVLA" target="_blank">
            <i class="fa-solid fa-location-dot"></i>
        </a>
        <h3>Visit here</h3>
        <p>2, Etage 4 , Bureau 19, Imm Rayane, 1 Bd Mohamed Zefzaf, Casablanca</p>
    </div>
    <div class="cadre" data-aos="fade-down">
        <a href="tel:+212653659737">
            <i class="fa-solid fa-phone"></i>
        </a>
        <h3>Call here</h3>
        <p> +212 653 659 737</p>
    </div>
</div>

<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3323.400684620549!2d-7.500811825661587!3d33.594906741742825!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xda7cb00285b1c1b%3A0x2ec881cdd0caedd4!2sPersoobrand%20Agency!5e0!3m2!1sfr!2sma!4v1755434261015!5m2!1sfr!2sma" width="90%" height="500px" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" data-aos="fade-right"></iframe>

<div class="footer" data-aos="fade-down">
  <div class="top-box">
    <h2><span class="prand"><a href="index.html">PersooBrand</a></span> isn't just a brand — it's a bold, creative, and results-driven partner that turns your vision into powerful digital presence.</h2>
  </div>

  <div class="bttom-box">

  <div class="cadre_1" data-aos="fade-down">
    <h2>Contact</h2>
    <div class="liens">
      <a href="mailto:oublouch@persoobrand.com" class="email"><i class="fa-solid fa-envelope fa-lg"></i> oublouch@persoobrand.com</a>
      <div class="num"><i class="fa-solid fa-phone fa-lg"></i>  +212 653 659 737 </div>
      <div class="map"><i class="fa-solid fa-location-dot fa-lg"></i>  2, Etage 4 , Bureau 19, Imm Rayane, 1 Bd Mohamed Zefzaf, Casablanca</div>
    </div>
  </div>

    <div class="cadre_" data-aos="fade-down">
      <h2>Sitemap</h2>
      <div class="liens">
        <a href="index.html">Home</a><br>
        <a href="about.html">About</a><br>
        <a href="services.html">Services</a><br>
        <a href="contact.php">Contact</a><br>
      </div>
    </div>

    <div class="cadre_" data-aos="fade-down">
      <h2>Socials</h2>
      <div class="liens">
        <a href="https://www.facebook.com/profile.php?id=61573560005477" target="_blank">Facebook</a><br>
        <a href="https://www.instagram.com/persoobrand" target="_blank">Instagram</a><br>
        <a href="https://www.linkedin.com/in/mohammed-oublouch" target="_blank">LinkedIn</a><br>
      </div>      
    </div>

  </div>
  <div class="footer-bottom" >
    <p>© 2025 <strong>BOUT</strong>. All rights reserved. | 
      <a href="mailto:oublouch@persoobrand.com">oublouch@persoobrand.com</a>
    </p>
  </div>
</div> 


<a href="https://wa.me/212653659737?text=Hello%2C%20I'm%20interested%20in%20your%20services%20and%20would%20like%20to%20know%20more.%20Can%20we%20discuss%20further%3F" 
   class="whatsapp-float" 
   target="_blank">
  <i class="fa-brands fa-whatsapp"></i>
</a>

<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>
<script src="app.js"></script>
</body>
</html>
