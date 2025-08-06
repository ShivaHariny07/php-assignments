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
.contact-content 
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

<div class='contact-content'>
  <h2>Let's Connect! 📬</h2>

  <p>
    Whether it's about tech, books, or just a friendly hello — I’d love to hear from you!
    Feel free to reach out for collaboration, project discussions, or even book recommendations 📚.
  </p>

  <h3>📞 Contact Details</h3>
  <ul>
    <li><strong>Email:</strong> shivahariny07@gmail.com</li>
    <li><strong>Phone:</strong> +91-XXXXXXXXXX</li>
    <li><strong>Location:</strong> Tamil Nadu, India</li>
  </ul>

  <h3>🌐 Social Links</h3>
  <ul>
    <li><a href='https://github.com/shivahariny07' target='_blank'>GitHub</a></li>
    <li><a href='https://in.linkedin.com/in/shiva-hariny-0b5a44365' target='_blank'>LinkedIn</a></li>
  </ul>

  <p>
    I’m usually quick to reply — especially if you talk about full stack development or classic Tamil novels 😉.
  </p>

  <h2>Looking forward to hearing from you! 💬</h2>
</div>


</body>
</html>";

?>
