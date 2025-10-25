<?php
include("../Assets/Connection/Connection.php");

$courseId = "";
$courseName = "";
$courseDescription = "";
$courseAmount = "";
$instrumentId = "";

if (isset($_POST['btn_submit'])) {
    $courseName = $_POST["txt_name"];
    $courseDescription = $_POST["txt_description"];
    $courseAmount = $_POST["txt_amount"];
    $instrumentId = $_POST["sel_instrument"];
    $hiddenId = $_POST["txt_hidden"];

    if ($hiddenId != "") {
        // Update existing course
        $updQry = "UPDATE tbl_course 
                   SET course_name='$courseName', 
                       course_description='$courseDescription', 
                       course_amount='$courseAmount', 
                       instrument_id='$instrumentId' 
                   WHERE course_id='$hiddenId'";
        if ($Con->query($updQry)) {
            echo "<script>alert('Course Updated Successfully'); window.location='Course.php';</script>";
        }
    } else {
        // Insert new course
        $insQry = "INSERT INTO tbl_course (course_name, course_description, course_amount, instrument_id)
                   VALUES ('$courseName', '$courseDescription', '$courseAmount', '$instrumentId')";
        if ($Con->query($insQry)) {
            echo "<script>alert('Course Inserted Successfully'); window.location='Course.php';</script>";
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_course WHERE course_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Deleted Successfully'); window.location='Course.php';</script>";
    }
}

if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_course WHERE course_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    $data = $row->fetch_assoc();
    $courseId = $data['course_id'];
    $courseName = $data['course_name'];
    $courseDescription = $data['course_description'];
    $courseAmount = $data['course_amount'];
    $instrumentId = $data['instrument_id'];
}
?>

<?php include("Head.php"); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Course Management</h4>
                    <form method="post" action="">
                        <input type="hidden" name="txt_hidden" value="<?php echo $courseId; ?>" />
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sel_instrument" class="form-label">Instrument</label>
                                    <select class="form-select" name="sel_instrument" id="sel_instrument" required>
                                        <option value="">--Select Instrument--</option>
                                        <?php
                                        $selInstrument = "SELECT * FROM tbl_instrument";
                                        $rowInstrument = $Con->query($selInstrument);
                                        while ($dataInstrument = $rowInstrument->fetch_assoc()) {
                                        ?>
                                            <option 
                                                <?php if ($instrumentId == $dataInstrument['instrument_id']) echo "selected"; ?>
                                                value="<?php echo $dataInstrument['instrument_id']; ?>">
                                                <?php echo $dataInstrument['instrument_name']; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="txt_name" class="form-label">Course Name</label>
                                    <input type="text" class="form-control" name="txt_name" id="txt_name" value="<?php echo $courseName; ?>" required />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="txt_description" class="form-label">Course Description</label>
                                    <textarea class="form-control" name="txt_description" id="txt_description" rows="3" required><?php echo $courseDescription; ?></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="txt_amount" class="form-label">Course Amount</label>
                                    <input type="number" class="form-control" name="txt_amount" id="txt_amount" value="<?php echo $courseAmount; ?>" required />
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                            <button type="submit" name="btn_submit" class="btn btn-primary me-md-2">Submit</button>
                            <button type="reset" name="btn_clear" class="btn btn-secondary">Clear</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Courses List</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Course Name</th>
                                    <th>Instrument</th>
                                    <th>Amount</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $selQry = "SELECT * FROM tbl_course c 
                                           INNER JOIN tbl_instrument i ON c.instrument_id = i.instrument_id";
                                $i = 0;
                                $row = $Con->query($selQry);
                                while ($data = $row->fetch_assoc()) {
                                    $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $data['course_name']; ?></td>
                                    <td><?php echo $data['instrument_name']; ?></td>
                                    <td><?php echo $data['course_amount']; ?></td>
                                    <td><?php echo $data['course_description']; ?></td>
                                    <td>
                                        <a href="Course.php?did=<?php echo $data['course_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this course?');">Delete</a>
                                        <a href="Course.php?eid=<?php echo $data['course_id']; ?>" class="btn btn-warning btn-sm ms-1">Edit</a>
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
    </div>
</div>

<?php include("Foot.php"); ?>