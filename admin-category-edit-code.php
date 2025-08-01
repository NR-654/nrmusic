<?php
include("connect.php");


$catId=$_POST['catId'];
$catName=$_POST['catName'];
$Img = "category/".$_FILES['catImg']['name'];
move_uploaded_file($_FILES['catImg']['tmp_name'],$Img); 


$q = "update categories set catName='$catName',catImg='$Img' where catId=$catId";

mysqli_query($con,$q);

?>