<?php
require_once '../includes/session.php';
if(!isset($_SESSION['logged'])){
  header('location:/smartgram-portal/user/login.php');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>services</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background-color: #F9FAFB;
      overflow-x: hidden;
    }

    .main-container {
      width: 100vw;
      min-height: 100vh;
      background-color: #F9FAFB;
      position: relative;
      top: 70px;
      display: flex;
    }

    .sidebar {
      width: 250px;
      background-color: #0F172A;
      min-height: calc(100vh - 70px);
      padding: 20px;
      border-radius: 0 12px 12px 0;
      box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
    }

    .sidebar .user-info {
      text-align: center;
      padding: 20px 0;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      margin-bottom: 30px;
    }

    .sidebar .user-info h3 {
      color: white;
      font-size: 18px;
      margin-bottom: 5px;
    }

    .sidebar .user-info p {
      color: #CBD5E1;
      font-size: 14px;
    }

    .sidebar .menu-item {
      margin-bottom: 10px;
    }

    .sidebar .menu-item button {
      width: 100%;
      background: none;
      border: none;
      color: #CBD5E1;
      font-size: 16px;
      padding: 12px 16px;
      text-align: left;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.2s ease;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .sidebar .menu-item button:hover {
      background-color: rgba(99, 102, 241, 0.1);
      color: #6366F1;
    }

    .sidebar .menu-item.active button {
      background-color: #6366F1;
      color: white;
    }

    .sidebar .menu-item i {
      font-size: 18px;
      width: 20px;
    }

    .main-content {
      flex: 1;
      padding: 30px;
    }

    .copyright {
      width: 100%;
      background-color: #0F172A;
      color: white;
      text-align: center;
      padding: 20px;
      font-size: 14px;
      margin-top: 50px;
    }

    .copyright a {
      color: #CBD5E1;
      text-decoration: none;
      margin: 0 5px;
    }

    .copyright a:hover {
      color: #6366F1;
    }

    .copyright p {
      margin: 5px 0;
    }

    @media (max-width: 768px) {
      .sidebar {
        width: 200px;
        padding: 15px;
      }

      .main-content {
        padding: 20px;
      }
    }
  </style>
</head>

<body>
  <?php include '../nav.php'; ?>
  <div class="main-container">
    <div class="sidebar">
      <div class="user-info">
        <h3><?php echo $_SESSION['name']; ?></h3>
        <p>User Dashboard</p>
      </div>
      <div class="menu-item <?php echo (isset($_GET['key']) && $_GET['key'] == 'Dashboard') ? 'active' : ''; ?>">
        <form action="" method="GET" style="width: 100%;">
          <button type="submit" name="key" value="Dashboard">
            <i class="fas fa-tachometer-alt"></i>
            Dashboard
          </button>
        </form>
      </div>
      <div class="menu-item <?php echo (isset($_GET['key']) && $_GET['key'] == 'Services') ? 'active' : ''; ?>">
        <form action="" method="GET" style="width: 100%;">
          <button type="submit" name="key" value="Services">
            <i class="fas fa-file-alt"></i>
            Services
          </button>
        </form>
      </div>
    </div>
    <div class="main-content">
      <?php
      if (isset($_GET['key'])) {
        if ($_GET['key'] == 'Services') {
          include 'documents.php';
        } elseif ($_GET['key'] == 'Dashboard') {
          include 'dashboard.php';
        }
      } else {
        include 'documents.php';
      }
      ?>
    </div>
  </div>
  <div class="copyright">
    <p>
      <a href="#">Terms & Conditions</a>| <a href="#">Privacy Policy</a>|
      <a href="#">Copyright Policy</a>| <a href="#">Hyperlink Policy</a>|<a href="#">Accessibility Statement</a>|
      <a href="#">Disclaimer</a>|
      <a href="#">Help</a>
    </p>
    <p class="credites">
      Designed & Developed by <strong>Yashodip & Vijay</strong>
    </p>
    <p>Last reviewed and updated on 3rd march 2025</p>
  </div>
</body>

</html>