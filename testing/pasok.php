<?php
include 'db-login.php';
session_start();
if (!isset($_SESSION['patient_name'])) {
    header("Location: loginInterface.php");
    exit();
}

$id = $_SESSION['id'];

$stmt = $conn->prepare("SELECT first_name, last_name, age, address, contact, _doc, _appointment, _meds, _test, photo FROM user_info WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$userInfo = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Patient Dashboard</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />

<style>
  /* Reset & base */
  *, *::before, *::after {
    box-sizing: border-box;
  }
  body {
    margin: 0; padding: 0;
    font-family: 'Poppins', sans-serif;
    background: #f5f7fa;
    color: #333;
    min-height: 100vh;
    display: flex;
    overflow-x: hidden;
  }

  .dashboard-container {
    display: flex;
    width: 100%;
    min-height: 100vh;
  }

  /* Sidebar */
  .sidebar {
    width: 280px;
    background: #242a38;
    color: #f0f0f0;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 1.8rem 1.5rem;
  }
  .sidebar-header {
    text-align: center;
    margin-bottom: 2rem;
  }
  .profile-info .avatar {
    width: 110px;
    height: 110px;
    margin: 0 auto 1rem auto;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid #e53935;
  }
  .profile-info .avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .profile-info h3 {
    font-weight: 700;
    font-size: 1.5rem;
    margin-bottom: 0.2rem;
  }
  .profile-info p {
    font-weight: 500;
    color: #bbb;
    font-size: 0.9rem;
  }

  .sidebar-nav ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }
  .sidebar-nav li {
    margin-bottom: 1rem;
  }
  .sidebar-nav li a {
    display: flex;
    align-items: center;
    color: #bbb;
    text-decoration: none;
    font-weight: 600;
    font-size: 1rem;
    padding: 0.6rem 1rem;
    border-radius: 8px;
    transition: background-color 0.25s ease, color 0.25s ease;
  }
  .sidebar-nav li.active a,
  .sidebar-nav li a:hover {
    background-color: #e53935;
    color: #fff;
  }
  .sidebar-nav li i {
    margin-right: 0.9rem;
    font-size: 1.2rem;
    width: 22px;
    text-align: center;
  }

  .sidebar-footer {
    margin-top: auto;
  }
  .logout-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    color: #f44336;
    font-weight: 600;
    text-decoration: none;
    border: 2px solid #f44336;
    border-radius: 40px;
    padding: 0.5rem 1.5rem;
    transition: background-color 0.3s ease, color 0.3s ease;
  }
  .logout-btn i {
    margin-right: 0.7rem;
  }
  .logout-btn:hover {
    background-color: #f44336;
    color: #fff;
  }

  /* Main Content */
  .main-content {
    flex-grow: 1;
    background: #fff;
    padding: 2rem 3rem;
    overflow-y: auto;
    min-height: 100vh;
  }

  .main-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
  }
  .main-header h1 {
    font-weight: 700;
    font-size: 2rem;
    color: #222;
  }
  .header-actions {
    position: relative;
  }
  .search-box {
    position: relative;
    width: 240px;
  }
  .search-box input {
    width: 100%;
    padding: 0.5rem 2.5rem 0.5rem 1rem;
    border-radius: 40px;
    border: 1.5px solid #ccc;
    font-size: 1rem;
    transition: border-color 0.3s ease;
  }
  .search-box input:focus {
    border-color: #e53935;
    outline: none;
  }
  .search-box i {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #888;
    pointer-events: none;
    font-size: 1.1rem;
  }

  /* Welcome Banner */
  .welcome-banner {
    display: flex;
    background: linear-gradient(90deg, #e53935 0%, #b71c1c 100%);
    border-radius: 20px;
    color: white;
    padding: 1.8rem 2.4rem;
    margin-bottom: 2.5rem;
    align-items: center;
    justify-content: space-between;
    gap: 2rem;
  }
  .welcome-content h2 {
    font-size: 1.9rem;
    margin-bottom: 0.5rem;
    font-weight: 700;
  }
  .welcome-content p {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-bottom: 1rem;
  }
  .continue-btn {
    background: #fff;
    color: #b71c1c;
    font-weight: 600;
    padding: 0.75rem 1.8rem;
    border-radius: 40px;
    text-decoration: none;
    font-size: 1rem;
    transition: background-color 0.3s ease, color 0.3s ease;
  }
  .continue-btn:hover {
    background-color: #f44336;
    color: white;
  }
  .welcome-image img {
    width: 100px;
    height: 100px;
    user-select: none;
  }

  /* Stats Cards */
  .stats-cards {
    display: flex;
    gap: 1.8rem;
    margin-bottom: 3rem;
    flex-wrap: wrap;
  }
  .stat-card {
    background: white;
    flex: 1 1 280px;
    border-radius: 20px;
    box-shadow: 0 12px 20px rgba(0,0,0,0.07);
    padding: 1.8rem 2rem;
    display: flex;
    align-items: center;
    gap: 1.5rem;
    transition: box-shadow 0.3s ease;
  }
  .stat-card:hover {
    box-shadow: 0 18px 40px rgba(229, 57, 53, 0.3);
  }
  .stat-icon {
    flex-shrink: 0;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    font-size: 1.9rem;
  }
  .bg-blue {
    background: #3f51b5;
  }
  .bg-light-blue {
    background: #2196f3;
  }
  .bg-dark-blue {
    background: #1565c0;
  }
  .stat-info h3 {
    margin-bottom: 0.3rem;
    font-weight: 700;
    font-size: 1.1rem;
  }
  .stat-info p {
    color: #666;
    font-size: 0.95rem;
  }

  /* Content Grid */
  .content-grid {
    display: grid;
    gap: 2rem;
    grid-template-columns: repeat(auto-fit,minmax(300px,1fr));
  }

  /* Cards inside grid */
  .appointments-card, .medications-card {
    background: white;
    border-radius: 20px;
    padding: 1.8rem 2rem;
    box-shadow: 0 14px 28px rgba(0,0,0,0.05);
    display: flex;
    flex-direction: column;
  }
  .card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.3rem;
  }
  .card-header h3 {
    font-weight: 700;
    font-size: 1.3rem;
    color: #222;
  }
  .view-all {
    text-decoration: none;
    color: #e53935;
    font-weight: 600;
    font-size: 0.9rem;
    border: 1.5px solid transparent;
    padding: 0.3rem 0.7rem;
    border-radius: 40px;
    transition: background-color 0.25s ease;
  }
  .view-all:hover {
    background-color: #e53935;
    color: white;
  }

  /* Appointment list */
  .appointment-list, .medication-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
  }
  .appointment-item, .medication-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #fafafa;
    border-radius: 15px;
    padding: 1rem 1.5rem;
    box-shadow: 0 8px 14px rgba(0,0,0,0.04);
    transition: box-shadow 0.3s ease;
  }
  .appointment-item:hover, .medication-item:hover {
    box-shadow: 0 14px 28px rgba(229, 57, 53, 0.15);
  }
  .appointment-details, .medication-details {
    display: flex;
    flex-direction: column;
  }
  .appointment-details h4, .medication-details h4 {
    font-weight: 700;
    font-size: 1.1rem;
    margin-bottom: 0.2rem;
    color: #222;
  }
  .appointment-details p, .medication-details p {
    color: #555;
    font-size: 0.9rem;
  }
  .appointment-date {
    font-size: 0.85rem;
    color: #888;
    margin-top: 0.3rem;
  }
  .appointment-status {
    font-weight: 600;
    font-size: 0.9rem;
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    color: white;
   


text-align: center;
min-width: 90px;
}
.completed {
background-color: #4caf50;
}
.upcoming {
background-color: #e53935;
}

