<?php
include("../Assets/Connection/Connection.php");
session_start();

// Insert new teacher
if(isset($_POST['btn_submit']))
{
	$name = $_POST['txt_name'];
	$email = $_POST['txt_email'];
	$pass = $_POST['txt_pass'];
	$place = $_POST['sel_place'];
	$contact = $_POST['txt_contact'];

	$file_photo = $_FILES['file_photo']['name'];
	$photo_path = $_FILES['file_photo']['tmp_name'];
	move_uploaded_file($photo_path, "../Assets/Files/Teacher/Pic/".$file_photo);

	$bio = $_POST['txt_bio'];
	$year = $_POST['txt_year'];

	$file_proof = $_FILES['file_proof']['name'];
	$proof_path = $_FILES['file_proof']['tmp_name'];
	move_uploaded_file($proof_path, "../Assets/Files/Teacher/Proof/".$file_proof);

	$insQry = "INSERT INTO tbl_teacher(teacher_name, teacher_email, teacher_password, place_id, teacher_contact, teacher_image, teacher_bio, teacher_year, teacher_proof, teacher_status)
	           VALUES ('".$name."', '".$email."', '".$pass."', '".$place."', '".$contact."', '".$file_photo."', '".$bio."', '".$year."', '".$file_proof."', 1)";
	if($Con->query($insQry))
	{
		echo "<script>alert('Teacher Registered Successfully');window.location='Teacher.php';</script>";
	}
}

// Block teacher
if(isset($_GET['blockID']))
{
	$upQry = "UPDATE tbl_teacher SET teacher_status = 0 WHERE teacher_id='".$_GET['blockID']."'";
	if($Con->query($upQry))
	{
		echo "<script>alert('Teacher Blocked');window.location='Teacher.php';</script>";
	}
}

// Unblock teacher
if(isset($_GET['unblockID']))
{
	$upQry = "UPDATE tbl_teacher SET teacher_status = 1 WHERE teacher_id='".$_GET['unblockID']."'";
	if($Con->query($upQry))
	{
		echo "<script>alert('Teacher Unblocked');window.location='Teacher.php';</script>";
	}
}
?>

<?php include("Head.php"); ?>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
function getPlace(districtID)
{
	$.ajax({
		url: "../Assets/AjaxPages/AjaxPlace.php?did=" + districtID,
		success: function(result) {
			$("#sel_place").html(result);
		}
	});
}
</script>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Teacher Registration</h4>
                    <form method="post" enctype="multipart/form-data" name="form1" id="form1">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="txt_name" class="form-label">Name</label>
                                    <input type="text" class="form-control" name="txt_name" id="txt_name" required placeholder="Enter Name" pattern="^[A-Z]+[a-zA-Z ]*$" title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="txt_email" class="form-label">Email</label>
                                    <input type="email" class="form-control" name="txt_email" id="txt_email" required placeholder="Enter Email" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="txt_pass" class="form-label">Password</label>
                                    <input type="password" class="form-control" name="txt_pass" id="txt_pass" required placeholder="Enter Password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number, uppercase and lowercase letter, and 8+ characters" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="txt_contact" class="form-label">Contact</label>
                                    <input type="text" class="form-control" name="txt_contact" id="txt_contact" required placeholder="Enter Contact Number" pattern="[6-9]{1}[0-9]{9}" title="Phone number must start with 6-9 and have 10 digits" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sel_district" class="form-label">District</label>
                                    <select class="form-select" name="sel_district" id="sel_district" onchange="getPlace(this.value)" required>
                                        <option value="">--Select District--</option>
                                        <?php
                                        $selDistrict = "SELECT * FROM tbl_district where state_id='".$_SESSION['state_id']."'";
                                        $rowDistrict = $Con->query($selDistrict);
                                        while($dataDistrict = $rowDistrict->fetch_assoc())
                                        {
                                        ?>
                                        <option value="<?php echo $dataDistrict['district_id'] ?>"><?php echo $dataDistrict['district_name'] ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sel_place" class="form-label">Place</label>
                                    <select class="form-select" name="sel_place" id="sel_place" required>
                                        <option value="">--Select Place--</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="file_photo" class="form-label">Image</label>
                                    <input type="file" class="form-control" name="file_photo" id="file_photo" required />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="file_proof" class="form-label">Teacher Proof</label>
                                    <input type="file" class="form-control" name="file_proof" id="file_proof" required />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="txt_bio" class="form-label">Bio</label>
                                    <input type="text" class="form-control" name="txt_bio" id="txt_bio" required placeholder="Enter Short Bio" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="txt_year" class="form-label">Experience Year</label>
                                    <input type="number" class="form-control" name="txt_year" id="txt_year" required placeholder="Enter Experience Year" min="0" />
                                </div>
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                            <button type="submit" name="btn_submit" class="btn btn-primary me-md-2">Submit</button>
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
                    <h4 class="card-title">Teachers List</h4>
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
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 0;
                                $selQry = "SELECT * FROM tbl_teacher t 
                                           INNER JOIN tbl_place p ON t.place_id = p.place_id 
                                           INNER JOIN tbl_district d ON p.district_id = d.district_id 
                                           INNER JOIN tbl_state s ON d.state_id = s.state_id
                                           WHERE s.state_id = '" . $_SESSION['state_id'] . "'";
                                $res = $Con->query($selQry);
                                while($row = $res->fetch_assoc())
                                {
                                    $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i ?></td>
                                    <td><?php echo $row['teacher_name'] ?></td>
                                    <td><?php echo $row['teacher_email'] ?></td>
                                    <td><?php echo $row['teacher_contact'] ?></td>
                                    <td><?php echo $row['district_name']?></td>
                                    <td><?php echo $row['place_name'] ?></td>
                                    <td><?php echo $row['teacher_bio'] ?></td>
                                    <td><?php echo $row['teacher_year'] ?></td>
                                    <td><img src="../Assets/Files/Teacher/Pic/<?php echo $row['teacher_image'] ?>" width="75" height="75" class="img-thumbnail" /></td>
                                    <td><img src="../Assets/Files/Teacher/Proof/<?php echo $row['teacher_proof'] ?>" width="75" height="75" class="img-thumbnail" /></td>
                                    <td>
                                        <?php 
                                            if($row['teacher_status'] == 1) 
                                                echo '<span class="badge bg-success">Active</span>'; 
                                            else 
                                                echo '<span class="badge bg-danger">Blocked</span>'; 
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        if($row['teacher_status'] == 1)
                                        {
                                        ?>
                                        <a href="Teacher.php?blockID=<?php echo $row['teacher_id']?>" class="btn btn-danger btn-sm">Block</a>
                                        <?php
                                        }
                                        else
                                        {
                                        ?>
                                        <a href="Teacher.php?unblockID=<?php echo $row['teacher_id']?>" class="btn btn-success btn-sm">Unblock</a>
                                        <?php
                                        }
                                        ?>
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