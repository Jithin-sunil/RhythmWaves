<?php
include("../Assets/Connection/Connection.php");
session_start();

if(isset($_GET['courseid']))
{
    $courseId = $_GET['courseid'];
    $userId = $_SESSION['uid'];

    $enrollQry = "INSERT INTO tbl_booking (user_id, course_id, booking_date) 
                  VALUES ('$userId', '$courseId', CURDATE())";

    if ($Con->query($enrollQry) === TRUE) {
      $_SESSION['bid']=$Con->insert_id;
        echo "<script>alert('Enrolled successfully!');
          window.location='Payment.php';
        </script>";
    } else {
        echo "<script>alert('Error enrolling in course: " . $Con->error . "');</script>";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Courses - Rhythm Waves</title>
    <?php include 'Head.php'; ?>
</head>
<body>
    <!--================ Start View Courses Section =================-->
    <section class="view_courses_section section_gap_top">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="main_title text-center">
                        <h2 class="mb-3">Available Courses</h2>
                        <p>Explore our comprehensive music courses for various instruments</p>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="courses_list_card">
                        <div class="table_responsive">
                            <table class="view_courses_table">
                                <thead>
                                    <tr>
                                        <th>SI.NO</th>
                                        <th>Course Name</th>
                                        <th>Instrument</th>
                                        <th>Amount</th>
                                        <th>Description</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $selQry = "SELECT * FROM tbl_course c 
                                               INNER JOIN tbl_instrument i ON c.instrument_id = i.instrument_id";
                                    $i = 0;
                                    $row = $Con->query($selQry);
                                    if($row->num_rows > 0){
                                        while ($data = $row->fetch_assoc()) {
                                            $i++;
                                    ?>
                                    <tr>
                                        <td><?php echo $i ?></td>
                                        <td><?php echo $data['course_name'] ?></td>
                                        <td><?php echo $data['instrument_name'] ?></td>
                                        <td>$<?php echo $data['course_amount'] ?></td>
                                        <td><?php echo substr($data['course_description'], 0, 80) . (strlen($data['course_description']) > 80 ? '...' : ''); ?></td>
                                        <td class="action_cell">
                                            <?php if (isset($_SESSION['uid'])) { ?>
                                                <a href="ViewCourse.php?courseid=<?php echo $data['course_id'] ?>" 
                                                   onclick="return confirm('Are you Sure To Continue you Need to Pay and admission fee to enroll?')" 
                                                   class="btn btn_enroll">Enroll Now</a>
                                            <?php } else { ?>
                                                <a href="login.php" class="btn btn_login">Login to Enroll</a>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                    <?php
                                        }
                                    } else { ?>
                                    <tr>
                                        <td colspan="6" class="text-center no_data">No courses available at the moment.</td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--================ End View Courses Section =================-->

    <?php include 'Foot.php'; ?>

    <style>
    .view_courses_section {
        padding: 80px 0;
        background-color: #f8f9fa;
    }

    .courses_list_card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-bottom: 30px;
    }

    .table_responsive {
        overflow-x: auto;
    }

    .view_courses_table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 0;
    }

    .view_courses_table th,
    .view_courses_table td {
        padding: 15px 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    .view_courses_table th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #333;
    }

    .view_courses_table tr:hover {
        background-color: #f8f9fa;
    }

    .action_cell {
        white-space: nowrap;
    }

    .btn {
        padding: 8px 16px;
        border-radius: 5px;
        font-weight: 500;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s;
        display: inline-block;
    }

    .btn_enroll {
        background: #667eea;
        color: #fff;
    }

    .btn_enroll:hover {
        background: #5a6fd8;
    }

    .btn_login {
        background: #6c757d;
        color: #fff;
    }

    .btn_login:hover {
        background: #5a6268;
    }

    .no_data {
        color: #666;
        font-style: italic;
        padding: 40px;
    }

    .text-center {
        text-align: center;
    }
    </style>
</body>
</html>