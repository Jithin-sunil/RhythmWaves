<?php
session_start();
include("../Assets/Connection/Connection.php");

$userId = $_SESSION['uid'];

// Fetch the user's place and district
$selUser = "SELECT p.district_id FROM tbl_user u 
            INNER JOIN tbl_place p ON u.place_id = p.place_id 
            WHERE u.user_id = '$userId'";
$resUser = $Con->query($selUser);
$userData = $resUser->fetch_assoc();
$userDistrict = $userData['district_id'];

// Fetch the user's active course (after enrollment payment)
$selCourseQry = "SELECT c.course_id, c.course_name, i.instrument_name
                 FROM tbl_booking b
                 INNER JOIN tbl_course c ON b.course_id = c.course_id
                 INNER JOIN tbl_instrument i ON c.instrument_id = i.instrument_id
                 WHERE b.user_id = '$userId' AND b.booking_status IN (1,2)
                 ORDER BY b.booking_id DESC LIMIT 1";
$resCourse = $Con->query($selCourseQry);

$hasActiveCourse = $resCourse->num_rows > 0;
if($hasActiveCourse){
    $courseData = $resCourse->fetch_assoc();
    $courseId = $courseData['course_id'];
} 

// Find teacher assigned to this course in the user's district
$teacherId = 0;
$teacherName = '';
if($hasActiveCourse){
    $teacherQry = "SELECT t.teacher_id, t.teacher_name 
                   FROM tbl_teacher_course tc
                   INNER JOIN tbl_teacher t ON tc.teacher_id = t.teacher_id
                   INNER JOIN tbl_place p ON t.place_id = p.place_id
                   INNER JOIN tbl_district d ON p.district_id = d.district_id
                   WHERE tc.course_id = '$courseId' AND d.district_id = '$userDistrict'";
    $resTeacher = $Con->query($teacherQry);
    if($resTeacher->num_rows > 0){
        $teacher = $resTeacher->fetch_assoc();
        $teacherId = $teacher['teacher_id'];
        $teacherName = $teacher['teacher_name'];
    }
}
?>

<?php include 'Head.php'; ?>

