<?php
require_once '../includes/session.php';
include '../database/db.php';
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            user-select: none;
        }

        body{
            overflow-x: hidden;
        }
        html, body {
    height: 100%;
}
        .main-container{
            display: flex;
            width: 100vw;
            position: relative;
            background-color: #f1f5f9;
        }
        .sidebar {
            width:240px;
            background: #0f172a;
            color: white;
            padding: 24px 16px;
            height: 100vh;
            overflow-y: scroll;
            box-shadow: 2px 0 8px rgba(0,0,0,0.1);
        }

        .admin-profile{
            display: flex;
            align-items: center;
            height: 60px;
            margin-bottom: 32px;
            padding: 16px 0;
        }
        .sidebar img{
            height: 48px;
            border-radius: 50%;
            margin-right: 16px;
            border: 2px solid #334155;
        }

        .sidebar h2{
            font-size: 18px;
            font-weight: 600;
            color: #ffffff;
        }

        .dashboard-link input {
            background: transparent;
            border: none;
            color: #ffffff;
            font-size: 16px;
            padding: 12px 16px;
            cursor: pointer;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            text-align: left;
            transition: background-color 0.2s ease;
            font-family: inherit;
            position: relative;
        }

        .dashboard-link input::before {
            content: '📊';
            margin-right: 12px;
            font-size: 16px;
        }

        .dashboard-link input:hover {
            background: #1e293b;
        }

        .menu-btn {
            all: unset;
            display: block;
            width: 100%;
            padding: 12px 16px;
            cursor: pointer;
            color: #cbd5e1;
            font-size: 14px;
            border-radius: 6px;
            font-family: inherit;
        }

        .menu-btn:hover {
            background: #1e293b;
            color: #ffffff;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
           margin-top: 10px;
}
        }

        .main-links {
    margin-bottom: 6px;
}
        .sidebar .main-links {
            cursor: pointer;
            border-radius: 8px;
            margin-bottom: 8px;
            transition: background-color 0.2s ease;
        }

        .sidebar .main-links:hover {
            background-color: #1e293b;
        }

        .main-links .sym1{
           position: absolute;
           right: 20px;
           font-size: 18px;
           opacity: 1;
           transform: translateY(-2px);
           color: #64748b;
        }
        .main-links .sym2{
            position: absolute;
            transform: translateY(-2px);
           right: 22px;
           font-size: 18px;
           opacity: 0;
           color: #64748b;
        }

        .main-links label{
            cursor: pointer;
            display: flex;
            align-items: center;
            width: 100%;
            padding: 12px 16px;
            font-weight: 500;
            font-size: 14px;
         background: transparent;
           color: #cbd5e1;

        }
.main-links label::before {
    margin-right: 10px;
    font-size: 15px;
    display: inline-block;
    width: 20px;
}
       .drop-down-container {
    display: block;
    height: 0;
    overflow: hidden;
    transition: all 0.3s ease;
}
        .toggle:checked + .drop-down-container {
            padding-top: 8px;
            transition: height .3s ease;
            padding-left: 20px;
            height: 260px;
        }

        .toggle:checked +  .users{
            height: 140px;
        }
        .toggle:checked +  .notice{
            height: 180px;
        }
        .main-links:has(.toggle:checked) .sym1{
            transition: opacity .3s;
            opacity: 0;
        }
        .main-links:has(.toggle:checked) .sym2{
            transition: opacity .3s;
            opacity: 1;
        }
        .main-links ul li{
            margin-bottom: 4px;
        }
        .main-links ul li:hover {
            background: #334155;
            border-radius: 4px;
        }

    .sidebar input[type="submit"]{
        background-color: transparent;
         border: none;
         color: #cbd5e1;
         font-size: 13px;
        width: 100%;
        padding: 8px 12px;
        cursor: pointer;
        text-align: left;
        font-family: inherit;
        border-radius: 4px;
        transition: background-color 0.2s ease;}

