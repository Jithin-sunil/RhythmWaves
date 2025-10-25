<?php
include("../Assets/Connection/Connection.php");

$subAdminId = "";
$subAdminName = "";
$subAdminEmail = "";
$subAdminPassword = "";
$stateId = "";

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_subadmin WHERE subadmin_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
?>
        <script>
            alert('Record Deleted');
            window.location = 'SubAdminRegistration.php';
        </script>
<?php
        exit();
    }
}

if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_subadmin WHERE subadmin_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    if ($data = $row->fetch_assoc()) {
        $subAdminId = $data['subadmin_id'];
        $subAdminName = $data['subadmin_name'];
        $subAdminEmail = $data['subadmin_email'];
        $subAdminPassword = $data['subadmin_password'];
        $stateId = $data['state_id'];
    }
}

if (isset($_POST['btn_submit'])) {
    $subAdminName = $_POST['txt_name'];
    $subAdminEmail = $_POST['txt_email'];
    $subAdminPassword = $_POST['txt_password'];
    $stateId = $_POST['sel_state'];
    $hiddenId = $_POST['txt_hidden'];

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_subadmin 
                   SET subadmin_name='" . $subAdminName . "', 
                       subadmin_email='" . $subAdminEmail . "', 
                       subadmin_password='" . $subAdminPassword . "', 
                       state_id='" . $stateId . "' 
                   WHERE subadmin_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
?>
            <script>
                alert('SubAdmin Updated Successfully');
                window.location = 'SubAdminRegistration.php';
            </script>
<?php
        }
    } else {
        $inQry = "INSERT INTO tbl_subadmin(subadmin_name, subadmin_email, subadmin_password, state_id) 
                  VALUES ('" . $subAdminName . "','" . $subAdminEmail . "','" . $subAdminPassword . "','" . $stateId . "')";
        if ($Con->query($inQry)) {
?>
            <script>
                alert('SubAdmin Inserted Successfully');
                window.location = 'SubAdminRegistration.php';
            </script>
<?php
        }
    }
}
?>

<?php include("Head.php"); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">SubAdmin Registration</h4>
                    <form method="post" action="">
                        <input type="hidden" name="txt_hidden" value="<?php echo $subAdminId; ?>" />
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sel_state" class="form-label">State</label>
                                    <select class="form-select" name="sel_state" id="sel_state" required>
                                        <option value="">--Select State--</option>
                                        <?php
                                        $selQryState = "SELECT * FROM tbl_state";
                                        $rowState = $Con->query($selQryState);
                                        while ($dataState = $rowState->fetch_assoc()) {
                                        ?>
                                            <option value="<?php echo $dataState['state_id']; ?>" 
                                                <?php if ($stateId == $dataState['state_id']) echo "selected"; ?>>
                                                <?php echo $dataState['state_name']; ?>
                                            </option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="txt_name" class="form-label">Name</label>
                                    <input type="text" class="form-control" name="txt_name" id="txt_name" value="<?php echo $subAdminName; ?>" required />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="txt_email" class="form-label">Email</label>
                                    <input type="email" class="form-control" name="txt_email" id="txt_email" value="<?php echo $subAdminEmail; ?>" required />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="txt_password" class="form-label">Password</label>
                                    <input type="password" class="form-control" name="txt_password" id="txt_password" value="<?php echo $subAdminPassword; ?>" required />
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                            <button type="submit" name="btn_submit" class="btn btn-primary me-md-2">Submit</button>
                            <button type="reset" name="btn_reset" class="btn btn-secondary">Reset</button>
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
                    <h4 class="card-title">Registered SubAdmins</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>SubAdmin Name</th>
                                    <th>Email ID</th>
                                    <th>State</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $selQry = "SELECT * FROM tbl_subadmin s 
                                           INNER JOIN tbl_state st ON s.state_id = st.state_id";
                                $i = 0;
                                $row = $Con->query($selQry);
                                while ($data = $row->fetch_assoc()) {
                                    $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $data['subadmin_name']; ?></td>
                                    <td><?php echo $data['subadmin_email']; ?></td>
                                    <td><?php echo $data['state_name']; ?></td>
                                    <td>
                                        <a href="SubAdminRegistration.php?did=<?php echo $data['subadmin_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
                                        <a href="SubAdminRegistration.php?eid=<?php echo $data['subadmin_id']; ?>" class="btn btn-warning btn-sm ms-1">Edit</a>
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