<?php
include("../Assets/Connection/Connection.php");
session_start();

$teacherId = $_SESSION['tid'];

// Get teacher district
$selTeacher = "SELECT d.district_id 
               FROM tbl_teacher t 
               INNER JOIN tbl_place p ON t.place_id = p.place_id 
               INNER JOIN tbl_district d ON p.district_id = d.district_id 
               WHERE t.teacher_id = '".$teacherId."'";
$resTeacher = $Con->query($selTeacher);
$teacherData = $resTeacher->fetch_assoc();
$teacherDistrict = $teacherData['district_id'];
?>

<?php include 'Head.php'; ?>

<body>
    <!--================ Start Enrolled Students Section =================-->
    <section class="enrolled_students_section section_gap_top">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="main_title text-center">
                        <h2 class="mb-3">Enrolled Students (Your District)</h2>
                        <p>View students enrolled in your courses from your district</p>
                    </div>
                </div>
            </div>

            <?php
            $i = 0;
            $selQry = "SELECT DISTINCT *
                       FROM tbl_booking b
                       INNER JOIN tbl_user u ON b.user_id = u.user_id
                       INNER JOIN tbl_place p ON u.place_id = p.place_id
                       INNER JOIN tbl_district d ON p.district_id = d.district_id
                       INNER JOIN tbl_course c ON b.course_id = c.course_id
                       INNER JOIN tbl_instrument i ON c.instrument_id = i.instrument_id
                       INNER JOIN tbl_teacher_course tc ON c.course_id = tc.course_id
                       INNER JOIN tbl_teacher t ON tc.teacher_id = t.teacher_id
                       WHERE b.booking_status IN (1,2)
                       AND d.district_id = '".$teacherDistrict."'
                       AND t.teacher_id = '".$teacherId."'";

            $res = $Con->query($selQry);
            if($res->num_rows > 0){ ?>
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="students_table_card">
                        <div class="table_responsive">
                            <table class="enrolled_students_table">
                                <thead>
                                    <tr>
                                        <th>SI.No</th>
                                        <th>Student Name</th>
                                        <th>Email</th>
                                        <th>Contact</th>
                                        <th>District</th>
                                        <th>Place</th>
                                        <th>Course</th>
                                        <th>Instrument</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while($row = $res->fetch_assoc()){
                                        $i++;
                                        $statusText = ($row['booking_status'] == 1) ? "Enrolled (Fee Paid)" : "Fully Paid";
                                        $statusClass = ($row['booking_status'] == 1) ? "status_enrolled" : "status_paid";
                                    ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['user_email']); ?></td>
                                        <td><?php echo htmlspecialchars($row['user_contact']); ?></td>
                                        <td><?php echo htmlspecialchars($row['district_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['place_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['course_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['instrument_name']); ?></td>
                                        <td><span class="status_badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span></td>
                                        <td class="action_cell">
                                            <a href="ViewProgress.php?uid=<?php echo $row['user_id']; ?>&cid=<?php echo $row['course_id']; ?>" class="btn btn_view btn_sm">View Progress</a>
                                            <a href="Chat.php?userId=<?php echo $row['user_id']; ?>" class="btn btn_chat btn_sm">Chat</a>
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
                    <div class="no_students_card text-center">
                        <h4 class="mb-3">No Enrolled Students</h4>
                        <p>No enrolled students from your district yet.</p>
                        <a href="MyCourses.php" class="btn btn_primary">View My Courses</a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </section>
    <!--================ End Enrolled Students Section =================-->

    <?php include 'Foot.php'; ?>

    <style>
    .enrolled_students_section {
        padding: 80px 0;
        background-color: #f8f9fa;
    }

    .students_table_card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-bottom: 30px;
    }

    .table_responsive {
        overflow-x: auto;
    }

    .enrolled_students_table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 0;
    }

    .enrolled_students_table th,
    .enrolled_students_table td {
        padding: 15px 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    .enrolled_students_table th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #333;
    }

    .enrolled_students_table tr:hover {
        background-color: #f8f9fa;
    }

    .status_badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        text-transform: uppercase;
    }

    .status_enrolled {
        background: #fff3cd;
        color: #856404;
    }

    .status_paid {
        background: #d4edda;
        color: #155724;
    }

    .action_cell {
        white-space: nowrap;
    }

    .btn {
        padding: 6px 12px;
        border-radius: 5px;
        font-weight: 500;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s;
        display: inline-block;
        margin-right: 5px;
    }

    .btn_sm {
        font-size: 14px;
    }

    .btn_view {
        background: #28a745;
        color: #fff;
    }

    .btn_view:hover {
        background: #218838;
    }

    .btn_chat {
        background: #667eea;
        color: #fff;
    }

    .btn_chat:hover {
        background: #5a6fd8;
    }

    .no_students_card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        padding: 60px 40px;
        text-align: center;
    }

    .no_students_card h4 {
        color: #333;
        margin-bottom: 10px;
    }

    .no_students_card p {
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