.sidebar input[type="submit"]:hover {
        background-color: #334155;
        color: #ffffff;
    }

    .toggle{
        display: none;
    }
        .content {
            flex: 1;
            position: relative;
            height: 100vh;
            background: #f1f5f9;
            overflow-y: auto;
        }

        .top-bar {
            background: #ffffff;
            padding: 16px 32px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .admin-info {
            display: flex;
            align-items: center;
        }

        .admin-info .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 12px;
            border: 2px solid #e2e8f0;
        }

        .admin-info span {
            font-weight: 600;
            color: #1e293b;
            font-size: 16px;
        }

        .logout-btn {
            background: #ef4444;
            color: #ffffff;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            transition: background-color 0.2s ease;
        }

        .logout-btn:hover {
            background: #dc2626;
        }

        .content #heading{
            font-size: 28px;
            padding: 24px 32px;
            position: relative;
            font-weight: 700;
            color: #1e293b;
        }

        .btns{
            display: none; /* Hide old buttons since we have top bar */
        }

        .hidden { display: none; }

    
        .toggle:checked + .drop-down-container {
            padding-top: 10px;
            transition: height .5s;
            padding-left: 20px;
            height: 260px;
            /* border-bottom: 2px solid orange; */
        }

        .toggle:checked +  .users{
            height: 140px;
        }
        .toggle:checked +  .notice{
            height: 180px;
        }
        .main-links:has(.toggle:checked) .sym1{
            transition: opacity .5s;
            opacity: 0;
        }
        .main-links:has(.toggle:checked) .sym2{
            transition: opacity .5s;
            opacity: 1;
            /* background-color: red; */
        }
       .main-links ul li {
    margin: 4px 0;
    border-radius: 6px;
    overflow: hidden;
}
        .main-links ul li:hover {
    background: #1e293b;
}
        
  .sidebar input[type="submit"] {
    background-color: transparent;
    border: none;
    color: #cbd5e1;
    font-size: 14px;
    width: 100%;
    padding: 8px 12px;
    cursor: pointer;
    text-align: left;
    border-radius: 6px;
    transition: all 0.2s ease;
}

    .toggle{
        display: none;
    }
        .content {
            /* flex: 1; */
            flex:1;
            position: relative;
            height: 98vh;
        }


        .content #heading{
            border-bottom: 2px solid orange;
            font-size: 32px;
            padding: 30px 50px;
            position: relative;
        }

        .btns{
            display: inline-block;
            padding:20px 20px 0 20px !important;
           font-weight: 700;
           position: absolute;
           right: 20px;
        }
        .btns a{
           font-size: 18px !important;
           text-decoration: none;
           
        }
        .hidden { display: none; }

        .main-container {
    min-height: 100vh;
}

