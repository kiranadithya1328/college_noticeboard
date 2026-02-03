<?php
session_start();

if(!isset($_SESSION['admin'])){
 header("location:login.php");
 exit();
}

include("../config.php");

$msg="";

if(isset($_POST['add'])){

$title = $_POST['title'];
$desc = $_POST['description'];
$date = date("Y-m-d");

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

if($image!=""){
 move_uploaded_file($tmp,"../uploads/".$image);
}

mysqli_query($conn,"INSERT INTO notices(title,description,image,notice_date)
VALUES('$title','$desc','$image','$date')");

$msg="Notice Added Successfully";
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Add Notice</title>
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
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#0f172a,#1e40af);
}

/* GLASS FORM */

.form-box{
width:420px;
padding:30px;
background:rgba(255,255,255,0.15);
backdrop-filter:blur(12px);
border-radius:20px;
box-shadow:0 20px 40px rgba(0,0,0,.4);
color:white;
}

.form-box h2{
text-align:center;
margin-bottom:20px;
color:#93c5fd;
}

/* INPUT */

input,textarea{
width:100%;
padding:12px;
border:none;
border-radius:10px;
outline:none;
margin-bottom:12px;
background:rgba(255,255,255,0.2);
color:white;
}

textarea{
resize:none;
height:100px;
}

/* BUTTON */

button{
width:100%;
padding:12px;
border:none;
border-radius:12px;
background:linear-gradient(135deg,#2563eb,#1e40af);
color:white;
font-weight:600;
cursor:pointer;
transition:.3s;
}

button:hover{
transform:scale(1.05);
}

/* MESSAGE */

.msg{
text-align:center;
color:#4ade80;
margin-bottom:10px;
}

/* BACK */

.back-btn{
display:block;
text-align:center;
margin-top:15px;
color:#93c5fd;
text-decoration:none;
}

</style>

</head>

<body>

<div class="form-box">

<h2>Add New Notice</h2>

<?php if($msg!=""){ ?>
<div class="msg"><?php echo $msg; ?></div>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="title" placeholder="Notice Title" required>

<textarea name="description" placeholder="Notice Description" required></textarea>

<input type="file" name="image">

<button name="add">Publish Notice</button>

</form>

<a href="dashboard.php" class="back-btn">⬅ Back To Dashboard</a>

</div>

</body>
</html>