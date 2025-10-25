<?php
include("../Assets/Connection/Connection.php");

$districtId = "";
$districtName = "";
$stateId = "";

if (isset($_POST['btn_submit'])) {
    $state = $_POST["sel_state"];
    $districtname = $_POST["txt_district"];
    $hiddenId = $_POST["txt_hidden"];

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_district SET district_name='" . $districtname . "', state_id='" . $state . "' WHERE district_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
?>
            <script>
                alert("District Updated Successfully");
                window.location = "District.php";
            </script>
<?php
        }
    } else {
        $insQry = "INSERT INTO tbl_district(district_name, state_id) VALUES ('" . $districtname . "','" . $state . "')";
        if ($Con->query($insQry)) {
?>
            <script>
                alert("District Inserted Successfully");
                window.location = "District.php";
            </script>
<?php
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_district WHERE district_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
?>
        <script>
            alert("Deleted Successfully");
            window.location = "District.php";
        </script>
<?php
    }
}

if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_district WHERE district_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    $data = $row->fetch_assoc();
    $districtId = $data['district_id'];
    $districtName = $data['district_name'];
    $stateId = $data['state_id'];
}
?>

<?php include("Head.php"); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">District Management</h4>
                    <form method="post" action="">
                        <input type="hidden" name="txt_hidden" value="<?php echo $districtId; ?>" />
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
                                            <option <?php if ($stateId == $dataState['state_id']) { echo "selected"; } ?> value="<?php echo $dataState['state_id']; ?>">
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
                                    <label for="txt_district" class="form-label">District</label>
                                    <input type="text" class="form-control" name="txt_district" id="txt_district" value="<?php echo $districtName; ?>" required />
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
                    <h4 class="card-title">Districts List</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>District Name</th>
                                    <th>State Name</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $selQry = "SELECT * FROM tbl_district d INNER JOIN tbl_state s ON d.state_id=s.state_id";
                                $i = 0;
                                $row = $Con->query($selQry);
                                while ($data = $row->fetch_assoc()) {
                                    $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $data['district_name']; ?></td>
                                    <td><?php echo $data['state_name']; ?></td>
                                    <td>
                                        <a href="District.php?did=<?php echo $data['district_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this district?');">Delete</a>
                                        <a href="District.php?eid=<?php echo $data['district_id']; ?>" class="btn btn-warning btn-sm ms-1">Edit</a>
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