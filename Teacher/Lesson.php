<?php
include("../Assets/Connection/Connection.php");

$lessonId = "";
$lessonName = "";
$lessonVideo = "";
$lessonContent = "";
$lessonOrder = "";
$courseId = $_GET['cid']; // Course ID from URL

if (isset($_POST['btn_submit'])) {
    $lessonName = $_POST["txt_name"];
    $lessonContent = $_POST["txt_content"];
    $lessonOrder = $_POST["txt_order"];
    $hiddenId = $_POST["txt_hidden"];

    // Handle Video Upload
    $videoName = $_FILES["file_video"]["name"];
    $videoPath = $_FILES["file_video"]["tmp_name"];

    if ($videoName != "") {
        $newFileName = time() . "_" . $videoName;
        move_uploaded_file($videoPath, "../Assets/Files/LessonVideos/" . $newFileName);
    } else {
        $newFileName = $_POST['old_video']; // Keep old video when editing
    }

    if ($hiddenId != "") {
        // Update existing lesson
        $updQry = "UPDATE tbl_lesson SET 
                        lesson_name='$lessonName', 
                        lesson_video='$newFileName', 
                        lesson_content='$lessonContent', 
                        lesson_order='$lessonOrder'
                   WHERE lesson_id='$hiddenId'";
        if ($Con->query($updQry)) {
            echo "<script>alert('Lesson Updated Successfully'); window.location='Lesson.php?cid=$courseId';</script>";
        }
    } else {
        // Insert new lesson
        $insQry = "INSERT INTO tbl_lesson (course_id, lesson_name, lesson_video, lesson_content, lesson_order)
                   VALUES ('$courseId', '$lessonName', '$newFileName', '$lessonContent', '$lessonOrder')";
        if ($Con->query($insQry)) {
            echo "<script>alert('Lesson Inserted Successfully'); window.location='Lesson.php?cid=$courseId';</script>";
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_lesson WHERE lesson_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Lesson Deleted Successfully'); window.location='Lesson.php?cid=$courseId';</script>";
    }
}

if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_lesson WHERE lesson_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    $data = $row->fetch_assoc();
    $lessonId = $data['lesson_id'];
    $lessonName = $data['lesson_name'];
    $lessonVideo = $data['lesson_video'];
    $lessonContent = $data['lesson_content'];
    $lessonOrder = $data['lesson_order'];
}

// Fetch course name for display
$courseQry = "SELECT course_name FROM tbl_course WHERE course_id = '$courseId'";
$courseRes = $Con->query($courseQry);
$courseData = $courseRes->fetch_assoc();
$courseName = $courseData['course_name'] ?? 'Course';
?>

<?php include 'Head.php'; ?>