.medication-icon {
font-size: 1.7rem;
color: #e53935;
margin-right: 1rem;
}
.medication-prescriber {
font-size: 0.85rem;
color: #777;
margin-top: 0.2rem;
}

/* Sections */
.section {
background: white;
border-radius: 20px;
padding: 2rem;
box-shadow: 0 14px 28px rgba(0,0,0,0.1);
margin-top: 1.8rem;
}

/* Tables */
table {
width: 100%;
border-collapse: collapse;
font-size: 0.95rem;
color: #444;
}
table thead {
background-color: #e53935;
color: white;
}
table thead th {
padding: 12px 16px;
font-weight: 600;
text-align: left;
}
table tbody tr {
border-bottom: 1px solid #ddd;
transition: background-color 0.25s ease;
}
table tbody tr:hover {
background-color: #fce4ec;
}
table tbody td {
padding: 12px 16px;
}

/* Responsive adjustments */
@media (max-width: 900px) {
.dashboard-container {
flex-direction: column;
}
.sidebar {
width: 100%;
flex-direction: row;
overflow-x: auto;
padding: 1rem 1rem;
}
.sidebar-header {
margin-bottom: 0;
margin-right: 2rem;
flex-shrink: 0;
display: flex;
align-items: center;
gap: 1rem;
}
.profile-info h3, .profile-info p {
color: #fff;
margin: 0;
}
.sidebar-nav ul {
display: flex;
gap: 1.5rem;
}
.sidebar-nav li {
margin-bottom: 0;
}
.main-content {
padding: 1rem 1.5rem;
}
}
</style>

