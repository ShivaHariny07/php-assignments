<?php
$name = "Shiva Hariny";
$profession = "Data Science";
echo "
<!DOCTYPE html>
<html>
<head>
  <title>My Personal Profile</title>
  <style>
    body {
      background-image: url(https://t4.ftcdn.net/jpg/07/13/92/07/360_F_713920775_lnMjAsKHlxRZRToawEAygKkP5QAfSoWg.jpg);
      background-size: cover;
      background-repeat: no-repeat;
      font-family: Arial, sans-serif;
      padding: 20px;
    }

    nav {
      text-align: center; 
      margin-bottom: 20px;
    }

    nav a {
      margin: 0 15px;
      text-decoration: none;
      color: darkblue;
      font-weight: bold;
      font-size: 18px;
    }

     h2,h1, p {
      text-align: center;
      padding: 10px;
      border-radius: 10px;
   
    }

    p {
      text-align: justify;
      max-width: 800px;
      margin: 10px auto;
    }
.content 
{
  background-color: rgba(255, 255, 255, 0.9);
  padding: 30px;
  border-radius: 15px;
  max-width: 800px;
  margin: auto;
  font-size: 18px;
  line-height: 1.6;
  box-shadow: 0 0 10px rgba(0,0,0,0.2);
}

  </style>
</head>
<body>

  <h1>Welcome to $name's Profile</h1>

  <nav>
    <a href='my-profile.php'>Home</a>
    <a href='about.php'>About</a>
    <a href='education.php'>Education</a>
    <a href='skills.php'>Skills</a>
    <a href='contact.php'>Contact</a>
   
  </nav>

<div class='content'>
  <h2>Hello, I'm $name 👋</h2>

  <p>
    A passionate learner and aspiring <strong>IT professional</strong>, blending the worlds of <strong>web development</strong> and <strong>$profession</strong>.
  </p>

  <p>
    I hold an undergraduate degree in <strong>Mathematics</strong>. My growing curiosity for the world of data led me to pursue a postgraduate degree in <strong>$profession</strong>. This journey has not only deepened my analytical thinking but also opened doors to exciting technologies.
  </p>

  <p>
    Along the way, I’ve gained hands-on experience in <strong>full-stack web development</strong>. I’m comfortable working with:
    
      <strong>Frontend:</strong> HTML, CSS, JavaScript, React
      <strong>Backend:</strong> Node.js
      <strong>Database:</strong> MongoDB 
    </ul>
  </p>

  <p>
    Currently, I'm sharpening my skills in <strong>Excel</strong> and other key data tools to complement my programming knowledge and take a step closer to becoming a versatile <strong>Data Scientist</strong>.
  </p>

  <p>
    My goal is clear — to become an IT professional who can not only <em>develop stunning websites and apps</em> but also <em>analyze data</em> to uncover meaningful insights that drive real-world impact.
  </p>

  <p>
    Thanks for visiting my profile! Dive into the other sections to learn more about my journey, skills, and how we can connect.
  </p>
</div>

</body>
</html>";

?>
