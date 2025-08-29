<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Portfolio Website</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Bebas+Neue&family=Carter+One&family=Dancing+Script&family=Great+Vibes&family=Lobster&family=Monoton&family=Orbitron&family=Oswald&family=Pacifico&family=Playfair+Display&family=Press+Start+2P&family=Bungee&family=League+Spartan&display=swap" rel="stylesheet">

    <!-- WOW.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>

</head>

<body>
    
    <div id="header">
        <div class="container">
            <nav class="wow fadeInUp">
                <div class="logo">Sheetal.</div>
                <ul id="sidemenu">
                    <li><a href="#header">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#services">My services</a></li>
                    <li><a href="#portfolio">My Projects</a></li>
                    <i class="fa-solid fa-xmark" onclick="closemenu()"></i>
                </ul>
                <i class="fa-solid fa-bars" onclick="openmenu()"></i>
            </nav>
            <div class="header-text">
                <p>Web Developer</p>
                <h1>Hi, I'm <span id="typing-name"></span></h1>
            </div>
        </div>
    </div>

    <!-- ..............about........................................ -->
    <div id="about">
        <div class="container">
            <div class="row">
                <div class="about-col-1">
                    <img src="images/edu.jpg" alt="picture">
                </div>
                <div class="about-col-2">
                    <h1 class="sub-title">About Me</h1>
                    <p class="about-text">Aspiring Web Developer with a solid foundation in HTML, CSS, JavaScript, jQuery, Bootstrap, and AJAX, backed by a Bachelor’s degree in Physics. Passionate about building responsive and interactive web applications with a focus on user experience and performance. Quick learner with strong adaptability, currently enhancing skills in SQL and Data Structures & Algorithms. Eager to join a dynamic team where I can contribute, collaborate, and grow as a full-stack developer while delivering high-quality digital solutions. 
                    </p>

                    <div class="tab-title">
                        <p class="tab-links active-link" onclick="opentab('skills')">Skills</p>
                        <p class="tab-links" onclick="opentab('education')">Education</p>
                    </div>

                    <div class="tab-contents active-tab" id="skills">
                        <ul>
                            <li><b>&#9675; Languages :</b> HTML, CSS, JavaScript, PHP </li>
                            <li><b>&#9675; Developer Tools :</b> Sublime Text Editor ,VS Code, GitHub</li>
                            <li><b>&#9675; Technologies :</b> AJAX, JSON, Local Storage, APIs, SQL </li>
                            <li><b>&#9675; Frameworks :</b> jQuery, Bootstrap</li>
                        </ul>
                    </div>
                    <div class="tab-contents" id="education">
                        <ul>
                            <li>Binod Bihari Mahato Koyalanchal University Dhanbad, Jharkhand (2021-2024)
                                <br>BSc. Physics
                            </li>
                            <li>S.S.L.N.T Mahila College Dhanbad, Jharkhand (2020-2021)<br>
                                12th
                            </li>
                            <li>D.M.F Academy, Bishunpur Polytechnic, Dhanbad , Jharkhand (2019)
                                <br>10th
                            </li>
                        </ul>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ................services.......................... -->
    <div id="services">
        <div class="container">
            <h1 class="sub-title">My Services</h1>
            <div class="services-list">
                <div>
                    <i class="fa-solid fa-code"></i>
                    <h2>Web Design</h2>
                    <p>I create responsive and visually appealing websites using modern technologies like HTML, CSS, and
                        JavaScript. My goal is to ensure your website looks great on all devices while providing a
                        seamless user experience.</p>
                    <a href="#">Learn more</a>
                </div>
                <div>
                    <i class="fa-solid fa-crop"></i>
                    <h2>UI/UX Design</h2>
                    <p>I design clean, intuitive user interfaces and user-friendly experiences that align with your
                        brand. From wireframes to prototypes, I focus on designs that engage users and drive results.
                    </p>
                    <a href="#">Learn more</a>
                </div>
                <div>
                    <i class="fa-brands fa-app-store"></i>
                    <h2>App Design</h2>
                    <p>Whether you're building a mobile or web app, I design interactive and user-centric applications
                        that not only look great but also provide smooth and efficient functionality.</p>
                    <a href="#">Learn more</a>
                </div>
            </div>
        </div>
    </div>


    <!-- Portfolio...................................... -->
    <div id="portfolio">
        <div class="container">
            <h1 class="sub-title">My Projects</h1>
            <div class="work-list">
                <div class="work">
                    <img src="images/calc.jpg" alt="">
                    <div class="layer">
                        <h3>Calculator</h3>
                        <p>This project is a simple calculator built to perform basic arithmetic operations such as
                            addition, subtraction, multiplication, and division. It's designed using HTML, CSS, and
                            JavaScript, providing an interactive and user-friendly interface for quick calculations.</p>
                        <a href="https://github.com/SheetalGupta23/Calculator"><i
                                class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    </div>
                </div>
                <div class="work">
                    <img src="images/snip1.PNG" alt="">
                    <div class="layer">
                        <h3>Login Page with Local Storage and JSON</h3>
                        <p>This project is a login page that uses Local Storage and JSON to handle user data. Users can
                            register, log in, and their information is stored securely in the browser's local storage.
                            The project demonstrates how to add, retrieve, and manage user data using JavaScript.
                        </p>
                        <a href="https://github.com/SheetalGupta23/Login-Page"><i
                                class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    </div>
                </div>
                <div class="work">
                    <img src="images/findcodesnip.png" alt="">
                    <div class="layer">
                        <h3> Keycode Finder</h3>
                        <p>This project helps users identify the keycode of any key pressed on the keyboard. Built with
                            HTML, CSS, and JavaScript, it captures keyboard events and displays the corresponding key
                            name, keycode, and other relevant properties. It’s a useful tool for developers working with
                            keyboard input and event handling in JavaScript.</p>
                        <a href="https://github.com/SheetalGupta23/KeyCode-Info."><i
                                class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    </div>
                </div>
                <div class="work">
                    <img src="images/tributesnip.png" alt="">
                    <div class="layer">
                        <h3>Tribute Page – Charlie Chaplin</h3>
                        <p>This is a basic tribute page dedicated to Charlie Chaplin, created using HTML and CSS. The
                            page highlights key moments from his life and career, styled with simple yet elegant design
                            principles. It’s a beginner-friendly project that showcases the use of semantic HTML and
                            responsive layout techniques with CSS.</p>
                        <a href="https://github.com/SheetalGupta23/Tribute-Page-"><i
                                class="fa-solid fa-arrow-up-right-from-square"></i></a>
                    </div>
                </div>

            </div>
            <a href="#" class="btn">See more</a>
        </div>
    </div>

    <!-- ......................contact................... -->
    <div id="contact">
        <div class="container">
            <div class="row">
                <div class="contact-left">
                    <h1 class="sub-title">Contact Me</h1>
                    <p><i class="fa-solid fa-paper-plane"></i>myragupta41@gmail.com</p>
                    <p><i class="fa-solid fa-square-phone"></i>8709652402</p>
                    <div class="social-icons">
                        <a href="https://github.com/SheetalGupta23"><i class="fa-brands fa-github"></i></a>
                        <a href="https://www.linkedin.com/in/sheetal-gupta-455072328/"><i
                                class="fa-brands fa-linkedin"></i></a>
                    </div>
                    <a href="../images/Sheetal_Resume2.pdf" download class="btn btn2">Download CV</a>
                </div>
                <div class="contact-right">
                    <form name="submit-to-google-sheet" class="form_box">
                        <input type="text" name="Name" placeholder="Your name" required class="name_input">
                        <input type="email" name="Email" placeholder="Your email" required class="mail_input">
                        <textarea name="Message" rows="6" placeholder="Your Message" class="msg_area"></textarea>
                        <button type="submit" class="btn btn2">Submit</button>
                    </form>
                    
                </div>
            </div>
        </div>

        <div class="copywrite">
            <p>Copywrite @ <i class="fa-solid fa-heart"></i> Sheetal Gupta</p>
        </div>
    </div>

    <div class="flex-box">
        <div class="msg_box">
        <div class="second_box">
            <i class="fa-solid fa-check"></i>
        </div>
        <h3 class="succ_msg">Message Sent !</h3>
    </div>
    </div>


    <script src="js/script.js"></script>

<script>
    $(document).ready(function(){
        $(".form_box").submit(function(e){
            e.preventDefault();
            let name=$(".name_input").val();
            let email=$(".mail_input").val();
            let message=$(".msg_area").val();
        
            $.ajax({
                type:"POST",
                url:"php/user_details.php",
                data:{"user_name":name,"user_mail":email,"msg":message},
                success:function(response){
                    console.log("Server Response:", response); // For debugging
                    if(response.trim()=="Message sent successfully.")
                    {
                        $(".flex-box").css("display","block");
                    }
                    setTimeout(function(){
                        location.reload();
                    },3000)
                }
            });
        });
    });
</script>



</body>

</html>