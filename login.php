<?php
session_start();

if(isset($_SESSION['admin'])){
 header("location:dashboard.php");
 exit();
}

$error = "";

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = $_POST['password'];

$admin_user = "admin";
$admin_pass = "tvk2026";   // CHANGE PASSWORD HERE

if($username==$admin_user && $password==$admin_pass){

$_SESSION['admin'] = true;
header("Location: dashboard.php");
exit();

}else{

$error = "Invalid Login Details";

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#0f172a,#1e40af);
}

/* GLASS CARD */

.login-box{
width:360px;
padding:35px;
background:rgba(255,255,255,0.15);
backdrop-filter:blur(12px);
border-radius:20px;
box-shadow:0 20px 40px rgba(0,0,0,.4);
color:white;
text-align:center;
}

.login-box h2{
margin-bottom:20px;
color:#93c5fd;
}

/* INPUT */

input{
width:100%;
padding:12px;
border:none;
outline:none;
border-radius:10px;
margin-bottom:15px;
background:rgba(255,255,255,0.2);
color:white;
}

input::placeholder{
color:#ddd;
}

/* BUTTON */

button{
width:100%;
padding:12px;
border:none;
border-radius:12px;
background:linear-gradient(135deg,#2563eb,#1e40af);
color:white;
font-size:16px;
font-weight:600;
cursor:pointer;
transition:.3s;
}

button:hover{
transform:scale(1.05);
}

/* ERROR */

.error{
color:#f87171;
margin-bottom:10px;
font-size:14px;
}

.back-btn{
position:fixed;
top:20px;
left:20px;
background:#2563eb;
color:white;
padding:10px 18px;
border-radius:25px;
text-decoration:none;
font-weight:600;
box-shadow:0 6px 15px rgba(37,99,235,0.4);
transition:0.3s;
z-index:999;
}

.back-btn:hover{
background:#1e40af;
transform:translateY(-2px);
}

.back-btn{
animation:slideIn .5s ease;
}

@keyframes slideIn{
from{left:-100px;opacity:0;}
to{left:20px;opacity:1;}
}

</style>

</head>

<body>
<a href="../index.php" class="back-btn">⬅ Back to Home</a>

<div class="login-box">

<h2>ADMIN LOGIN</h2>

<?php if($error!=""){ ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<input type="text" name="username" placeholder="Admin Username" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">LOGIN</button>

</form>

</div>

</body>
</html>