<body>
    

    <!--================ Start My Classes Section =================-->
    <section class="my_classes_section section_gap_top">
        <div class="container">
            <?php if(!$hasActiveCourse){ ?>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="no_active_course_card text-center">
                        <h4 class="mb-3">No Active Course</h4>
                        <p>You have no active course or haven't paid the enrollment fee yet. Start by enrolling in a course.</p>
                        <a href="MyCourses.php" class="btn btn_primary">View My Courses</a>
                        <a href="courses.php" class="btn btn_secondary ml-2">Browse Courses</a>
                    </div>
                </div>
            </div>
            <?php } else { ?>
            <div class="row justify-content-center mb-4">
                <div class="col-lg-10">
                    <div class="course_header text-center">
                        <h2 class="mb-3">My Classes</h2>
                        <p class="course_info"><?php echo $courseData['course_name']; ?> (<?php echo $courseData['instrument_name']; ?>)</p>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="classes_table_card">
                        <div class="table_responsive">
                            <table class="my_classes_table">
                                <thead>
                                    <tr>
                                        <th>SI.No</th>
                                        <th>Lesson Name</th>
                                        <th>Video</th>
                                        <th>Content</th>
                                        <th>Order</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 0;
                                    $selLessonQry = "SELECT * FROM tbl_lesson WHERE course_id = '$courseId' ORDER BY lesson_order ASC";
                                    $resLesson = $Con->query($selLessonQry);

                                    if($resLesson->num_rows > 0){
                                        while($row = $resLesson->fetch_assoc()){
                                            $i++;
                                            $progressQry = "SELECT * FROM tbl_lesson_progress WHERE user_id='$userId' AND lesson_id='".$row['lesson_id']."'";
                                            $progressRes = $Con->query($progressQry);
                                            $progress = $progressRes->fetch_assoc();
                                            $lastPos = $progress['last_position'] ?? 0;
                                            $completed = $progress['completed'] ?? 0;
                                            $statusText = $completed ? "✅ Completed" : ($lastPos > 0 ? "⏸ In Progress" : "⏳ Not Started");
                                            $statusClass = $completed ? "status_complete" : ($lastPos > 0 ? "status_progress" : "status_pending");
                                    ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $row['lesson_name']; ?></td>
                                        <td class="video_cell">
                                            <?php if(!empty($row['lesson_video'])) { 
                                                $videoId = "video_" . $row['lesson_id'];
                                            ?>
                                                <video id="<?php echo $videoId; ?>" class="lesson_video" controls 
                                                       onplay="setupVideoTracking('<?php echo $videoId; ?>', <?php echo $row['lesson_id']; ?>, <?php echo $lastPos; ?>)">
                                                    <source src="../Assets/Files/LessonVideos/<?php echo $row['lesson_video']; ?>" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>
                                            <?php } else { echo "No Video Available"; } ?>
                                        </td>
                                        <td><?php echo nl2br($row['lesson_content']); ?></td>
                                        <td><?php echo $row['lesson_order']; ?></td>
                                        <td><span class="status_badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span></td>
                                        <td class="action_cell">
                                            <?php if($teacherId > 0){ ?>
                                                <a href="Chat.php?teacherId=<?php echo $teacherId; ?>" class="btn btn_secondary btn_sm">Chat with <?php echo $teacherName; ?></a>
                                            <?php } else { echo "No Assigned Teacher"; } ?>
                                        </td>
                                    </tr>
                                    <?php
                                        }
                                    } else {
                                    ?>
                                    <tr><td colspan="7" class="text-center">No lessons added yet for this course.</td></tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </section>
    <!--================ End My Classes Section =================-->

    <?php include 'Foot.php'; ?>

    <script src="../Assets/JQ/jQuery.js"></script>
    <script>
    function saveProgress(lessonId, position, duration, completed) {
        $.ajax({
            url: "../Assets/AjaxPages/AjaxLessonProgress.php",
            type: "POST",
            data: {
                lesson_id: lessonId,
                position: position,
                duration: duration,
                completed: completed
            }
        });
    }

    function setupVideoTracking(videoId, lessonId, lastPosition) {
        const video = document.getElementById(videoId);
        let lastSave = 0;
        video.currentTime = lastPosition;
        video.addEventListener("timeupdate", function() {
            const position = video.currentTime;
            const duration = video.duration;
            if (Math.floor(position) % 5 === 0 && Math.floor(position) !== lastSave) {
                lastSave = Math.floor(position);
                saveProgress(lessonId, position, duration, 0);
            }
            if (video.currentTime >= duration - 1) {
                saveProgress(lessonId, duration, duration, 1);
            }
        });
    }
    </script>

    <style>
    .my_classes_section {
        padding: 80px 0;
        background-color: #f8f9fa;
    }

    .course_header h2 {
        color: #333;
        font-weight: 600;
    }

    .course_info {
        color: #666;
        font-size: 18px;
        margin-bottom: 20px;
    }

    .classes_table_card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-bottom: 30px;
    }

    .table_responsive {
        overflow-x: auto;
    }

    .my_classes_table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 0;
    }

    .my_classes_table th,
    .my_classes_table td {
        padding: 15px 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
        vertical-align: top;
    }

    .my_classes_table th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #333;
    }

    .my_classes_table tr:hover {
        background-color: #f8f9fa;
    }

    .video_cell {
        width: 250px;
    }

    .lesson_video {
        max-width: 100%;
        height: auto;
        border-radius: 5px;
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
    }

    .btn_sm {
        font-size: 14px;
    }

    .btn_secondary {
        background: #6c757d;
        color: #fff;
    }

    .btn_secondary:hover {
        background: #5a6268;
    }

    .no_active_course_card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        padding: 60px 40px;
        text-align: center;
    }

    .no_active_course_card h4 {
        color: #333;
        margin-bottom: 10px;
    }

    .no_active_course_card p {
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

    .btn_secondary {
        background: #6c757d;
        color: #fff;
    }

    .btn_secondary:hover {
        background: #5a6268;
    }

    .text-center {
        text-align: center;
    }
    </style>
</body>
</html>