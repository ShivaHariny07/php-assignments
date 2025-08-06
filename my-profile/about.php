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
    .about-content 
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

<div class='about-content'>
  <h2>About Me 🧑‍💻</h2>

  <p>
    Hello! I’m Shiva Hariny, born on <strong>September 21, 2004</strong>. I come from a humble and supportive family in Tamil Nadu.
  </p>

  <p>
    My parents, <strong>Muthusamy</strong> and <strong>Ramalakshmi</strong>, manage our own small <strong>general store</strong>. Their hard work and dedication have always been a great source of inspiration to me.
  </p>
   
  <p>
    Growing up in this environment taught me the value of dedication, customer service, and business management — lessons that continue to inspire me on my journey in tech and data.
  </p>

  <p>
    A fun fact about me — I’m a <strong>left-hander</strong>!  I write with my left hand, and I believe it adds a unique spark to how I approach learning and creativity.
  </p>

 <p>
  I have a deep love for reading — both <strong>Tamil</strong> and <strong>English</strong> books have shaped the way I think, feel, and grow. But it’s Tamil literature that holds a special place in my heart. 
</p>

<p>
  Some stories stay with us long after we close the last page. For me, books like <b>“Sila Neramgalil Sila Manithargal”</b>, <b>“Oru Nadigai Nadagam Parkiral”</b>, and <b>“The Silent Patient”</b> have done exactly that — each one offering a unique experience, a different lens on life.
</p>

<p>
  But if there’s one book that left an unforgettable mark on my soul, it’s <b>“Ponniyin Selvan.”</b> Its emotions, characters, and storytelling made my heart ache in the most beautiful way. It’s not just a novel — it’s a journey I’ll always cherish.
</p>


  <p>
    Leaving behind all these things I’m curious, determined, and always eager to learn something new — whether it’s about technology, data, or life itself. 
  </p>
  <h2>Thank you for visiting this space and getting to know a little about me! </h2>
</div>

</body>
</html>";

?>
