<?php 
$DB=mysqli_connect("localhost","root","","portfolioweb");
?>

<?php
  if(isset($_POST['btnSubmit'])){
    // echo"Submitted the form";
    $query="INSERT INTO contact(Name,Gmail,Message)
    VALUES('".$_POST['name']."','".$_POST['email']."','".$_POST['message']."')";
    $DB->query($query);
    // header("location:signup.php ?msg=successfull");
  }

    ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://kit.fontawesome.com/6f8a3e8060.js" crossorigin="anonymous"></script>
</head>
<style>
/* Default: hide icons on large screens */
.menu-icon {
    display: none;
}

/* Show only on screens smaller than 768px */
@media (max-width: 768px) {
    .menu-icon {
        display: inline-block;
    }
}
</style>

<body>
<script>
    function toggleNavbar() {
        var navbar = document.getElementById('navbar');
        navbar.classList.toggle('hidden');
    }
</script>
<script>
    var titlelinks = document.getElementsByClassName("title-links");
    var tabcontents = document.getElementsByClassName("tab-contents");
    function opentab(name) {
        for (tablink of titlelinks) {
            tablink.classList.remove("active-link");
        }
        for (tabcontent of tabcontents) {
            tabcontent.classList.remove("active-tab");
        }
        event.currentTarget.classList.add("active-link");
        document.getElementById(name).classList.add("active-tab");
    }
</script>
<script>
    var sidemeu = document.getElementById("sidemenu");
    function openmenu() {
        sidemeu.style.right = 0;
    }
    function closemenu() {
        sidemeu.style.right = "-200px";
    }
</script>







<div id="header">
    <header>
        <div class="display_flex">
            <div>
                <img src="./images/onlinelogomaker-073023-1013-6992.png" alt="Name_Logo">
            </div>
            <div>
                <nav>
                    <ul id="sidemenu" class="navbar">
                        <li><a href="#header">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#portfolio">Portfolio</a></li>
                        <li><a href="#contact">Contact</a></li>
<i class="fa-solid fa-xmark" onclick="closemenu()"></i>                     </ul>
                   <!-- <i class="fa-solid fa-bars menu menu-icon" onclick="openmenu()" id="menuButton" style="color: #edb350;"></i> -->
<i class="fa-solid fa-bars menu" onclick="openmenu()" id="menuButton" style="color: #edb350;" ></i>                </nav>
            </div>
        </div>
    </header>
    <main>
        <div class="header_text">
            <span style="color: burlywood;">Website Developer</span>
            <h1>Hlo, I'm <span>Mahpara Ehsan</span><br> work remotely From Pakistan</h1>
            <button class="btn primary"><a href="#portfolio"><b>View Portfolio</b></a></button>
            <button class="btn secondary"><a href="#contact"><b>Contact Me</b></a></button>
        </div>
    </main>
</div>

<!-- About Section -->
<div id="about">
    <div class="container">
        <div class="row">
            <div id="about_col1">
                <img src="images/mypicture.jpg" alt="">
            </div>
            <div id="about_col2">
                <h1 class="sub_title">About Me</h1>
                <p>I am a passionate and creative developer who loves turning ideas into real digital solutions. With a strong foundation in web development and design, I enjoy building responsive, user-friendly, and visually appealing websites that solve real-world problems.</p>
                <div class="titles">
                    <p class="title-links active-link" onclick="opentab('skills')">Skills</p>
                    <!-- <p class="title-links" onclick="opentab('experience')">Experience</p> -->
                    <p class="title-links" onclick="opentab('education')">Education</p>
                </div>

                <div class="tab-contents active-tab" id="skills">
                    <ul>
                        <li><span>UI/UX</span><br>Designing web interfaces</li>
                        <li><span>Web Developement</span><br>Web app Developement</li>
                        <li><span>App Developement</span><br>Building Android apps</li>
                    </ul>
                </div>

                <!-- <div class="tab-contents" id="experience">
                    <ul>
                        <li><span>2022 - current</span><br>Web Development Training at Career Institute</li>
                        <li><span>2023</span><br>Graphic Designing Training at Digiskills</li>
                        <li><span>2023</span><br>Freelancing Training at Digiskills</li>
                        <li><span>2021-25</span><br>BS in Software Engineering</li>
                    </ul>
                </div> -->

                <div class="tab-contents" id="education">
                    <ul>
                        
                        
                        
                        <li><span>2021-25</span><br>BS in Software Engineering</li>
                        <li><span>2022</span><br>Web Development Training at Career Institute</li>
                        <li><span>2024</span><br>Website Development internship at desired technology<br></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Services Section -->
