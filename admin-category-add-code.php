<?php
include("connect.php");


$catName=$_POST['catName'];
$Img = "category/".$_FILES['catImg']['name'];
move_uploaded_file($_FILES['catImg']['tmp_name'],$Img); 


$q = "insert into categories(catName,catImg) values('$catName','$Img')";

mysqli_query($con,$q);
?>