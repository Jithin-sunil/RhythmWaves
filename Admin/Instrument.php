<?php
include("../Assets/Connection/Connection.php");

$instrumentId = "";
$instrumentName = "";
$instrumentDescription = "";
$instrumentPic = "";

if (isset($_POST['btn_submit'])) {
    $instrumentName = $_POST["txt_name"];
    $instrumentDescription = $_POST["txt_description"];
    $hiddenId = $_POST["txt_hidden"];

    $photoName = $_FILES["file_photo"]["name"];
    $photoTmp = $_FILES["file_photo"]["tmp_name"];

    if ($hiddenId != "") {
        // Update existing record
        if ($photoName != "") {
            move_uploaded_file($photoTmp, "../Assets/Files/Instrument/" . $photoName);
            $updQry = "UPDATE tbl_instrument SET instrument_name='$instrumentName', instrument_description='$instrumentDescription', instrument_pic='$photoName' WHERE instrument_id='$hiddenId'";
        } else {
            $updQry = "UPDATE tbl_instrument SET instrument_name='$instrumentName', instrument_description='$instrumentDescription' WHERE instrument_id='$hiddenId'";
        }

        if ($Con->query($updQry)) {
            echo "<script>alert('Instrument Updated Successfully'); window.location='Instrument.php';</script>";
        }
    } else {
        // Insert new record
        move_uploaded_file($photoTmp, "../Assets/Files/Instrument/" . $photoName);
        $insQry = "INSERT INTO tbl_instrument (instrument_name, instrument_pic, instrument_description)
                   VALUES ('$instrumentName', '$photoName', '$instrumentDescription')";
        if ($Con->query($insQry)) {
            echo "<script>alert('Instrument Inserted Successfully'); window.location='Instrument.php';</script>";
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_instrument WHERE instrument_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Deleted Successfully'); window.location='Instrument.php';</script>";
    }
}

if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_instrument WHERE instrument_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    $data = $row->fetch_assoc();
    $instrumentId = $data['instrument_id'];
    $instrumentName = $data['instrument_name'];
    $instrumentDescription = $data['instrument_description'];
    $instrumentPic = $data['instrument_pic'];
}
?>

<?php include("Head.php"); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Instrument Management</h4>
                    <form method="post" enctype="multipart/form-data" action="">
                        <input type="hidden" name="txt_hidden" value="<?php echo $instrumentId; ?>" />
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="txt_name" class="form-label">Instrument Name</label>
                                    <input type="text" class="form-control" name="txt_name" id="txt_name" value="<?php echo $instrumentName; ?>" required />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="file_photo" class="form-label">Instrument Image</label>
                                    <input type="file" class="form-control" name="file_photo" id="file_photo" <?php if ($instrumentId == "") echo "required"; ?> />
                                    <?php if ($instrumentPic != "") { ?>
                                        <br><img src="../Assets/Files/Instrument/<?php echo $instrumentPic; ?>" width="100" height="100" class="img-thumbnail" />
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="txt_description" class="form-label">Instrument Description</label>
                                    <textarea class="form-control" name="txt_description" id="txt_description" rows="3" required><?php echo $instrumentDescription; ?></textarea>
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
                    <h4 class="card-title">Instruments List</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Instrument Name</th>
                                    <th>Instrument Image</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $selQry = "SELECT * FROM tbl_instrument";
                                $i = 0;
                                $row = $Con->query($selQry);
                                while ($data = $row->fetch_assoc()) {
                                    $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $data['instrument_name']; ?></td>
                                    <td><img src="../Assets/Files/Instrument/<?php echo $data['instrument_pic']; ?>" width="100" height="100" class="img-thumbnail" /></td>
                                    <td><?php echo $data['instrument_description']; ?></td>
                                    <td>
                                        <a href="Instrument.php?did=<?php echo $data['instrument_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this instrument?');">Delete</a>
                                        <a href="Instrument.php?eid=<?php echo $data['instrument_id']; ?>" class="btn btn-warning btn-sm ms-1">Edit</a>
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