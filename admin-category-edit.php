
<?php
include 'connect.php';

$q="select * from   categories where catId=" . $_GET['catId'];
$rs=mysqli_query($con,$q);
$row =mysqli_fetch_array($rs);
                            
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
                        <h3>category - Edit </h3>
                        <!-- Login Form -->
                        <div class="login-form">
                       
                        <form action="admin-category-edit-code.php" enctype="multipart/form-data" method="post">
                                    <input type="hidden" class="form-control" name="catId" value="<?php echo $row['catId']?>" id="exampleInputPassword1" placeholder="Enter Category Name">
                               
                                <div class="form-group">
                                    <label for="exampleInputPassword1">name</label>
                                    <input type="text" class="form-control" name="catName" value="<?php echo $row['catName']?>" id="exampleInputPassword1" placeholder="Enter Category Name">
                                </div>

                                 <div class="form-group">
                                    <label for="exampleInputPassword1">img</label>
                                    <input type="file" class="form-control" name="catImg"  id="exampleInputPassword1" placeholder="Enter Category img">
                                </div>



                                <button type="submit" class="btn oneMusic-btn mt-30">Add</button>
                            </form>

                        
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ##### Login Area End ##### -->
    <?php include 'footer.php'; ?>
