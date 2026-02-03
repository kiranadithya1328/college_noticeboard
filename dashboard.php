<?php
session_start();

/* SIMPLE SECURITY CHECK */
if(!isset($_SESSION['admin'])){
 header("location:login.php");
 exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<title>Admin Dashboard</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

/* BACKGROUND */

body{
min-height:100vh;
background:linear-gradient(135deg,#0f172a,#1e3a8a);
display:flex;
}

/* SIDEBAR */

.sidebar{
width:240px;
background:rgba(255,255,255,0.1);
backdrop-filter:blur(12px);
padding:20px;
color:white;
position:fixed;
height:100%;
}

.sidebar h2{
text-align:center;
margin-bottom:25px;
color:#60a5fa;
}

.sidebar a{
display:block;
padding:12px;
color:white;
text-decoration:none;
border-radius:8px;
margin-bottom:10px;
transition:.3s;
}

.sidebar a:hover{
background:rgba(255,255,255,0.15);
}

/* MAIN AREA */

.main{
margin-left:260px;
padding:30px;
width:100%;
}

/* TOP BAR */

.topbar{
background:rgba(255,255,255,0.15);
backdrop-filter:blur(10px);
padding:15px 25px;
border-radius:14px;
display:flex;
justify-content:space-between;
align-items:center;
color:white;
box-shadow:0 10px 30px rgba(0,0,0,.3);
}

.logout-btn{
background:#ef4444;
padding:8px 16px;
border-radius:20px;
text-decoration:none;
color:white;
font-weight:600;
}

.logout-btn:hover{
background:#dc2626;
}

/* DASHBOARD GRID */

.dashboard-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
gap:20px;
margin-top:30px;
}

/* CARD */

.card{
background:rgba(255,255,255,0.15);
backdrop-filter:blur(12px);
padding:25px;
border-radius:18px;
color:white;
box-shadow:0 10px 25px rgba(0,0,0,.3);
transition:.3s;
}

.card:hover{
transform:translateY(-8px);
}

.card h3{
font-size:18px;
color:#93c5fd;
}

.card p{
font-size:26px;
margin-top:10px;
font-weight:600;
}

/* ACTION BUTTONS */

.action-box{
margin-top:30px;
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:15px;
}

.action-btn{
background:linear-gradient(135deg,#2563eb,#1e40af);
color:white;
padding:14px;
border-radius:12px;
text-decoration:none;
text-align:center;
font-weight:600;
transition:.3s;
box-shadow:0 10px 20px rgba(0,0,0,.3);
}

.action-btn:hover{
transform:scale(1.05);
}

/* MOBILE */

@media(max-width:768px){

.sidebar{
width:100%;
height:auto;
position:relative;
}

.main{
margin-left:0;
}

}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<h2>ADMIN PANEL</h2>

<a href="dashboard.php">🏠 Dashboard</a>
<a href="add_notice.php">➕ Add Notice</a>
<a href="manage_notice.php">📄 View Notices</a>

</div>

<!-- MAIN -->

<div class="main">

<!-- TOP BAR -->

<div class="topbar">

<h3>Welcome Admin 👋</h3>

<a href="logout.php" class="logout-btn">Logout</a>

</div>

<!-- DASHBOARD STATS -->

<div class="dashboard-grid">

<div class="card">
<h3>Total Notices</h3>
<p>12</p>
</div>

<div class="card">
<h3>Active Users</h3>
<p>240</p>
</div>

<div class="card">
<h3>Departments</h3>
<p>6</p>
</div>

<div class="card">
<h3>Website Visits</h3>
<p>1.2K</p>
</div>

</div>

<!-- QUICK ACTIONS -->

<div class="action-box">

<a href="add_notice.php" class="action-btn">➕ Add New Notice</a>

<a href="manage_notice.php" class="action-btn">📋 Manage Notices</a>

<a href="../index.php" class="action-btn">🌐 Open Website</a>

</div>

</div>

</body>
</html>