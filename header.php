<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UoG Election Portal</title>
  <link rel="icon" type="image/png" href="image/OIP.WEBP">

  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      color: black;
    }

    /* Header */
    .header {
      background-color: #065f65;
      padding: 15px 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 1000;
      color: white;
    }

    .logo-title-link {
      display: flex;
      align-items: center;
      text-decoration: none;
      color: white;
    }

    .logo img {
      height: 45px;
    }

    .title h1 {
      font-size: 22px;
      font-weight: bold;
      margin-left: 10px;
    }

    .nav ul {
      list-style: none;
      display: flex;
      gap: 20px;
    }

    .nav ul li {
      position: relative;
    }

    .nav ul li a {
      text-decoration: none;
      color: white;
      font-weight: bold;
      padding: 8px 14px;
      display: block;
      transition: background 0.3s, color 0.3s;
    }

    .nav ul li a.active {
      background: #6ec8a5;
      border-radius: 4px;
      color: black;
    }

    .nav ul li a:hover {
      background: #007777;
      border-radius: 4px;
      color: #ffffff;
    }

    /* Dropdown */
    .dropdown {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      background: #006666;
      min-width: 180px;
      border-radius: 4px;
    }

    .dropdown a {
      padding: 10px;
      color: white;
      display: block;
      border-bottom: 1px solid #004d4d;
    }

    .dropdown a:hover {
      background: #007777;
      color: #ffffff;
    }

    .nav ul li:hover .dropdown {
      display: block;
    }

    /* Buttons */
    .login-btn {
      background: #ff4081;
      border: none;
      padding: 8px 20px;
      color: black;
      font-weight: bold;
      border-radius: 4px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 8px;
      text-decoration: none;
      transition: background 0.3s, color 0.3s;
    }

    .login-btn:hover {
      background: #e73370;
      color: white;
    }

    .login-btn:hover i {
      color: white;
    }

    .login-btn i {
      font-size: 18px;
      color: black;
      transition: color 0.3s;
    }
  </style>

  <!-- Google Icons -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>
<body>

  <!-- Header -->
  <header class="header">
    <a href="index.php" class="logo-title-link">
      <div class="logo">
        <img src="image/image8.jpg" alt="UoG Logo" />
      </div>
      <div class="title">
        <h1>UoG Election Portal</h1>
      </div>
    </a>

    <!-- Navigation -->
    <nav class="nav">
      <ul>
        <li><a href="index.php" class="active">Home</a></li>
        <li>
          <a href="#">About Us ▾</a>
          <div class="dropdown">
            <a href="mission.php">Our Mission</a>
            <a href="leadership.php">Leadership</a>
            <a href="contact.php">Contact</a>
          </div>
        </li>
        <li>
          <a href="#">Make a Change ▾</a>
          <div class="dropdown">
            <a href="campaigns.php">Campaigns</a>
            <a href="petitions.php">Petitions</a>
          </div>
        </li>
        <li>
          <a href="#">Societies ▾</a>
          <div class="dropdown">
            <a href="clubs.php">Clubs</a>
            <a href="events.php">Events</a>
          </div>
        </li>
        <li>
          <a href="#">What's On ▾</a>
          <div class="dropdown">
            <a href="calendar.php">Calendar</a>
            <a href="news.php">News</a>
          </div>
        </li>
        <li>
          <a href="#">Advice & Support ▾</a>
          <div class="dropdown">
            <a href="student_help.php">Student Help</a>
            <a href="recource.php">Resources</a>
          </div>
        </li>
        <li>
          <a href="#">Freshers ▾</a>
          <div class="dropdown">
            <a href="welcome_guide.php">Welcome Guide</a>
            <a href="freshers_event.php">Freshers Events</a>
          </div>
        </li>
      </ul>
    </nav>

    <!-- ✅ Fix: Show Login if not logged in, Logout if logged in -->
    <?php if (isset($_SESSION['user_id'])): ?>
      <a class="login-btn" href="dashboard.php">
        <i class="material-icons">logout</i> dashboard
      </a>
    <?php else: ?>
      <a class="login-btn" href="login.php">
        <i class="material-icons">login</i> Login
      </a>
    <?php endif; ?>
  </header>
