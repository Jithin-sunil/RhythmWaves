<?php
include("../Assets/Connection/Connection.php");

$placeId = "";
$placeName = "";
$districtId = "";
$stateId = "";

if (isset($_POST['btn_submit'])) {
    $district = $_POST["sel_district"];
    $placename = $_POST["txt_place"];
    $hiddenId = $_POST["txt_hidden"];

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_place SET place_name='" . $placename . "', district_id='" . $district . "' WHERE place_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
            echo "<script>alert('Place Updated Successfully'); window.location='Place.php';</script>";
        }
    } else {
        $insQry = "INSERT INTO tbl_place(place_name, district_id) VALUES ('" . $placename . "','" . $district . "')";
        if ($Con->query($insQry)) {
            echo "<script>alert('Place Inserted Successfully'); window.location='Place.php';</script>";
        }
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_place WHERE place_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Deleted Successfully'); window.location='Place.php';</script>";
    }
}

if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_place WHERE place_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    $data = $row->fetch_assoc();
    $placeId = $data['place_id'];
    $placeName = $data['place_name'];
    $districtId = $data['district_id'];

    $selDist = "SELECT * FROM tbl_district WHERE district_id='$districtId'";
    $resDist = $Con->query($selDist);
    if ($resDist->num_rows > 0) {
        $stateId = $resDist->fetch_assoc()['state_id'];
    }
}
?>

<?php include("Head.php"); ?>

<script>
function getDistricts(sid) {
    $.ajax({
        url: "../Assets/Ajaxpages/AjaxDistrict.php?sid=" + sid,
        success: function(html) {
            $("#sel_district").html(html);
        }
    });
}
</script>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Place Management</h4>
                    <form method="post" action="">
                        <input type="hidden" name="txt_hidden" value="<?php echo $placeId; ?>" />
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="sel_state" class="form-label">State</label>
                                    <select class="form-select" name="sel_state" id="sel_state" onchange="getDistricts(this.value)" required>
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
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="sel_district" class="form-label">District</label>
                                    <select class="form-select" name="sel_district" id="sel_district" required>
                                        <option value="">--Select District--</option>
                                        <?php
                                        if ($stateId != "") {
                                            $selQryDist = "SELECT * FROM tbl_district WHERE state_id='$stateId'";
                                            $rowDist = $Con->query($selQryDist);
                                            while ($dataDist = $rowDist->fetch_assoc()) {
                                        ?>
                                            <option <?php if ($districtId == $dataDist['district_id']) { echo "selected"; } ?> value="<?php echo $dataDist['district_id']; ?>">
                                                <?php echo $dataDist['district_name']; ?>
                                            </option>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="txt_place" class="form-label">Place</label>
                                    <input type="text" class="form-control" name="txt_place" id="txt_place" value="<?php echo $placeName; ?>" required />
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
                    <h4 class="card-title">Places List</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Place Name</th>
                                    <th>District Name</th>
                                    <th>State Name</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $selQry = "SELECT * FROM tbl_place p 
                                           INNER JOIN tbl_district d ON p.district_id=d.district_id
                                           INNER JOIN tbl_state s ON d.state_id=s.state_id";
                                $i = 0;
                                $row = $Con->query($selQry);
                                while ($data = $row->fetch_assoc()) {
                                    $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $data['place_name']; ?></td>
                                    <td><?php echo $data['district_name']; ?></td>
                                    <td><?php echo $data['state_name']; ?></td>
                                    <td>
                                        <a href="Place.php?did=<?php echo $data['place_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this place?');">Delete</a>
                                        <a href="Place.php?eid=<?php echo $data['place_id']; ?>" class="btn btn-warning btn-sm ms-1">Edit</a>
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