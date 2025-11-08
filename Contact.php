
<html>
    <head>
        <title>Home</title>
    </head>
    


   
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" type="text/css" href="Contact.css"/>
    <Body>
        <div class="Container">
            <div class="Nav">
                 <div class="text">
                <div>M</div>
                <div>Y</div>&nbsp;&nbsp;
                <div>P</div>
                <div>O</div>
                <div>R</div>
                <div>T</div>
                <div>F</div>
                <div>O</div>
                <div>L</div>
                <div>I</div>
                <div>O</div>
                </div>
                 <ul>
                     <li><a href="Index.php"><i class="bi bi-house"></i>HOME</a></li>
                     <li><a href="About.php"><i class="bi bi-file-person"></i>ABOUT</a></li>
                     <li><a href="Projects.php"><i class="bi bi-folder2-open"></i>PROJECTS</a></li>
                     <li><a href="Resume.php"><i class="bi bi-file-earmark-text"></i>RESUME</a></li>
                    <li><a class="active" href="Contact.php"><i class="bi bi-person-lines-fill"></i>CONTACT</a></li>
                </ul>
            </div>
            <div class="Contact">
                <h2>Contact Me Now !</h2>
                <br>
                <form class="" method="POST" action="send.php" >
                <div class="ContactForm">
                        
                        <i class="bi bi-envelope-at"></i><input type="text" id="fname" name="email" placeholder="Your Email.." required minlength="2">                     
                       <br><br><br><i class=""></i><input type="text" id="subject" name="subject" placeholder="Your Subject.." required>

                    <br><br><br>
                     <textarea id="message" name="message" placeholder="Write something.." style="height:200px"></textarea>

                   <input class="button" type="submit" name="send" value="Send">

                     

                </div>
                </form>
            </div>
        </div>
    </Body>
</html>
