<?php
// later you can add session validation at the top if needed
// session_start();
// if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body class="dashboard-layout">
  <!-- SIDEBAR -->
  <aside class="dashboard-sidebar">
    <div class="dashboard-sidebar-header">Admin Dashboard</div>

    <nav class="dashboard-nav">
      <a href="#" class="active">Dashboard</a>
      <a href="#">Hero</a>
      <a href="#">Projects</a>
      <a href="#">Services</a>
      <a href="#">Skills</a>
      <a href="#">Testimonials</a>

      <hr class="divider">

      <a href="#">Add Project</a>
      <a href="#">Add Service</a>
      <a href="#">Add Skill</a>
      <a href="#">Add Testimonial</a>

      <hr class="divider">

      <a href="#">Global Settings</a>
    </nav>

    <div class="dashboard-sidebar-footer">
      © <?php echo date('Y'); ?> Portfolio Admin
    </div>
  </aside>

  <!-- MAIN -->
  <main class="dashboard-main">
    <header class="dashboard-topbar">
      <h1>Manage Projects</h1>
      <button class="dashboard-btn">ADD A NEW PROJECT</button>
    </header>

    <section class="dashboard-content">
      <div class="dashboard-card">
        <table class="dashboard-table">
          <thead>
            <tr>
              <th class="actions-col">Actions</th>
              <th>Title</th>
              <th>Description</th>
              <th class="specs-col">Specs</th>
              <th class="website-col">Website</th>
              <th class="image-col">Image</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="dashboard-table-actions">
                <button class="btn-sm edit">✏ Edit</button>
                <button class="btn-sm del">🗑 Del</button>
              </td>
              <td>Ecommerce Website</td>
              <td>
                Created a customer panel for online product purchase with dynamic
                cart management and organized MVC structure.
              </td>
              <td>JavaScript, HTML, CSS</td>
              <td class="center">
                <a href="#" class="table-link">View Site</a>
              </td>
              <td class="center">
                <img src="https://via.placeholder.com/70x40" alt="thumb">
              </td>
            </tr>

            <tr>
              <td class="dashboard-table-actions">
                <button class="btn-sm edit">✏ Edit</button>
                <button class="btn-sm del">🗑 Del</button>
              </td>
              <td>Player Selection</td>
              <td>
                Responsive player selection interface for sports events with team
                filtering and statistics view.
              </td>
              <td>JavaScript, HTML, CSS</td>
              <td class="center">
                <a href="#" class="table-link">View Site</a>
              </td>
              <td class="center">
                <img src="https://via.placeholder.com/70x40" alt="thumb">
              </td>
            </tr>
          </tbody>
        </table>

        <div class="dashboard-table-footer">
          <div>
            Rows per page:
            <select class="rows-select">
              <option>10</option>
              <option>25</option>
              <option>50</option>
            </select>
          </div>
          <div>1–2 of 2</div>
        </div>
      </div>
    </section>
  </main>
</body>
</html>
