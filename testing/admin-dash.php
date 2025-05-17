<?php 
include "db-login.php";
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard | Hospital Management</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="admind1.css" />
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const navItems = document.querySelectorAll('.nav-item');
      const sections = document.querySelectorAll('.content-wrapper');
      const teamMusic = document.getElementById('team-music');

      navItems.forEach(item => {
        item.addEventListener('click', e => {
          e.preventDefault();
          const target = item.getAttribute('data-target');

          if (!target) return;

          navItems.forEach(i => i.classList.remove('active'));
          sections.forEach(s => s.classList.remove('active'));

          item.classList.add('active');
          document.getElementById(target).classList.add('active');

          if (target === 'dashboard-team') {
            teamMusic.play().catch(err => {
              console.log('Audio play prevented:', err);
            });
          } else {
            teamMusic.pause();
            teamMusic.currentTime = 0;
          }
        });
      });
    });
  </script>
</head>
<body>
<div class="dashboard-container">
  <aside class="sidebar">
    <div class="sidebar-logo">
      <h2>Hospital Admin</h2>
    </div>
    <ul class="nav">
      <li class="nav-item active" data-target="dashboard-overview"><i class="fas fa-tachometer-alt"></i> Overview</li>
      <li class="nav-item" data-target="dashboard-patients"><i class="fas fa-user-injured"></i> Recent Patients</li>
      <li class="nav-item" data-target="dashboard-doctors"><i class="fas fa-user-md"></i> Doctors</li>
      <li class="nav-item" data-target="dashboard-team"><i class="fas fa-users"></i> Our Team</li>
      <li class="nav-item">
        <a href="landingPage2.php" class="logout-link">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
        
      </li>
    </ul>
  </aside>

  <main class="main-content">
    <!-- Overview -->
    <section class="content-wrapper active" id="dashboard-overview">
      <header class="main-header">
        <div class="header-title">
          <h1>Patient Management</h1>
          <nav class="breadcrumb"><a href="#">Dashboard</a><span>Patients</span></nav>
        </div>
        <form method="GET" class="search-box">
          <input type="search" name="search" placeholder="Search by full name..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>" />
          <button type="submit"><i class="fas fa-search"></i></button>
        </form>
      </header>

      <div class="card patients-card glass">
        <header class="card-header">
          <h3>Patient Records</h3>
          <div class="card-actions">
            <a href="admin-add.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Patient</a>
          </div>
        </header>
        <div class="card-body">
          <div class="table-responsive">
            <table class="patients-table">
              <thead>
                <tr>
                  <th>Photo</th>
                  <th>First Name</th>
                  <th>Last Name</th>
                  <th>Age</th>
                  <th>Contact</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
                $sql = "SELECT * FROM user_info";
                if (!empty($search) && strlen($search) > 1) {
                  $sql .= " WHERE first_name LIKE '%$search%' OR last_name LIKE '%$search%'";
                }
                $sql .= " ORDER BY first_name ASC";
                $result = $conn->query($sql);
                if ($result && $result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                      <td><img src='uploads/" . htmlspecialchars($row['photo']) . "' alt='Photo' width='50'></td>
                      <td>" . htmlspecialchars($row['first_name']) . "</td>
                      <td>" . htmlspecialchars($row['last_name']) . "</td>
                      <td>" . htmlspecialchars($row['age']) . "</td>
                      <td>" . htmlspecialchars($row['contact']) . "</td>
                      <td><span class='status-badge active'>Active</span></td>
                      <td>
                        <a href='admin-edit.php?id={$row['id']}' class='btn btn-sm btn-edit'><i class='fas fa-edit'></i></a>
                        <a href='admin-delete.php?id={$row['id']}' class='btn btn-sm btn-delete' onclick=\"return confirm('Delete this patient?');\"><i class='fas fa-trash'></i></a>
                      </td>
                    </tr>";
                  }
                } else {
                  echo "<tr><td colspan='7'>No patients found.</td></tr>";
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>

    <!-- Recent Patients -->
    <section class="content-wrapper" id="dashboard-patients">
      <header class="main-header">
        <div class="header-title">
          <h1>Recent Patients</h1>
          <nav class="breadcrumb"><a href="#">Dashboard</a><span>Recent Patients</span></nav>
        </div>
      </header>
      <div class="card patients-card glass">
        <header class="card-header">
          <h3>Recent Patients List</h3>
        </header>
        <div class="card-body">
          <div class="table-responsive">
            <table class="patients-table">
              <thead>
                <tr>
                  <th>Photo</th>
                  <th>First Name</th>
                  <th>Last Name</th>
                  <th>Contact</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $recentQuery = "SELECT photo, first_name, last_name, contact FROM user_info ORDER BY id DESC LIMIT 10";
                $recentResult = $conn->query($recentQuery);
                if ($recentResult && $recentResult->num_rows > 0) {
                  while ($row = $recentResult->fetch_assoc()) {
                    echo "<tr>
                      <td><img src='uploads/" . htmlspecialchars($row['photo']) . "' alt='Photo' width='50'></td>
                      <td>" . htmlspecialchars($row['first_name']) . "</td>
                      <td>" . htmlspecialchars($row['last_name']) . "</td>
                      <td>" . htmlspecialchars($row['contact']) . "</td>
                      <td><span class='status-badge active'>Active</span></td>
                    </tr>";
                  }
                } else {
                  echo "<tr><td colspan='5'>No recent patients found.</td></tr>";
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>

    <!-- Doctors Section -->
    <section class="content-wrapper" id="dashboard-doctors">
      <header class="main-header">
        <div class="header-title">
          <h1>Doctors</h1>
          <nav class="breadcrumb"><a href="#">Dashboard</a><span>Doctors</span></nav>
        </div>
      </header>
      <div class="card glass">
        <header class="card-header">
          <h3>Doctors List</h3>
        </header>
        <div class="card-body">
          <div class="table-responsive">
            <table class="patients-table">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Specialty</th>
                  <th>Contact</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $doctorQuery = "SELECT fname, lname, specialty, contact FROM doctors ORDER BY id ASC";
                $doctorResult = $conn->query($doctorQuery);
                if ($doctorResult && $doctorResult->num_rows > 0) {
                  while ($row = $doctorResult->fetch_assoc()) {
                    echo "<tr>
                      <td>Dr. " . htmlspecialchars($row['fname']) . " " . htmlspecialchars($row['lname']) . "</td>
                      <td>" . htmlspecialchars($row['specialty']) . "</td>
                      <td>" . htmlspecialchars($row['contact']) . "</td>
                    </tr>";
                  }
                } else {
                  echo "<tr><td colspan='3'>No doctors found.</td></tr>";
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>

    <!-- Our Team -->
    <section class="content-wrapper" id="dashboard-team">
      <header class="main-header">
        <div class="header-title">
          <h1>Our Team</h1>
          <nav class="breadcrumb"><a href="#">Dashboard</a><span>Team</span></nav>
        </div>
      </header>

      <audio id="team-music" src="music/kikek.wav" preload="auto"></audio>

      <div class="card glass">
        <header class="card-header">
          <h3>Meet the Team</h3>
        </header>
        <div class="card-body">
          <p>Team section under development...</p>
        </div>
      </div>
    </section>
  </main>
</div>
</body>
</html>