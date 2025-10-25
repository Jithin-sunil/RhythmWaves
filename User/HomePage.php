<?php
include("../Assets/Connection/Connection.php");
session_start();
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

<?php
if (isset($_GET['courseid'])) {
    $courseId = $_GET['courseid'];
    $userId = $_SESSION['uid'] ?? 0;

    if ($userId == 0) {
        echo "<script>alert('Please login to enroll!'); window.location='../Guest/Login.php';</script>";
    } else {
        $enrollQry = "INSERT INTO tbl_booking (user_id, course_id, booking_date) 
                          VALUES ('$userId', '$courseId', CURDATE())";

        if ($Con->query($enrollQry) === TRUE) {
            $_SESSION['bid'] = $Con->insert_id;
            echo "<script>alert('Enrolled successfully!');
                  window.location='Payment.php';
                </script>";
        } else {
            echo "<script>alert('Error enrolling in course: " . $Con->error . "');</script>";
        }
    }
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

    <!--================ Start Home Banner Area =================-->
    <section class="home_banner_area">
        <div class="banner_inner">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="banner_content text-center">
                            <p class="text-uppercase">
                                Best online platform to learn musical instruments
                            </p>
                            <h2 class="text-uppercase mt-4 mb-5">
                                Master Rhythm Waves This Season
                            </h2>
                            <div>
                                <a href="Guest/User.php" class="primary-btn2 mb-3 mb-sm-0">Register</a>
                                <a href="Guest/Login.php" class="primary-btn ml-sm-3 ml-0">Login</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--================ End Home Banner Area =================-->

    <!--================ Start Feature Area =================-->
    <section class="feature_area section_gap_top" id="about">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="main_title">
                        <h2 class="mb-3">Awesome Feature</h2>
                        <p>
                            Replenish man have thing gathering lights yielding shall you
                        </p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single_feature">
                        <div class="icon"><span class="flaticon-student"></span></div>
                        <div class="desc">
                            <h4 class="mt-3 mb-2">Personalized Lessons</h4>
                            <p>
                                One make creepeth, man bearing theira firmament won't great
                                heaven
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="single_feature">
                        <div class="icon"><span class="flaticon-book"></span></div>
                        <div class="desc">
                            <h4 class="mt-3 mb-2">Online Instrument Courses</h4>
                            <p>
                                One make creepeth, man bearing theira firmament won't great
                                heaven
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="single_feature">
                        <div class="icon"><span class="flaticon-earth"></span></div>
                        <div class="desc">
                            <h4 class="mt-3 mb-2">Global Music Certification</h4>
                            <p>
                                One make creepeth, man bearing theira firmament won't great
                                heaven
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--================ End Feature Area =================-->

    <!--================ Start Popular Courses Area =================-->
    <div class="popular_courses" id="course">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="main_title">
                        <h2 class="mb-3">Our Popular Courses</h2>
                        <p>
                            Explore courses for all types of musical instruments
                        </p>
                    </div>
                </div>
            </div>
            <div class="row">
                <!-- single course -->
                <div class="col-lg-12">
                    <div class="owl-carousel active_course">
                        <?php
                        $selQry = "SELECT * FROM tbl_course c 
                                   INNER JOIN tbl_instrument i ON c.instrument_id = i.instrument_id ";
                        $row = $Con->query($selQry);
                        while ($data = $row->fetch_assoc()) {
                            ?>
                            <div class="single_course">
                                <div class="course_head">
                                    <img class="img-fluid"
                                        src="../Assets/Files/Instrument/<?php echo $data['instrument_pic'] ?>" alt="" />
                                </div>
                                <div class="course_content">

                                    <span class="price">₹<?php echo $data['course_amount']; ?></span>
                                    <span class="tag mb-4 d-inline-block">music</span>
                                    <h4 class="mb-3">
                                        <a
                                            href="course-details.php?courseid=<?php echo $data['course_id']; ?>"><?php echo $data['course_name']; ?></a>
                                    </h4>
                                    <p>
                                        <?php echo $data['course_description']; ?>
                                    </p>

                                    <div class="mt-3">
                                        <?php if (isset($_SESSION['uid'])) { ?>
                                            <a href="?courseid=<?php echo $data['course_id']; ?>"
                                                onclick="return confirm('Are you Sure To Continue you Need to Pay and admission fee to enroll?')"
                                                class="btn btn-primary">Enroll Now</a>
                                        <?php } else { ?>
                                            <a href="../Guest/Login.php" class="btn btn-primary">Login to Enroll</a>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--================ End Popular Courses Area =================-->

    <!--================ Start Testimonial Area =================-->
    <div class="testimonial_area section_gap">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="main_title">
                        <h2 class="mb-3">Learner Feedback</h2>
                        <p>
                            What our students say about Rhythm Waves
                        </p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="testi_slider owl-carousel">
                    <?php
                    $selRating = "SELECT * FROM tbl_user u 
                                  INNER JOIN tbl_rating r ON u.user_id = r.user_id 
                                  ORDER BY r.rating_datetime DESC LIMIT 6";
                    $ratingRow = $Con->query($selRating);
                    while ($ratingData = $ratingRow->fetch_assoc()) {
                        ?>
                        <div class="testi_item">
                            <div class="row">
                                <div class="col-lg-4 col-md-6">
                                    <img src="../Assets/Files/User/UserPic/<?php echo $ratingData['user_image'] ?? 'default.jpg'; ?>"
                                        alt="" />
                                </div>
                                <div class="col-lg-8">
                                    <div class="testi_text">
                                        <h4><?php echo $ratingData['user_name']; ?></h4>
                                        <p>
                                            <?php echo $ratingData['rating_content']; ?> - Rating:
                                            <?php echo $ratingData['rating_data']; ?>/5
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    <!--================ End Testimonial Area =================-->

    <!--================ Start footer Area  =================-->
    <footer class="footer-area section_gap">
        <div class="container">
            <div class="row">
                <div class="col-lg-2 col-md-6 single-footer-widget">
                    <h4>Top Courses</h4>
                    <ul>
                        <li><a href="#">Guitar Lessons</a></li>
                        <li><a href="#">Piano Mastery</a></li>
                        <li><a href="#">Drum Beats</a></li>
                        <li><a href="#">Violin Techniques</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 single-footer-widget">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="#">Instruments</a></li>
                        <li><a href="#">Teachers</a></li>
                        <li><a href="#">Bookings</a></li>
                        <li><a href="#">Terms of Service</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 single-footer-widget">
                    <h4>Features</h4>
                    <ul>
                        <li><a href="#">Live Sessions</a></li>
                        <li><a href="#">Video Lessons</a></li>
                        <li><a href="#">Progress Tracking</a></li>
                        <li><a href="#">Certifications</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 single-footer-widget">
                    <h4>Resources</h4>
                    <ul>
                        <li><a href="#">Music Guides</a></li>
                        <li><a href="#">Sheet Music</a></li>
                        <li><a href="#">Tutorials</a></li>
                        <li><a href="#">Community</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6 single-footer-widget">
                    <h4>Newsletter</h4>
                    <p>Stay tuned with the latest music courses and updates.</p>
                    <div class="form-wrap" id="mc_embed_signup">
                        <form target="_blank"
                            action="https://spondonit.us12.list-manage.com/subscribe/post?u=1462626880ade1ac87bd9c93a&amp;id=92a4423d01"
                            method="get" class="form-inline">
                            <input class="form-control" name="EMAIL" placeholder="Your Email Address"
                                onfocus="this.placeholder = ''" onblur="this.placeholder = 'Your Email Address'"
                                required="" type="email" />
                            <button class="click-btn btn btn-default">
                                <span>subscribe</span>
                            </button>
                            <div style="position: absolute; left: -5000px;">
                                <input name="b_36c4fd991d266f23781ded980_aefe40901a" tabindex="-1" value=""
                                    type="text" />
                            </div>

                            <div class="info"></div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="row footer-bottom d-flex justify-content-between">
                <p class="col-lg-8 col-sm-12 footer-text m-0 text-white">
                    <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                    Copyright &copy;
                    <script>document.write(new Date().getFullYear());</script> All rights reserved | Rhythm Waves is
                    made with <i class="ti-heart" aria-hidden="true"></i> by Rhythm Team
                    <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                </p>
                <div class="col-lg-4 col-sm-12 footer-social">
                    <a href="#"><i class="ti-facebook"></i></a>
                    <a href="#"><i class="ti-twitter"></i></a>
                    <a href="#"><i class="ti-dribbble"></i></a>
                    <a href="#"><i class="ti-linkedin"></i></a>
                </div>
            </div>
        </div>
    </footer>
    <!--================ End footer Area  =================-->


    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="../Assets/Templates/Main/js/jquery-3.2.1.min.js"></script>
    <script src="../Assets/Templates/Main/js/popper.js"></script>
    <script src="../Assets/Templates/Main/js/bootstrap.min.js"></script>
    <script src="../Assets/Templates/Main/vendors/nice-select/js/jquery.nice-select.min.js"></script>
    <script src="../Assets/Templates/Main/vendors/owl-carousel/owl.carousel.min.js"></script>
    <script src="../Assets/Templates/Main/js/owl-carousel-thumb.min.js"></script>
    <script src="../Assets/Templates/Main/js/jquery.ajaxchimp.min.js"></script>
    <script src="../Assets/Templates/Main/js/mail-script.js"></script>
    <!--gmaps Js-->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCjCGmQ0Uq4exrzdcL6rvxywDDOvfAu6eE"></script>
    <script src="../Assets/Templates/Main/js/gmaps.min.js"></script>
    <script src="../Assets/Templates/Main/js/theme.js"></script>
</body>

</html>