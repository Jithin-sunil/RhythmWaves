<?php
include("../Assets/Connection/Connection.php");

?>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['uid']) || empty($_SESSION['uid'])) {
    ?>
    <script>
        window.location = "../Guest/Login.php";
    </script>
    <?php
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="icon" href="../Assets/Templates/Main/img/favicon.png" type="image/png" />
    <title>Rhythm Waves</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../Assets/Templates/Main/css/bootstrap.css" />
    <link rel="stylesheet" href="../Assets/Templates/Main/css/flaticon.css" />
    <link rel="stylesheet" href="../Assets/Templates/Main/css/themify-icons.css" />
    <link rel="stylesheet" href="../Assets/Templates/Main/vendors/owl-carousel/owl.carousel.min.css" />
    <link rel="stylesheet" href="../Assets/Templates/Main/vendors/nice-select/css/nice-select.css" />
    <!-- main css -->
    <link rel="stylesheet" href="../Assets/Templates/Main/css/style.css" />
</head>

<body>
    <!--================ Start Header Menu Area =================-->
    <header class="header_area">
        <div class="main_menu">
            <div class="search_input" id="search_input_box">
                <div class="container">
                    <form class="d-flex justify-content-between" method="" action="">
                        <input type="text" class="form-control" id="search_input" placeholder="Search Here" />
                        <button type="submit" class="btn"></button>
                        <span class="ti-close" id="close_search" title="Close Search"></span>
                    </form>
                </div>
            </div>

            <nav class="navbar navbar-expand-lg navbar-light">
                <div class="container">
                    <!-- Brand and toggle get grouped for better mobile display -->
                    <a class="navbar-brand logo_h" href="HomePage.php"><img src="../Assets/Templates/Main/img/logo.png"
                            alt="" /></a>
                    <button class="navbar-toggler" type="button" data-toggle="collapse"
                        data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="icon-bar"></span> <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <!-- Collect the nav links, forms, and other content for toggling -->
                    <div class="collapse navbar-collapse offset" id="navbarSupportedContent">
                        <ul class="nav navbar-nav menu_nav ml-auto">
                            <li class="nav-item active">
                                <a class="nav-link" href="HomePage.php">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="MyProfile.php">MyProfile</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="ViewCourse.php">View Courses</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="MyCourse.php">My Course</a>
                            </li>
                             <li class="nav-item">
                                <a class="nav-link" href="ChatList.php">Chat</a>
                            </li>
                             <li class="nav-item">
                                <a class="nav-link" href="Rating.php">Rating</a>
                            </li>
                             <li class="nav-item">
                                <a class="nav-link" href="Complaint.php">My Complaint</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="../Guest/Logout.php">Logout</a>
                            </li>

                        </ul>
                    </div>
                </div>
            </nav>
        </div>
    </header>
    <!--================ End Header Menu Area =================-->

    <div align="center">