<body>
   
    <!--================ Start Lesson Management Section =================-->
    <section class="lesson_management_section section_gap_top">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="main_title text-center">
                        <h2 class="mb-3">Lesson Management</h2>
                        <p class="course_info">For Course: <?php echo htmlspecialchars($courseName); ?></p>
                    </div>
                </div>
            </div>

            <!-- Add/Edit Lesson Form -->
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8">
                    <div class="lesson_form_card">
                        <h4 class="card_title text-center mb-4">Add/Edit Lesson</h4>
                        <form method="post" action="" enctype="multipart/form-data">
                            <input type="hidden" name="txt_hidden" value="<?php echo $lessonId ?>" />
                            <div class="form_group">
                                <label for="txt_name" class="form_label">Lesson Name</label>
                                <input type="text" name="txt_name" id="txt_name" class="form_control" value="<?php echo htmlspecialchars($lessonName) ?>" required />
                            </div>
                            <div class="form_group">
                                <label for="file_video" class="form_label">Lesson Video</label>
                                <input type="file" name="file_video" id="file_video" class="form_control" accept="video/*" <?php if ($lessonVideo == "") echo "required"; ?> />
                                <?php if ($lessonVideo != "") { ?>
                                    <div class="video_preview mt-2">
                                        <video width="300" height="180" controls class="img-fluid rounded">
                                            <source src="../Assets/Files/LessonVideos/<?php echo $lessonVideo ?>" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                        <input type="hidden" name="old_video" value="<?php echo $lessonVideo ?>" />
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="form_group">
                                <label for="txt_content" class="form_label">Lesson Content</label>
                                <textarea name="txt_content" id="txt_content" class="form_control" rows="5" required><?php echo htmlspecialchars($lessonContent) ?></textarea>
                            </div>
                            <div class="form_group">
                                <label for="txt_order" class="form_label">Lesson Order</label>
                                <input type="number" name="txt_order" id="txt_order" class="form_control" value="<?php echo $lessonOrder ?>" required min="1" />
                            </div>
                            <div class="form_actions text-center">
                                <input type="submit" name="btn_submit" class="btn btn_primary" value="<?php echo $lessonId ? 'Update Lesson' : 'Add Lesson'; ?>" />
                                <input type="reset" name="btn_clear" class="btn btn_secondary" value="Clear" />
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Existing Lessons Table -->
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="lessons_list_card">
                        <h4 class="card_title text-center mb-4">Existing Lessons</h4>
                        <div class="table_responsive">
                            <table class="lessons_table">
                                <thead>
                                    <tr>
                                        <th>SI.NO</th>
                                        <th>Lesson Name</th>
                                        <th>Lesson Video</th>
                                        <th>Content</th>
                                        <th>Order</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $selQry = "SELECT * FROM tbl_lesson WHERE course_id='$courseId' ORDER BY lesson_order ASC";
                                    $i = 0;
                                    $row = $Con->query($selQry);
                                    if ($row->num_rows > 0) {
                                        while ($data = $row->fetch_assoc()) {
                                            $i++;
                                    ?>
                                    <tr>
                                        <td><?php echo $i ?></td>
                                        <td><?php echo htmlspecialchars($data['lesson_name']) ?></td>
                                        <td class="video_cell">
                                            <?php if (!empty($data['lesson_video'])) { ?>
                                                <video width="150" height="100" controls class="img-fluid rounded">
                                                    <source src="../Assets/Files/LessonVideos/<?php echo $data['lesson_video'] ?>" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>
                                            <?php } else { ?>
                                                <span class="no_video">No Video</span>
                                            <?php } ?>
                                        </td>
                                        <td><?php echo nl2br(htmlspecialchars($data['lesson_content'])) ?></td>
                                        <td><?php echo $data['lesson_order'] ?></td>
                                        <td class="action_cell">
                                            <a href="Lesson.php?cid=<?php echo $courseId ?>&eid=<?php echo $data['lesson_id'] ?>" class="btn btn_edit btn_sm">Edit</a>
                                            <a href="Lesson.php?cid=<?php echo $courseId ?>&did=<?php echo $data['lesson_id'] ?>" 
                                               onclick="return confirm('Are you sure you want to delete this lesson?');" 
                                               class="btn btn_delete btn_sm">Delete</a>
                                        </td>
                                    </tr>
                                    <?php
                                        }
                                    } else { ?>
                                    <tr>
                                        <td colspan="6" class="text-center no_data">No lessons added yet for this course.</td>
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
    <!--================ End Lesson Management Section =================-->

    <?php include 'Foot.php'; ?>

    <style>
    .lesson_management_section {
        padding: 80px 0;
        background-color: #f8f9fa;
    }

    .course_info {
        color: #666;
        font-size: 18px;
        margin-bottom: 20px;
    }

    .lesson_form_card,
    .lessons_list_card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        overflow: hidden;
        padding: 40px;
        margin-bottom: 30px;
    }

    .card_title {
        font-size: 24px;
        font-weight: 600;
        color: #333;
    }

    .form_group {
        margin-bottom: 25px;
    }

    .form_label {
        display: block;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    .form_control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 16px;
        transition: border-color 0.3s;
    }

    .form_control:focus {
        border-color: #667eea;
        outline: none;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .video_preview video {
        margin-top: 10px;
    }

    .form_actions {
        margin-top: 30px;
    }

    .table_responsive {
        overflow-x: auto;
    }

    .lessons_table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .lessons_table th,
    .lessons_table td {
        padding: 15px 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
        vertical-align: top;
    }

    .lessons_table th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #333;
    }

    .lessons_table tr:hover {
        background-color: #f8f9fa;
    }

    .video_cell {
        width: 200px;
    }

    .video_cell video {
        max-width: 100%;
        height: auto;
    }

    .no_video {
        color: #999;
        font-style: italic;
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

    .btn_primary {
        background: #667eea;
        color: #fff;
    }

    .btn_primary:hover {
        background: #5a6fd8;
    }

    .btn_secondary {
        background: #f8f9fa;
        color: #333;
        border: 1px solid #dee2e6;
    }

    .btn_secondary:hover {
        background: #e9ecef;
    }

    .btn_edit {
        background: #28a745;
        color: #fff;
    }

    .btn_edit:hover {
        background: #218838;
    }

    .btn_delete {
        background: #dc3545;
        color: #fff;
    }

    .btn_delete:hover {
        background: #c82333;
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