<script> // Simple JS to toggle sections on sidebar nav clicks document.addEventListener("DOMContentLoaded", () => { const sections = { overview: document.getElementById('dashboard-overview'), appointments: document.getElementById('dashboard-appointments'), medications: document.getElementById('dashboard-medications'), healthRecords: document.getElementById('dashboard-healthrecords'), }; const navItems = { overview: document.getElementById('nav-overview'), appointments: document.getElementById('nav-appointments'), medications: document.getElementById('nav-medications'), healthRecords: document.getElementById('nav-healthRecords'), }; Object.values(sections).forEach(s => s.style.display = 'none'); sections.overview.style.display = 'block'; Object.values(navItems).forEach(nav => { nav.addEventListener('click', e => { e.preventDefault(); Object.values(sections).forEach(s => s.style.display = 'none'); Object.values(navItems).forEach(n => n.classList.remove('active')); const key = nav.id.replace('nav-', ''); sections[key].style.display = 'block'; nav.classList.add('active'); }); }); }); </script> </head> <body> <div class="dashboard-container"> <aside class="sidebar"> <div class="sidebar-header"> <div class="profile-info"> <div class="avatar"> <img src="uploads/<?= htmlspecialchars($userInfo['photo']); ?>" alt="User Avatar" /> </div> <h3><?= htmlspecialchars($_SESSION['patient_name']) ?></h3> <p>Patient ID: #<?= htmlspecialchars($_SESSION['patient__id']) ?></p> </div> </div> <nav class="sidebar-nav"> <ul> <li class="active" id="nav-overview"> <a href="#"><i class="fas fa-tachometer-alt"></i><span>Overview</span></a> </li> <li id="nav-appointments"> <a href="#"><i class="fas fa-user-md"></i><span>Assigned Doctors</span></a> </li> <li id="nav-medications"> <a href="#"><i class="fas fa-pills"></i><span>Medications</span></a> </li> <li id="nav-healthRecords"> <a href="#"><i class="fas fa-file-medical"></i><span>Health Records</span></a> </li> </ul> </nav> <div class="sidebar-footer"> <a href="landingPage2.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a> </div> </aside> <main class="main-content"> <header class="main-header"> <h1>Patient Dashboard</h1> <div class="header-actions"> <div class="search-box"> <input type="text" placeholder="Search..." /> <i class="fas fa-search"></i> </div> </div> </header>

<div class="welcome-banner">
  <div class="welcome-content">
    <h2>Welcome back, <?= htmlspecialchars($_SESSION['patient_name']) ?>!</h2>
    <p>Here's what's happening with your health today.</p>
    <a href="landingPage2.html" class="continue-btn">Continue to Portal</a>
  </div>
  <div class="welcome-image">
    <img src="https://cdn-icons-png.flaticon.com/512/3004/3004036.png" alt="Healthcare" />
  </div>
</div>

