<?php
include("../Assets/Connection/Connection.php");

$statename = "";
$stateId = "";

if (isset($_POST['btn_submit'])) {
    $stateName = $_POST['txt_statename'];
    $hiddenId = $_POST["txt_hidden"];

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_state SET state_name='" . $stateName . "' WHERE state_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
?>
            <script>
                alert("Update Successful");
                window.location = "State.php";
            </script>
<?php
        }
    } else {
        $inQry = "INSERT INTO tbl_state(state_name) VALUES ('" . $stateName . "')";
        if ($Con->query($inQry)) {
?>
            <script>
                alert("State Inserted Successfully");
                window.location = "State.php";
            </script>
<?php
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_state WHERE state_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
?>
        <script>
            alert("State Deleted");
            window.location = "State.php";
        </script>
<?php
    }
}

if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_state WHERE state_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    $data = $row->fetch_assoc();
    $statename = $data["state_name"];
    $stateId = $data["state_id"];
}
?>

<?php include("Head.php"); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">State Management</h4>
                    <form method="post" action="">
                        <input type="hidden" name="txt_hidden" value="<?php echo $stateId; ?>" />
                        <div class="mb-3">
                            <label for="txt_statename" class="form-label">State Name</label>
                            <input type="text" class="form-control" name="txt_statename" id="txt_statename" value="<?php echo $statename; ?>" required />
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
                    <h4 class="card-title">States List</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>State</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $selQry = "SELECT * FROM tbl_state";
                                $i = 0;
                                $row = $Con->query($selQry);
                                while ($data = $row->fetch_assoc()) {
                                    $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $data['state_name']; ?></td>
                                    <td>
                                        <a href="State.php?did=<?php echo $data['state_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this State?');">Delete</a>
                                        <a href="State.php?eid=<?php echo $data['state_id']; ?>" class="btn btn-warning btn-sm ms-1">Edit</a>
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