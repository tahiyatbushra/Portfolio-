<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Portfolio</title>

  <!-- Optional: Google Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- CSS (one level up in /css) -->
  <link rel="stylesheet" href="../css/portfolio.css">
</head>
<body class="portfolio-page">

  <!-- NAVBAR -->
  <header>
    <nav class="navbar">
      <ul class="navbar-menu">
        <li><a>Home</a></li>
        <li><a>About me</a></li>
        <li><a>Services</a></li>
        <li><a>My Work</a></li>
        <li><a>Contact me</a></li>
      </ul>

      <button class="btn-contact">Contact →</button>
    </nav>
  </header>

  <!-- HERO SECTION -->
  <section class="hero">
    <div class="hero-content">
      <!-- LEFT: PHOTO + NAME -->
      <div class="hero-left">
        <div class="hero-photo-wrapper">
          <!-- update the src to your real image path -->
          <img src="images/pic.jpg" alt="Umaiya Tahiyat Bushra" class="hero-photo">
        </div>
        <h2>Umaiya Tahiyat Bushra</h2>
        <p>Software Developer</p>
      </div>

      <!-- RIGHT: TEXT + BUTTONS -->
      <div class="hero-right">
        <h1>Hi, I'm Umaiya Tahiyat Bushra</h1>
        <p class="hero-subtitle">
          Passionate Software Developer Creating Innovative Web Solutions
        </p>
        <p class="hero-bio">
          I design and develop modern, responsive websites and web applications.
          I love turning complex problems into simple, beautiful interfaces and clean code.
        </p>

        <div class="hero-buttons">
          <button class="btn-main">Download Resume</button>
          <button class="btn-outline">Explore Portfolio →</button>
        </div>
      </div>
    </div>
  </section>

  <!-- PROJECTS SECTION -->
<section class="projects">
  <div class="section-heading">
    <h3>My <span class="accent">Development</span> Work</h3>
    <small>Diverse range of projects from desktop to web applications.</small>
  </div>

  <div class="projects-grid">
    <!-- PROJECT 1 -->
    <article class="project-card">
      <div class="project-label-row">
        <span>Java · Windows Form</span>
      </div>
      <div class="project-title">Food Court Management System</div>
      <p class="project-desc">
        Implemented a desktop-based application about university food court management using Java Windows Form. Features include user login, basic CRUD operations, and efficient code management.
      </p>
      <div class="project-meta">
        <button class="card-btn">
          <a href="https://github.com/tahiyatbushra/java-Project" target="_blank">View Project →</a>
        </button>
      </div>
    </article>

    <!-- PROJECT 2 -->
<article class="project-card">
  <div class="project-label-row">
    <span>C++</span>
  </div>
  <div class="project-title">Employee Management System</div>
  <p class="project-desc">
    Tracked employee records using C++. The system featured functionalities like adding, updating, and deleting employee data efficiently.
  </p>
  <div class="project-meta">
    <button class="card-btn">
      <a href="https://github.com/tahiyatbushra/java-Project" target="_blank">View Project →</a>
    </button>
  </div>
</article>

<!-- PROJECT 3 -->
<article class="project-card">
  <div class="project-label-row">
    <span>PHP · HTML · CSS · JavaScript</span>
  </div>
  <div class="project-title">Online Learning Management System</div>
  <p class="project-desc">
    Developed a web-based platform for managing courses, student enrollment, and content delivery. Features include roles for admins and instructors, quiz management, and student progress tracking.
  </p>
  <div class="project-meta">
    <button class="card-btn">
      <a href="https://github.com/tahiyatbushra/WebTech-Project" target="_blank">View Project →</a>
    </button>
  </div>
</article>

<!-- PROJECT 4 -->
<article class="project-card">
  <div class="project-label-row">
    <span>C# · Windows Form</span>
  </div>
  <div class="project-title">Supermarket Management System</div>
  <p class="project-desc">
    Designed to automate supermarket operations, including inventory, billing, and customer transaction management, with reports for daily management.
  </p>
  <div class="project-meta">
    <button class="card-btn">
      <a href="https://github.com/tahiyatbushra/C-Sharp-Project" target="_blank">View Project →</a>
    </button>
  </div>
</article>

  </div>
</section>

  

</body>
</html>
