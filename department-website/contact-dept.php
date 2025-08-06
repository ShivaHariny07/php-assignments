<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Contact - Department of Data Science</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0; 
      padding: 0;
      background-color: #f9f9f9;
    }
    header {
      background-color: #003366;
      color: white;
      padding: 20px 0;
      text-align: center;
    }
    nav {
      background-color: #00509e;
      text-align: center;
      padding: 10px 0;
    }
    nav a {
      color: white;
      text-decoration: none;
      margin: 0 15px;
      font-weight: bold;
    }
    nav a:hover {
      text-decoration: underline;
    }
    .container {
      max-width: 600px;
      background-color: white;
      margin: 30px auto;
      padding: 30px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      border-radius: 6px;
    }
    h2 {
      color: #003366;
      margin-bottom: 20px;
      text-align: center;
    }
    form {
      display: flex;
      flex-direction: column;
    }
    label {
      margin-top: 15px;
      margin-bottom: 5px;
      font-weight: bold;
      color: #333;
    }
    input[type="text"],
    input[type="email"],
    textarea {
      padding: 10px;
      font-size: 1rem;
      border: 1px solid #ccc;
      border-radius: 4px;
      resize: vertical;
    }
    textarea {
      min-height: 100px;
    }
    button {
      margin-top: 20px;
      padding: 12px;
      background-color: #003366;
      color: white;
      border: none;
      border-radius: 5px;
      font-size: 1.1rem;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    button:hover {
      background-color: #00509e;
    }
    .contact-info {
      margin-top: 40px;
      color: #333;
      line-height: 1.6;
    }
    footer {
       background-color: #003366;
       color: white;
       text-align: center;
       padding: 15px 0;
       margin-top: 40px;
     }

  </style>
</head>
<body>

<header>
  <h1>Department of Data Science</h1>
</header>

<nav>
  <a href="home.php">Home</a>
  <a href="about-dept.php">About</a>
  <a href="courses-dept.php">Courses</a>
  <a href="faculty-dept.php">Faculty</a>
  <a href="contact-dept.php">Contact</a>
</nav>

<div class="container">
  <h2>Contact Us</h2>

  <form action="#" method="POST">
    <label for="name">Name</label>
    <input type="text" id="name" name="name" placeholder="Your full name" required />

    <label for="email">Email</label>
    <input type="email" id="email" name="email" placeholder="your.email@example.com" required />

    <label for="subject">Subject</label>
    <input type="text" id="subject" name="subject" placeholder="Subject of your message" required />

    <label for="message">Message</label>
    <textarea id="message" name="message" placeholder="Write your message here..." required></textarea>

    <button type="submit">Send Message</button>
  </form>

  <div class="contact-info">
    <h3>Department Office</h3>
    <p><strong>Address:</strong> Department of Data Science, St. Xavier’s College (Autonomous), Palayamkottai, Tamil Nadu - 627002</p>
    <p><strong>Phone:</strong> +91 12345 67890</p>
    <p><strong>Email:</strong> datascience@stxaviers.edu.in</p>
    <p><strong>Office Hours:</strong> Monday to Friday, 9:00 AM to 5:00 PM</p>
  </div>
</div>

<footer>
  &copy; <?php echo date("Y"); ?> Department of Data Science, St. Xavier's College. All rights reserved.
</footer>

</body>
</html>