<div class="stats-cards">
  <div class="stat-card">
    <div class="stat-icon bg-blue"><i class="fas fa-calendar"></i></div>
    <div class="stat-info">
      <h3>Upcoming Appointments</h3>
      <p><?= htmlspecialchars($userInfo['_appointment']) ?></p>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon bg-light-blue"><i class="fas fa-prescription-bottle-alt"></i></div>
    <div class="stat-info">
      <h3>Recent Findings</h3>
      <p><?= htmlspecialchars($userInfo['_meds']) ?></p>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon bg-dark-blue"><i class="fas fa-heartbeat"></i></div>
    <div class="stat-info">
      <h3>Recent Tests</h3>
      <p><?= htmlspecialchars($userInfo['_test']) ?></p>
    </div>
  </div>
</div>

<!-- Overview Section -->
<div id="dashboard-overview" class="section">
  <div class="content-grid">
    <div class="appointments-card">
      <div class="card-header">
        <h3>Assigned Doctors</h3>
        <a href="#" class="view-all">View All</a>
      </div>
      <div class="appointment-list">
        <div class="appointment-item">
          <div class="appointment-details">
            <h4><?= htmlspecialchars($userInfo['_doc']) ?></h4>
            <p>Cardiology Consultation</p>
            <span class="appointment-date"><i class="far fa-calendar"></i> May 15, 2023 - 10:00 AM</span>
          </div>
          <div class="appointment-status completed">Completed</div>
        </div>
        <div class="appointment-item">
          <div class="appointment-details">
            <h4><?= htmlspecialchars($userInfo['_doc']) ?></h4>
            <p>Annual Checkup</p>
            <span class="appointment-date"><i class="far fa-calendar"></i> June 2, 2023 - 2:30 PM</span>
          </div>
          <div class="appointment-status upcoming">Upcoming</div>
        </div>
      </div>
    </div>

    <div class="medications-card">
      <div class="card-header">
        <h3>Current Medications</h3>
        <a href="#" class="view-all">View All</a>
      </div>
      <div class="medication-list">
        <div class="medication-item">
          <div class="medication-icon"><i class="fas fa-pills"></i></div>
          <div class="medication-details">
            <h4>Lisinopril</h4>
            <p>10mg, Once daily</p>
            <span class="medication-prescriber">Prescribed by Dr. Johnson</span>
          </div>
        </div>
        <div class="medication-item">
          <div class="medication-icon"><i class="fas fa-pills"></i></div>
          <div class="medication-details">
            <h4>Atorvastatin</h4>
            <p>20mg, At bedtime</p>
            <span class="medication-prescriber">Prescribed by Dr. Chen</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Assigned Doctors Section -->
<div id="dashboard-appointments" class="section" style="display: none;">
  <h3>Assigned Doctors</h3>
  <table>
    <thead>
      <tr>
        <th>Doctor Name</th>
        <th>Specialty</th>
        <th>Email</th>
        <th>Phone</th>
      </tr>
    </thead>
    <tbody>
      <!-- Sample row, replace with dynamic PHP -->
      <tr>
        <td><?= htmlspecialchars($userInfo['_doc']) ?></td>
        <td>Cardiology</td>
        <td>john@example.com</td>
        <td>123-456-7890</td>
      </tr>
      <!-- Add more doctors as needed -->
    </tbody>
  </table>
</div>

<!-- Medications Section -->
<div id="dashboard-medications" class="section" style="display: none;">
  <h3>Medications</h3>
  <table>
    <thead>
      <tr>
        <th>Medication</th>
        <th>Dosage</th>
        <th>Frequency</th>
        <th>Prescribed By</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Lisinopril</td>
        <td>10mg</td>
        <td>Once daily</td>
        <td>Dr. Johnson</td>
      </tr>
      <tr>
        <td>Atorvastatin</td>
        <td>20mg</td>
        <td>At bedtime</td>
        <td>Dr. Chen</td>
      </tr>
    </tbody>
  </table>
</div>

<!-- Health Records Section -->
<div id="dashboard-healthrecords" class="section" style="display: none;">
  <h3>Health Records</h3>
  <table>
    <thead>
      <tr>
        <th>Record Type</th>
        <th>Date</th>
        <th>Details</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Blood Test</td>
        <td>May 10, 2023</td>
        <td>Normal blood count, cholesterol levels elevated</td>
      </tr>
      <tr>
        <td>X-Ray</td>
        <td>April 20, 2023</td>
        <td>No abnormalities detected</td>
      </tr>
    </tbody>
  </table>
</div>
</main> </div> </body> </html>