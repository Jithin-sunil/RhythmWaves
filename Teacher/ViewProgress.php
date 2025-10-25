<?php
include("../Assets/Connection/Connection.php");
session_start();

$teacherId = $_SESSION['tid'];

$userId = $_GET['uid'];
$courseId = $_GET['cid'];

// Fetch user and course details
$selUserCourse = "SELECT *
                  FROM tbl_user u
                  INNER JOIN tbl_booking b ON u.user_id = b.user_id
                  INNER JOIN tbl_course c ON b.course_id = c.course_id
                  INNER JOIN tbl_instrument i ON c.instrument_id = i.instrument_id
                  INNER JOIN tbl_teacher_course tc ON c.course_id = tc.course_id
                  INNER JOIN tbl_teacher t ON tc.teacher_id = t.teacher_id
                  WHERE u.user_id = '$userId' AND c.course_id = '$courseId' AND t.teacher_id = '$teacherId'";

$resUC = $Con->query($selUserCourse);
if ($resUC->num_rows == 0) {
    echo "<h3 align='center'>No progress data found for this student.</h3>";
    exit;
}
$dataUC = $resUC->fetch_assoc();
?>

<?php include 'Head.php'; ?>

<body>
    <!--================ Start View Student Progress Section =================-->
    <section class="view_student_progress_section section_gap_top">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="main_title text-center">
                        <h2 class="mb-3">Student Progress Report</h2>
                        <p>Track your student's learning progress in the course</p>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center mb-4">
                <div class="col-lg-8">
                    <div class="student_info_card text-center">
                        <h4 class="mb-0">
                            Student: <?php echo htmlspecialchars($dataUC['user_name']); ?> <br>
                            Email: <?php echo htmlspecialchars($dataUC['user_email']); ?> <br>
                            Course: <?php echo htmlspecialchars($dataUC['course_name']); ?> (<?php echo htmlspecialchars($dataUC['instrument_name']); ?>)
                        </h4>
                    </div>
                </div>
            </div>

            <?php
            $i = 0;
            $selLesson = "SELECT l.*, p.view_duration, p.last_position, p.completed, p.view_date
                           FROM tbl_lesson l
                           LEFT JOIN tbl_lesson_progress p 
                           ON l.lesson_id = p.lesson_id AND p.user_id = '$userId'
                           WHERE l.course_id = '$courseId'
                           ORDER BY l.lesson_order ASC";

            $resLesson = $Con->query($selLesson);
            if ($resLesson->num_rows > 0) { ?>
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="progress_table_card">
                        <div class="table_responsive">
                            <table class="student_progress_table">
                                <thead>
                                    <tr>
                                        <th>SI.No</th>
                                        <th>Lesson Name</th>
                                        <th>Lesson Order</th>
                                        <th>Video Duration (mins)</th>
                                        <th>Watched (mins)</th>
                                        <th>Progress (%)</th>
                                        <th>Status</th>
                                        <th>Last Viewed</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while ($row = $resLesson->fetch_assoc()) {
                                        $i++;
                                        $duration = ($row['view_duration'] ?? 0);
                                        $watched = ($row['last_position'] ?? 0);
                                        $progressPercent = ($duration > 0) ? round(($watched / $duration) * 100, 2) : 0;
                                        $status = ($row['completed'] == 1) ? "✅ Completed" : ($progressPercent > 0 ? "⏸ In Progress" : "⏳ Not Started");
                                        $statusClass = ($row['completed'] == 1) ? "status_complete" : (($progressPercent > 0) ? "status_progress" : "status_pending");
                                        $lastViewed = ($row['view_date'] != "") ? date("d-m-Y h:i A", strtotime($row['view_date'])) : "N/A";
                                    ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo htmlspecialchars($row['lesson_name']); ?></td>
                                        <td><?php echo $row['lesson_order']; ?></td>
                                        <td><?php echo round($duration / 60, 2); ?></td>
                                        <td><?php echo round($watched / 60, 2); ?></td>
                                        <td>
                                            <div class="progress_bar">
                                                <div class="progress_fill" style="width: <?php echo $progressPercent; ?>%;"></div>
                                            </div>
                                            <span class="progress_text"><?php echo $progressPercent; ?>%</span>
                                        </td>
                                        <td><span class="status_badge <?php echo $statusClass; ?>"><?php echo $status; ?></span></td>
                                        <td><?php echo $lastViewed; ?></td>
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
                    <div class="no_progress_card text-center">
                        <h4 class="mb-3">No Lessons Available</h4>
                        <p>No lessons available for this course.</p>
                        <a href="ViewEnrolledStudents.php" class="btn btn_primary">Back to Enrolled Students</a>
                    </div>
                </div>
            </div>
            <?php } ?>

            <div class="row justify-content-center mt-4">
                <div class="col-lg-8 text-center">
                    <a href="ViewEnrolledStudents.php" class="btn btn_back">⬅ Back to Enrolled Students</a>
                </div>
            </div>
        </div>
    </section>
    <!--================ End View Student Progress Section =================-->

    <?php include 'Foot.php'; ?>

    <style>
    .view_student_progress_section {
        padding: 80px 0;
        background-color: #f8f9fa;
    }

    .student_info_card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        padding: 30px;
        margin-bottom: 30px;
    }

    .student_info_card h4 {
        color: #333;
        line-height: 1.6;
    }

    .progress_table_card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-bottom: 30px;
    }

    .table_responsive {
        overflow-x: auto;
    }

    .student_progress_table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 0;
    }

    .student_progress_table th,
    .student_progress_table td {
        padding: 15px 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    .student_progress_table th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #333;
    }

    .student_progress_table tr:hover {
        background-color: #f8f9fa;
    }

    .progress_bar {
        width: 100px;
        height: 8px;
        background-color: #e9ecef;
        border-radius: 4px;
        overflow: hidden;
        margin-bottom: 5px;
    }

    .progress_fill {
        height: 100%;
        background: linear-gradient(90deg, #28a745, #20c997);
        transition: width 0.3s ease;
    }

    .progress_text {
        font-size: 14px;
        font-weight: 500;
        color: #333;
    }

    .status_badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        text-transform: uppercase;
    }

    .status_complete {
        background: #d4edda;
        color: #155724;
    }

    .status_progress {
        background: #fff3cd;
        color: #856404;
    }

    .status_pending {
        background: #f8d7da;
        color: #721c24;
    }

    .no_progress_card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        padding: 60px 40px;
        text-align: center;
    }

    .no_progress_card h4 {
        color: #333;
        margin-bottom: 10px;
    }

    .no_progress_card p {
        color: #666;
        margin-bottom: 30px;
    }

    .btn {
        padding: 10px 20px;
        border-radius: 5px;
        font-weight: 500;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s;
        display: inline-block;
    }

    .btn_primary {
        background: #667eea;
        color: #fff;
    }

    .btn_primary:hover {
        background: #5a6fd8;
    }

    .btn_back {
        background: #6c757d;
        color: #fff;
    }

    .btn_back:hover {
        background: #5a6268;
    }

    .text-center {
        text-align: center;
    }
    </style>
</body>
</html>