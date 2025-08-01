<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- The above 4 meta tags *must* come first in the head; any other head content must come *after* these tags -->

   

    <!-- Favicon -->
    <link rel="icon" href="img/core-img/favicon.ico">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <!-- Preloader -->
    <div class="preloader d-flex align-items-center justify-content-center">
        <div class="lds-ellipsis">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>

    <!-- ##### Header Area Start ##### -->
    <header class="header-area">
        <!-- Navbar Area -->
        <div class="oneMusic-main-menu">
            <div class="classy-nav-container breakpoint-off">
                <div class="container">
                    <!-- Menu -->
                    <?php include('user-menu.php'); ?>
                    
                    <?php
                        if(!isset($_SESSION['id'])){
                                header("Location:login.php");
                        }
                    ?>
                </div>
            </div>
        </div>
    </header>
    <!-- ##### Header Area End ##### -->

    <!-- ##### Breadcumb Area Start ##### -->
    <section class="breadcumb-area bg-img bg-overlay" style="background-image: url(img/songImg/NR.jpg);">
        <div class="bradcumbContent">
            <p>See what’s new</p>
            <h2>Latest songs</h2>
        </div>
    </section>
    <!-- ##### Breadcumb Area End ##### -->

    <!-- ##### Album Catagory Area Start ##### -->
    <section class="album-catagory section-padding-100-0">
        <div class="container">
           

                       <div class="row ">
 <?php
                include "connect.php";
                if(isset($_GET['songId']))
                {
                    $songId =  $_GET['songId'];
                    if(isset($_GET['like']))
                    {
                        $ql="insert into ratings (likes,disLike,songId) values('1','0','$songId')";
                        mysqli_query($con,$ql);
                    }
                       if(isset($_GET['dislike']))
                    {
                        $ql="insert into ratings (likes,disLike,songId) values('0','1','$songId')";
                        mysqli_query($con,$ql);
                    }
                }   
if(isset($_GET['catId']))
{
$q="select s.*,c.catName from songs s,categories c  where c.catId =s.catId and c.catId=".$_GET['catId'];

}
else{
$q="select s.*,c.catName from songs s,categories c  where c.catId =s.catId";
    }    $rs=mysqli_query($con,$q);
                            while($row =mysqli_fetch_array($rs))

                    {       
                        $songId = $row['songId'];

                        ?>
                <!-- Single Album -->
                 <div class="col-sm-4 ">
                   
                 <p>
                    <img src="photos/<?php print $row['imgFile'];?>" style="width:150px;" alt="">
                    </p>

                 <h5><?php print $row['songTitle'];?></h5>
                 <p><?php print $row['catName'];?></p>
                        
                        <audio controls>
                            <source src="songs/<?php print $row['file'];?>" type="audio/ogg">
                        </audio>
                
                        <?php
                
                $qlike = "select * from ratings where songid=$songId and likes=1";
                
                $rslike = mysqli_query($con,$qlike);
                $nlike = mysqli_num_rows($rslike);
                
                $qdisLike = "select * from ratings where songid=$songId and disLike=1";
                $rsdisLike = mysqli_query($con,$qdisLike);
                $ndisLike = mysqli_num_rows($rsdisLike);

                ?>

                <a href="songs/<?php print $row['file'];?>" download> Download</a><br>
                <a href="albums-music.php?songId=<?php print $row['songId'];?>&like=y">
                <img src="img/like.jpg" style="width:25px"></a> <?php echo $nlike; ?>
                
                  

                <a href="albums-music.php?songId=<?php print $row['songId'];?>&dislike=y">
                <img src="img/dislike.jpg" style="width:25px"></a> <?php echo $ndisLike; ?>
                
            </div>   
               
<?php } ?>



 
        </div>     
    
    </section>
   

  

   

    <!-- ##### All Javascript Script ##### -->
    <!-- jQuery-2.2.4 js -->
    <script src="js/jquery/jquery-2.2.4.min.js"></script>
    <!-- Popper js -->
    <script src="js/bootstrap/popper.min.js"></script>
    <!-- Bootstrap js -->
    <script src="js/bootstrap/bootstrap.min.js"></script>
    <!-- All Plugins js -->
    <script src="js/plugins/plugins.js"></script>
    <!-- Active js -->
    <script src="js/active.js"></script>
</body>

</html>