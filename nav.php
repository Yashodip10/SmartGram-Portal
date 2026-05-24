<?php
require_once __DIR__ . '/includes/session.php';
require 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        

.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center !important;
  min-height: 72px;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  padding: 0 30px;
  background: rgba(15, 23, 42, 0.20);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  z-index: 9999;
  transition: background 0.35s ease, box-shadow 0.35s ease, padding 0.35s ease, border-color 0.35s ease;
}

.navbar.scrolled {
  background: rgba(15, 23, 42, 0.95);
  box-shadow: 0 20px 40px rgba(15, 23, 42, 0.22);
  border-bottom-color: rgba(99, 102, 241, 0.22);
}

.navbar .logo h1 {
  color: #ffffff;
  font-weight: 700;
  letter-spacing: 0.1em;
  font-size: 1.4rem;
}

.nav-links ul li a {
  color: rgba(255, 255, 255, 0.92);
}

.nav-links ul li a:hover {
  color: #a78bfa;
}

.nav-links ul li a::after {
  background: #a78bfa;
}

.navbar .logo h1 {
  color: #ffffff;
  font-weight: 700;
  font-size: 24px;
  letter-spacing: 0.5px;
  text-transform: uppercase;
  text-shadow: none;
}

.navbar {
  position: fixed;
  top: 0;
  width: 100%;
  height: 70px;
  background: #0f172a; /* solid color */
  z-index: 9999;
}

/* .nav-links{
  padding: 25px 50px 25px 100px;
  background-color: rgba(27, 27, 27, 0.271);
  border-radius: 0px 0px 0px 500px;
  backdrop-filter: blur(5px);
} */
.nav-links ul {
  display: flex;
  list-style: none;
  align-items: center;
  /* background-color: red; */
}
.nav-links ul li a {
  text-decoration: none;
  color: #f5f7fa;
  padding: 10px 14px;
  font-weight: 550;
  font-size: 16px;
  position: relative;
  transition: color 0.25s ease;
}

.nav-links ul li a::after {
  content: '';
  position: absolute;
  left: 0;
  bottom: -4px;
  width: 0;
  height: 2px;
  background: #6366F1;
  transition: width 0.25s ease;
}

.nav-links ul li a:hover {
  color: #ffffff;
}

.nav-links ul li a:hover::after,
.nav-links ul li a.active::after {
  width: 100%;
}

.nav-links ul li a.active {
  color: #ffffff;
  font-weight: 700;
}


/* Profile container styles */
.profile-container {
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 8px 12px;
  border-radius: 8px;
  transition: background-color 0.2s ease;
}

.profile-container:hover {
  background-color: rgba(99, 102, 241, 0.1);
}

.profile-container .user-icon {
  font-size: 22px;
  color: #f5f7fa;
}

.profile-container .username {
  font-size: 16px;
  color: #f5f7fa;
  font-weight: 550;
}

/* Dropdown Menu */
.dropdown-menu {
  display: none;
  position: absolute;
  top: 85px;
  right: 30px;
  background-color: rgba(15, 23, 42, 0.95);
  border-radius: 12px;
  box-shadow: 0px 12px 24px rgba(15, 23, 42, 0.18);
  min-width: 190px;
  z-index: 1000;
  padding: 8px 0;
  overflow-y: hidden;
}

.dropdown-menu .profile-links {
  display: block;
  padding: 12px 16px;
  text-decoration: none;
  color: rgb(255, 255, 255) !important;
  font-size: 14px;
  transition: all 0.2s ease;
}

.dropdown-menu .profile-links:hover {
  color: #6366F1 !important;
  background-color: rgba(99, 102, 241, 0.08);
  text-shadow: none;
}

.dropdown-menu .profile-links i {
  margin-right: 8px;
  width: 16px;
}

.show {
  display: block;
}

/* Responsive */
@media (max-width: 768px) {
  .navbar {
    padding: 0 15px;
  }

  .nav-links ul {
    flex-wrap: wrap;
  }

  .profile-container .username {
    display: none;
  }

  .dropdown-menu {
    right: 15px;
  }
}


    </style>
</head>
<body>
<nav class="navbar">
            <div class="logo"><h1>SmartGram Portal</h1></div>
            <div class="nav-links">
                <ul>
                    <li><a href="<?php echo BASE_URL; ?>index.php#main"><i class="fa-solid fa-house"></i></i> Home</a></li>
                    <li><a href="<?php echo BASE_URL; ?>index.php#about"> <i class="fa-solid fa-circle-info"></i> About</a></li>
                    <li><a href="<?php echo BASE_URL; ?>notice/notice.php"> <i class="fa-solid fa-bullhorn"></i> Notice</a></li>
                    <li><a href="<?php echo BASE_URL; ?>services/services.php?key=Services"><i class="fa-solid fa-desktop"></i> Services</a></li>
                    <!-- <li><a href="<?php echo BASE_URL; ?>reports/reports.php"><i class="fa-solid fa-briefcase"></i> Reports</a></li> -->
                    <li><a href="<?php echo BASE_URL; ?>citizen-corner/citizen-corner.php"><i class="fa-solid fa-users"> </i> Citizen Corner</a></li>
                    <li>
                      <?php if(isset($_SESSION['logged'])){
                        $username=$_SESSION['name'];
                        echo "
                        <div class='profile-container' onclick='toggleDropdown()'>
                          <i class='fas fa-user-circle user-icon'></i>
                          <span class='username'>$username</span>
                          <div class='dropdown-menu' id='dropdownMenu'>
                              <a href='" . BASE_URL . "user/profile.php' class='profile-links'><i class='fa-solid fa-user'></i> Profile</a>
                              <a href='" . BASE_URL . "user/change_password.php' class='profile-links'><i class='fa-solid fa-key'></i> Change Password</a>
                              <a href='" . BASE_URL . "user/logout.php' class='profile-links'><i class='fa-solid fa-sign-out-alt'></i> Logout</a>
                          </div>
                        </div>
                        ";}
                      else{
                        echo "<a href='" . BASE_URL . "user/login.php'>Login</a>";
                      }
                       ?></li>
                </ul>
            </div>
           </nav>
           <script>
             function toggleDropdown() {
      document.getElementById("dropdownMenu").classList.toggle("show");
  }
  
  document.addEventListener('DOMContentLoaded', function() {
    const links = document.querySelectorAll('.nav-links ul li a');
    const currentPath = window.location.pathname;
    const currentHash = window.location.hash;
    const navbar = document.querySelector('.navbar');

    const updateNavbarState = () => {
      if (window.scrollY > 24) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    };

    links.forEach(link => {
      const url = new URL(link.href, window.location.origin);
      const isSamePage = url.pathname === currentPath;

      if (isSamePage) {
        if (url.hash && url.hash === currentHash) {
          link.classList.add('active');
        } else if (!url.hash && !currentHash) {
          link.classList.add('active');
        } else if (!url.hash && currentPath.endsWith('/index.php')) {
          link.classList.add('active');
        }
      }
    });

    updateNavbarState();
    window.addEventListener('scroll', updateNavbarState);
  });
  </script>
</body>
</html>