.content {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

.copyright-container {
    width: 100%;
    background-color: #000f1f;
    color: white;
    text-align: center;
    padding: 12px 10px;
    font-size: 15px;
    letter-spacing: 1.2px;
    border-top: 2px solid rgb(255, 225, 0);
    margin-top: auto;
    position: relative;
}

.copyright-container a {
    color: #f2f2f2;
    text-decoration: none;
    margin: 0 5px;
}

.copyright-container a:hover {
    text-decoration: underline;
}

.copyright-container p {
    margin: 2px 0;
}

.main-links label {
    border-radius: 6px;
}

.main-links:hover label {
    background: #1e293b;
}

.main-links label i {
    margin-right: 10px;
    width: 18px;
    text-align: center;
    color: #94a3b8;
}
.main-links:hover label i {
    color: #fff;
}

    </style>
</head>
<body>
    <div class="main-container">
    <div class="sidebar">
        <form action="" method="get">
            <div class="admin-profile">
        <img src="assets/profileimg.jpeg" alt="" > <h2> ADMIN</h2>
        
            </div>
            <div class="dashboard-link">
               <label>
    <i class="fa-solid fa-chart-line"></i> Dashboard
    <span class="sym1">+</span> <span class="sym2">-</span>
</label>
            </div>
        <ul>
        <li class="main-links">
         <input type="submit" name="key" value="Manage Applications" class="menu-btn"></li>
        <li class="main-links">
     <input type="submit" name="key" value="Manage Complaints" class="menu-btn">
        </li>
            <li class="main-links"> 
           <label for="toggle3">
    <i class="fa-solid fa-users"></i> Manage Users
    <span class="sym1">+</span> <span class="sym2">-</span>
</label>
        <input type="checkbox" id="toggle3" class="toggle">
        <ul class="about-links drop-down-container users" >
            <li><input type="submit" name="key" value="Pending Requests"  ></li>
            <li><input type="submit" name="key" value="Approved Requests"  ></li>
            <li><input type="submit" name="key" value="Rejected Requests"  ></li>
            </ul>
            </li>
            <li class="main-links"> 
           <label for="toggle4">
    <i class="fa-bullhorn"></i> Manage Notice
    <span class="sym1">+</span> <span class="sym2">-</span>
</label>
        <input type="checkbox" id="toggle4" class="toggle">
        <ul class="about-links drop-down-container notice" >
            <li><input type="submit" name="key" value="View Notices"  ></li>
            <li><input type="submit" name="key" value="Add Notices"  ></li>
            <li><input type="submit" name="key" value="Update Notices"  ></li>
            <li><input type="submit" name="key" value="Delete Notices"  ></li>
            </ul>
            </li>
        </ul>
        </form>
    </div>
    
    <div class="content">
        <div class="top-bar">
            <div class="admin-info">
                <img src="assets/profileimg.jpeg" alt="Avatar" class="avatar">
                <span><?php echo isset($_SESSION['admin']) ? $_SESSION['admin'] : 'Admin'; ?></span>
            </div>
            <a href="admin.php?key=logout" class="logout-btn">Logout</a>
        </div>
        <h2 id="heading"><?php $pageTitle = isset($_GET['key']) && $_GET['key'] !== 'Dashboard' ? $_GET['key'] : 'Admin Dashboard'; echo $pageTitle; ?> <div class="btns"><a href="http://localhost/smartgram-portal/admin/admin.php?key=Dashboard" id="home-btn">Home</a> <a href="http://localhost/smartgram-portal/admin/admin.php?key=logout" id="logout-btn">Logout</a></div></h2>
        
       <?php
       if(isset($_GET['key'])){

        if($_GET['key']=='logout'){
            echo "<script>window.location.href='login.php';</script>";

              }


        if($_GET['key']=='Dashboard'){

            include 'dashboard.php';
              }

        // Unified Manage Applications Page (replaces all old certificate/document pages)
        if($_GET['key']=='Manage Applications'){
            include 'manage_applications.php';
        }

        if($_GET['key']=='Manage Complaints'){
    include 'manage_complaints.php';
}

        if($_GET['key']=='ViewApplication'){
            include 'view_application.php';
        }

           //    user_ids
       if($_GET['key']=='Pending Requests'){
        include 'manage_user.php';
          }
       if($_GET['key']=='Approved Requests'){
        include 'manage_user.php';
          }
       if($_GET['key']=='Rejected Requests'){
        include 'manage_user.php';
          }

        if($_GET['key']=='UserDetails'){
            include 'user_details.php';
        }

        //   notices

        if($_GET['key']=='View Notices'){
            include '../notice/view_notice.php';
              }
        if($_GET['key']=='Add Notices'){
            include '../notice/add_notice.php';
              }
           if($_GET['key']=='Update Notices'){
            include '../notice/update_notice.php';
              }
           if($_GET['key']=='Delete Notices'){
            include '../notice/Delete_notice.php';
              }

    }

    
       ?>
       
  <div class="copyright-container">
    <!-- footer social links container ends here -->
    <p>
      <a href="#">Terms & Conditions</a>| <a href="#">Privacy Policy</a>|
      <a href="#">Copyright Policy</a>| <a href="#">Hyperlink Policy</a>|<a href="#">Accessibility Statement</a>|
      <a href="#">Disclaimer</a>|
      <a href="#">Help</a>
    </p>
    <p class="credites">
      Designed & Developed by <strong>Yashodip Patil</strong>
    </p>
  </div>
    
    </div>
    </div>
    <script>
        function showTable(id) {
            document.querySelectorAll('.table-container').forEach(table => {
                table.classList.add('hidden');
            });
            document.getElementById(id).classList.remove('hidden');
        }
    </script>
</body>
</html>

