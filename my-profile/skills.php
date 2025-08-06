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
.skills-content 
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

<div class='skills-content'>
  <h2>My Skills 💡</h2>

  <p>
    I believe skills are not just tools—they are stepping stones to the future I’m shaping.
    Here’s a glimpse into what I’ve learned and continue to grow in:
  </p>

  <h3> Technical Skills</h3>
  <ul>
    <li><strong>Front-End Development:</strong> HTML, CSS, Tailwind CSS, Bootstrap, JavaScript, React</li>
    <li><strong>Back-End Development:</strong> Node.js, Express.js</li>
    <li><strong>Database:</strong> MongoDB, MySQL</li>
    <li><strong>Version Control:</strong> Git & GitHub</li>
    <li><strong>Tools & Platforms:</strong> Postman, VS Code, Power BI, Excel</li>
  </ul>

  <p>
    I’m currently working on building full-stack projects, with a focus on <strong>AuraNest</strong> — 
    my own e-commerce platform. I enjoy designing clean user interfaces and developing meaningful user experiences.
  </p>

  <h3> Languages I Know</h3>
  <ul>
    <li><strong>Tamil:</strong> Native and deeply connected — I love reading Tamil literature</li>
    <li><strong>English:</strong> Fluent and comfortable in communication, writing, and learning</li>
    <li><strong>Hindi:</strong> Basic understanding, still learning</li>
  </ul>

  <h3> Soft Skills</h3>
  <ul>
    <li>Curious and always ready to learn something new</li>
    <li>Adaptable and committed to self-growth</li>
    <li>Detail-oriented with a creative mindset</li>
    <li>Team-friendly and good at expressing ideas clearly</li>
  </ul>

  <p>
    Every project I take up adds something new to my skillset, and I’m excited about how much more I’ll grow.
  </p>

  <h2>Let’s build something meaningful together!</h2>
</div>


</body>
</html>";

?>










