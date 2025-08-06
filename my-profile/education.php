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
.education-content 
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

<div class='education-content'>
  <h2>Education 🎓</h2>

  <p>
    I completed my schooling at <strong>Rose Mary Higher Secondary School</strong>, located in Palayamkottai, Tirunelveli. 
  </p>

  <p>
    I secured <strong>455 out of 500</strong> in my X board exam and <strong>555 out of 600</strong> in my XII board exam.
  </p>

  <p>
    After that, I pursued my undergraduate degree in <strong>Mathematics</strong> at <strong>St. Xavier’s College, Palayamkottai</strong>, where I earned <strong>89%</strong>.
  </p>

  <p>
    Currently, I am continuing my studies at the same college, pursuing a <strong>Postgraduate degree in Data Science</strong>. This program is helping me deepen my understanding of data, analytics, and technology.
  </p>

  <p>
    Along the way, I’ve also been building my skills as an <strong>emerging Full Stack Developer</strong>, exploring both front-end and back-end technologies with great interest and curiosity.
  </p>

  <p>
    When it comes to languages, I am more proficient in both <strong>English</strong> and <strong>Tamil</strong>, while I also have basic knowledge of <strong>Hindi</strong>. I believe that being multilingual helps me connect with a wider range of people and ideas.
  </p>

  <p>
    I see education as a lifelong journey, and I’m excited about the paths it continues to open for me in the world of tech.
  </p>

  <h2>Thank you for taking the time to learn about my educational journey!</h2>
</div>


</body>
</html>";

?>
