<?php
include("../Assets/Connection/Connection.php");
session_start();

// Fetch selected course
$selCourse = "SELECT * FROM tbl_course WHERE course_id='" . $_GET['cid'] . "'";
$rowCourse = $Con->query($selCourse);
$dataCourse = $rowCourse->fetch_assoc();
$instrument = $dataCourse['instrument_id'];

// Assign teacher to course
if (isset($_GET['tid'])) {
    $teacherId = $_GET['tid'];
    $courseId = $_GET['cid'];

    $checkQry = "SELECT * FROM tbl_teacher_course WHERE teacher_id='$teacherId' AND course_id='$courseId'";
    $checkRes = $Con->query($checkQry);

    if ($checkRes->num_rows == 0) {
        $insQry = "INSERT INTO tbl_teacher_course (teacher_id, course_id) VALUES ('$teacherId', '$courseId')";
        if ($Con->query($insQry)) {
            echo "<script>alert('Teacher Assigned Successfully'); window.location='ViewCourse.php';</script>";
        } else {
            echo "<script>alert('Error Assigning Teacher'); window.location='ViewCourse.php';</script>";
        }
    } else {
        echo "<script>alert('This teacher is already assigned to this course'); window.location='ViewCourse.php';</script>";
    }
}
?>

<?php include("Head.php"); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Available Teachers for <?php echo $dataCourse['course_name']; ?></h4>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Contact</th>
                                    <th>District</th>
                                    <th>Place</th>
                                    <th>Bio</th>
                                    <th>Experience</th>
                                    <th>Known Instruments</th>
                                    <th>Photo</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 0;
                                $selQry = "SELECT DISTINCT t.teacher_id, t.teacher_name, t.teacher_email, t.teacher_contact, 
                                              t.teacher_bio, t.teacher_year, t.teacher_image, 
                                              p.place_name, d.district_name
                                       FROM tbl_teacher t
                                       INNER JOIN tbl_place p ON t.place_id = p.place_id
                                       INNER JOIN tbl_district d ON p.district_id = d.district_id
                                       INNER JOIN tbl_state s ON d.state_id = s.state_id
                                       INNER JOIN tbl_teacher_instrument ti ON ti.teacher_id = t.teacher_id
                                       WHERE s.state_id='" . $_SESSION['state_id'] . "' 
                                       AND ti.instrument_id='" . $instrument . "'
                                       AND t.teacher_status=1";

                                $res = $Con->query($selQry);
                                if ($res->num_rows > 0) {
                                    while ($row = $res->fetch_assoc()) {
                                        $i++;

                                        $insQry = "SELECT i.instrument_name 
                                               FROM tbl_teacher_instrument ti 
                                               INNER JOIN tbl_instrument i ON ti.instrument_id = i.instrument_id 
                                               WHERE ti.teacher_id = '" . $row['teacher_id'] . "'";
                                        $resIns = $Con->query($insQry);
                                        $instrumentList = [];
                                        while ($insRow = $resIns->fetch_assoc()) {
                                            $instrumentList[] = $insRow['instrument_name'];
                                        }
                                        $knownInstruments = implode(", ", $instrumentList);
                                        ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $row['teacher_name']; ?></td>
                                            <td><?php echo $row['teacher_email']; ?></td>
                                            <td><?php echo $row['teacher_contact']; ?></td>
                                            <td><?php echo $row['district_name']; ?></td>
                                            <td><?php echo $row['place_name']; ?></td>
                                            <td><?php echo $row['teacher_bio']; ?></td>
                                            <td><?php echo $row['teacher_year']; ?></td>
                                            <td><?php echo $knownInstruments; ?></td>
                                            <td><img src="../Assets/Files/Teacher/Pic/<?php echo $row['teacher_image']; ?>" width="75" height="75" class="img-thumbnail rounded-circle" /></td>
                                            <td>
                                                <a href="AssignTeacher.php?tid=<?php echo $row['teacher_id'] ?>&cid=<?php echo $_GET['cid'] ?>" class="btn btn-primary btn-sm">Assign</a>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    ?>
                                    <tr>
                                        <td colspan="11" class="text-center">No teachers available for this instrument in your state.</td>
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
    </div>
</div>

<?php include("Foot.php"); ?>