<div id="services">
    <div id="about_col2">
        <h1 class="sub_title">My Services</h1>
        <div class="services-list">
            <div>
                <i class="fa-solid fa-code"></i>
                <h2>Web Design</h2>
                <p>I create modern and responsive websites tailored to client needs, ensuring smooth user experience across all devices.</p>
                <a href="#">Learn more</a>
            </div>
            <div>
                <i class="fa-solid fa-computer"></i>
                <h2>UI Design</h2>
                <p>I design interactive user interfaces that enhance usability and make the product both functional and visually pleasing.</p>
                <a href="#">Learn more</a>
            </div>
            <div>
                <i class="fa-brands fa-app-store-ios"></i>
                <h2>App Design</h2>
                <p>I develop mobile application interfaces that are intuitive, user-friendly, and aligned with your brand identity.</p>
                <!-- <a href="#">Learn more</a> -->
            </div>
        </div>
    </div>
</div>

<!-- Portfolio Section -->
<div id="portfolio">
    <div class="container">
        <div id="about_col2">
            <h1 class="sub_title">My Work</h1>
            <div class="work-list">
                <div class="work">
                    <img src="./images/portfolio_food.PNG" height="270px">
                    <div class="layer">
                        <h3>Recipe Website</h3>
                        <p>A dynamic recipe website where users can browse, search, and view step-by-step cooking recipes. Includes an admin panel to manage recipes and categories efficiently.</p>
                        <a href="#"><i class="fa-solid fa-link" style="color: #edb350;"></i></a>
                    </div>
                </div>
                <div class="work">
                    <img src="./images/portfolio icecream.PNG" height="270px">
                    <div class="layer">
                        <h3>Ice Cream Ordering Website</h3>
                        <p>An interactive online ordering platform for ice cream, featuring product browsing, cart functionality, and an admin dashboard to manage orders and products.</p>
                        <a href="#"><i class="fa-solid fa-link" style="color: #edb350;"></i></a>
                    </div>
                </div>
                <div class="work">
                    <img src="./images/work1.avif" height="270px">
                    <div class="layer">
                        <h3>Portfolio Website</h3>
                        <p>A personal portfolio website designed to showcase my skills, projects, and contact information. Fully responsive and built with a user-friendly layout.</p>
                        <a href="#"><i class="fa-solid fa-link" style="color: #edb350;"></i></a>
                    </div>
                </div>
            </div>
            <!-- <a href="#" class="btn2">See more</a> -->
        </div>
    </div>
</div>

<!-- Contact Section -->
<div id="contact">
    <div class="container">
        <div class="row">
            <div class="contact-left">
                <h1>Contact me</h1>
                <p><i class="fa-solid fa-paper-plane" style="color: #e2a879;"></i> mahparach5@gmail.com</p>
                <p><i class="fa-solid fa-phone-volume" style="color: #d29d60;"></i> 03493245309</p>
                <div class="social-icons">
                    <a href="https://facebook.com/"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                </div>
                <a href="images/cv.pdf" class="btn2 btn3" download>Download CV</a>
            </div>
            <div class="contact-right">
                <form name="submit-to-google-sheet" action="#" method='post'>
                    <input type="text" name="name" placeholder="Your Name">
                    <input type="email" name="email" placeholder="Your Email">
                    <textarea name="message" rows="6" placeholder="Your Message"></textarea>
                    <button type="submit" name="btnSubmit" class="btn2 btn3">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

<footer>
    <div class="copyright">
        <p>Copyright © Mahpara. Made with 
            <i class="fa-solid fa-heart" style="color: #d9af87;"></i> 
            by Mahpara Ehsan</p>
    </div>
</footer>
</body>
</html>
