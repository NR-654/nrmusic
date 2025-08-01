<?php
include 'connect.php';
if (isset($_GET['catId'] ))
{

    $catId=$_GET['catId'];
    $qd="delete from categories where catId='$catId'";
    mysqli_query($con,$qd);

}
?>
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
                    <?php include('admin-menu.php'); ?>
                </div>
            </div>
        </div>
    </header>
    <!-- ##### Header Area End ##### -->

    <!-- ##### Breadcumb Area Start ##### -->
    <section class="breadcumb-area bg-img bg-overlay" style="background-image: url(img/bg-img/breadcumb3.jpg);">
        <div class="bradcumbContent">
            <p>Admin-side</p>
            <h2>Category</h2>
        </div>
    </section>
    <!-- ##### Breadcumb Area End ##### -->

    <!-- ##### Login Area Start ##### -->
    <section class="login-area section-padding-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-8">
                    <div class="login-content">
                        <h3>category - View </h3>
                        <!-- Login Form -->
                        <div class="login-form">
                           <table class="table">
                            
                           <tr>
                                <td>cat-Name</td>
                                <td>cat-Img</td>
                                <td>Option</td>
                            </tr>
                            <?php

                            $q="select * from   categories";
                            $rs=mysqli_query($con,$q);
                            while($row =mysqli_fetch_array($rs))
                            {
                                ?>
                            <tr>
                                <td><?php print $row['catName'];?></td>
                                <td><img src="<?php print $row['catImg'];?>" /></td>
                                <td>
                                    <a href="admin-category-edit.php?catId=<?php print $row["catId"]; ?>">  Edit </a>
                                    
                                      ||
                                    <a href="admin-category-view.php?catId=<?php print $row["catId"]; ?>">  Delete</a></td>
                            </tr>
                            <?php } ?>
                           </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ##### Login Area End ##### -->

   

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