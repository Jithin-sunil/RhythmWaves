<?php
include("../Assets/Connection/Connection.php");
session_start();

$stateId = $_SESSION['state_id']; // Logged-in SubAdmin’s state

// Get selected district (if any)
$selectedDistrict = isset($_POST['sel_district']) ? $_POST['sel_district'] : "";

// Fetch all districts under this state
$districtQry = "SELECT * FROM tbl_district WHERE state_id = '$stateId'";
$resDistrict = $Con->query($districtQry);
?>

<?php include("Head.php"); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Teachers - State Wise (<?php echo $_SESSION['state_name'] ?? ''; ?>)</h4>
                    <form method="post" action="">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="sel_district" class="form-label">Filter by District:</label>
                                <select class="form-select" name="sel_district" id="sel_district" onchange="this.form.submit()">
                                    <option value="">-- All Districts --</option>
                                    <?php 
                                    $resDistrict->data_seek(0); // Reset pointer
                                    while($district = $resDistrict->fetch_assoc()) { ?>
                                        <option value="<?php echo $district['district_id']; ?>" 
                                            <?php if($selectedDistrict == $district['district_id']) echo "selected"; ?>>
                                            <?php echo $district['district_name']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    </form>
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
                                    <th>Photo</th>
                                    <th>Proof</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 0;

                                // Base query – Teachers within this state
                                $selQry = "
                                    SELECT t.*, p.place_name, d.district_name
                                    FROM tbl_teacher t
                                    INNER JOIN tbl_place p ON t.place_id = p.place_id
                                    INNER JOIN tbl_district d ON p.district_id = d.district_id
                                    WHERE d.state_id = '$stateId'
                                ";

                                if($selectedDistrict != ""){
                                    $selQry .= " AND d.district_id = '$selectedDistrict'";
                                }

                                $selQry .= " ORDER BY t.teacher_name ASC";

                                $res = $Con->query($selQry);

                                if($res->num_rows > 0){
                                    while($row = $res->fetch_assoc()){
                                        $i++;
                                        $status = ($row['teacher_status'] == 1) ? "Active" : "Blocked";
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $row['teacher_name']; ?></td>
                                    <td><?php echo $row['teacher_email']; ?></td>
                                    <td><?php echo $row['teacher_contact']; ?></td>
                                    <td><?php echo $row['district_name']; ?></td>
                                    <td><?php echo $row['place_name']; ?></td>
                                    <td><?php echo $row['teacher_bio']; ?></td>
                                    <td><?php echo $row['teacher_year']; ?> Year(s)</td>
                                    <td><img src="../Assets/Files/Teacher/Pic/<?php echo $row['teacher_image']; ?>" width="75" height="75" class="img-thumbnail" /></td>
                                    <td><img src="../Assets/Files/Teacher/Proof/<?php echo $row['teacher_proof']; ?>" width="75" height="75" class="img-thumbnail" /></td>
                                    <td>
                                        <?php 
                                            if($row['teacher_status'] == 1) 
                                                echo '<span class="badge bg-success">Active</span>'; 
                                            else 
                                                echo '<span class="badge bg-danger">Blocked</span>'; 
                                        ?>
                                    </td>
                                </tr>
                                <?php
                                    }
                                } else {
                                    ?>
                                    <tr>
                                        <td colspan="11" class="text-center">No teachers found for this selection.</td>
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