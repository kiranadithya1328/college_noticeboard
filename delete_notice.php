<?php
session_start();

if(!isset($_SESSION['admin'])){
 header("Location: login.php");
 exit();
}

include("../config.php");

if(isset($_GET['id'])){

$id = intval($_GET['id']);

$query = "DELETE FROM notices WHERE id='$id'";

if(mysqli_query($conn, $query)){
 header("Location: manage_notice.php");
 exit();
}else{
 echo "Delete Error!";
}

}
?>