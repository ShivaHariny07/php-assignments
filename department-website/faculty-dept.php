<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Faculty - Department of Data Science</title>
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
      max-width: 1000px;
      background-color: white;
      margin: 30px auto;
      padding: 30px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      border-radius: 6px;
    }
    h2 {
      color: #003366;
      margin-bottom: 20px;
    }
    .faculty-member {
      margin-bottom: 30px;
      border-bottom: 1px solid #ddd;
      padding-bottom: 15px;
    }
    .faculty-member:last-child {
      border-bottom: none;
      margin-bottom: 0;
      padding-bottom: 0;
    }
    .faculty-member h3 {
      color: #00509e;
      margin-top: 0;
    }
    .faculty-member p {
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
  <p>Meet Our Esteemed Faculty Members</p>
</header>

<nav>
  <a href="home.php">Home</a>
  <a href="about-dept.php">About</a>
  <a href="courses-dept.php">Courses</a>
  <a href="faculty-dept.php">Faculty</a>
  <a href="contact-dept.php">Contact</a>
</nav>

<div class="container">
  <h2>Our Faculty</h2>

  <div class="faculty-member">
    <h3>Dr. A. Lourdusamy</h3>
    <p>Appointed Head of the Department in 2023, Dr. Lourdusamy leads with extensive experience in research and teaching. His vision is to build an industry-relevant, research-focused learning environment for students in Data Science.</p>
  </div>

  <div class="faculty-member">
    <h3>Dr. A. Natarajan</h3>
    <p>Specializing in machine learning and data analytics, Dr. Natarajan actively engages students through seminars, workshops, and research collaborations that keep pace with evolving technologies.</p>
  </div>

  <div class="faculty-member">
    <h3>Dr. Y. Sunil Raj</h3>
    <p>Expert in computational modeling and data visualization, Dr. Sunil Raj plays a pivotal role in curriculum development and mentoring students for real-time industry projects.</p>
  </div>

  <div class="faculty-member">
    <h3>Dr. V. Sathya</h3>
    <p>Dr. Sathya focuses on statistical modeling and data mining, bringing valuable academic insight combined with practical applications in healthcare analytics.</p>
  </div>

  <div class="faculty-member">
    <h3>Dr. Kaliyammal Gayathri</h3>
    <p>With expertise in big data technologies and cloud computing, Dr. Gayathri inspires students to harness the power of scalable data science solutions and innovative IT infrastructure.</p>
  </div>

  <div class="faculty-member">
    <h3>Dr. Kalpana</h3>
    <p>Dr. Kalpana specializes in artificial intelligence and natural language processing, emphasizing cutting-edge research and hands-on learning experiences in emerging AI fields.</p>
  </div>

</div>

<footer>
  &copy; <?php echo date("Y"); ?> Department of Data Science, St. Xavier's College. All rights reserved.
</footer>

</body>
</html>
