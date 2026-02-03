<?php
session_start();
if(!isset($_SESSION['admin'])){
 header("location:login.php");
 exit();
}

include("../config.php");

$result = mysqli_query($conn,"SELECT * FROM notices ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Notices</title>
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
background:linear-gradient(135deg,#0f172a,#1e40af);
padding:30px;
}

/* GLASS CONTAINER */

.container{
background:rgba(255,255,255,0.12);
backdrop-filter:blur(12px);
border-radius:20px;
padding:25px;
box-shadow:0 20px 40px rgba(0,0,0,.4);
color:white;
}

h2{
text-align:center;
margin-bottom:20px;
color:#93c5fd;
}

/* TABLE */

table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:12px;
text-align:center;
}

th{
background:rgba(255,255,255,0.2);
}

tr{
border-bottom:1px solid rgba(255,255,255,0.15);
}

img{
width:70px;
border-radius:10px;
}

/* DELETE BUTTON */

.delete{
background:#ef4444;
color:white;
padding:6px 12px;
border-radius:8px;
text-decoration:none;
font-size:13px;
font-weight:600;
transition:.3s;
}

.delete:hover{
background:#dc2626;
}

/* BACK */

.back{
display:inline-block;
margin-top:15px;
color:#93c5fd;
text-decoration:none;
}

@media(max-width:768px){
table{
font-size:12px;
}
}

</style>

</head>

<body>

<div class="container">

<h2>Manage Notices</h2>

<table>

<tr>
<th>ID</th>
<th>Image</th>
<th>Title</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<?php if($row['image']!=""){ ?>
<img src="../uploads/<?php echo $row['image']; ?>">
<?php } ?>
</td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['notice_date']; ?></td>

<td>
<a href="delete_notice.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure you want to delete this notice?')"
class="delete">Delete</a>
</td>

</tr>

<?php } ?>

</table>

<a href="dashboard.php" class="back">⬅ Back to Dashboard</a>

</div>

</body>
</html>