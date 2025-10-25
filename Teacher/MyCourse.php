<?php
include("../Assets/Connection/Connection.php");
session_start();

$teacherId = $_SESSION['tid']; 
?>

<?php include 'Head.php'; ?>

<body>
    <!--================ Start Teacher My Courses Section =================-->
    <section class="teacher_my_courses_section section_gap_top">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="main_title text-center">
                        <h2 class="mb-3">My Courses</h2>
                        <p>Manage your assigned courses and their lessons</p>
                    </div>
                </div>
            </div>

            <?php
            $selQry = "SELECT *
                       FROM tbl_teacher_course tc
                       INNER JOIN tbl_course c ON tc.course_id = c.course_id
                       INNER JOIN tbl_instrument i ON c.instrument_id = i.instrument_id
                       WHERE tc.teacher_id = '".$teacherId."'";

            $res = $Con->query($selQry);
            if($res->num_rows > 0) { ?>
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="teacher_courses_table_card">
                        <div class="table_responsive">
                            <table class="teacher_my_courses_table">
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
                                    $i = 0;
                                    while($data = $res->fetch_assoc()) {
                                        $i++;
                                    ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo htmlspecialchars($data['course_name']); ?></td>
                                        <td><?php echo htmlspecialchars($data['instrument_name']); ?></td>
                                        <td>$<?php echo $data['course_amount']; ?></td>
                                        <td><?php echo substr($data['course_description'], 0, 80) . (strlen($data['course_description']) > 80 ? '...' : ''); ?></td>
                                        <td class="action_cell">
                                            <a href="Lesson.php?cid=<?php echo $data['course_id']; ?>" class="btn btn_manage">Manage Lessons</a>
                                        </td>
                                    </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <?php } else { ?>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="no_courses_card text-center">
                        <h4 class="mb-3">No Courses Assigned Yet</h4>
                        <p>You don't have any courses assigned. Contact admin to get started.</p>
                        <a href="MyProfile.php" class="btn btn_primary">View Profile</a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </section>
    <!--================ End Teacher My Courses Section =================-->

    <?php include 'Foot.php'; ?>

    <style>
    .teacher_my_courses_section {
        padding: 80px 0;
        background-color: #f8f9fa;
    }

    .teacher_courses_table_card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-bottom: 30px;
    }

    .table_responsive {
        overflow-x: auto;
    }

    .teacher_my_courses_table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 0;
    }

    .teacher_my_courses_table th,
    .teacher_my_courses_table td {
        padding: 15px 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    .teacher_my_courses_table th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #333;
    }

    .teacher_my_courses_table tr:hover {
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

    .btn_manage {
        background: #28a745;
        color: #fff;
    }

    .btn_manage:hover {
        background: #218838;
    }

    .no_courses_card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        padding: 60px 40px;
        text-align: center;
    }

    .no_courses_card h4 {
        color: #333;
        margin-bottom: 10px;
    }

    .no_courses_card p {
        color: #666;
        margin-bottom: 30px;
    }

    .btn_primary {
        background: #667eea;
        color: #fff;
    }

    .btn_primary:hover {
        background: #5a6fd8;
    }

    .text-center {
        text-align: center;
    }
    </style>
</body>
</html>