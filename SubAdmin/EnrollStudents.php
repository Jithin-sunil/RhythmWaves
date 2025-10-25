<?php
include("../Assets/Connection/Connection.php");
session_start();

$stateId = $_SESSION['state_id']; // SubAdmin's assigned state

// Selected filters
$selectedDistrict = isset($_POST['sel_district']) ? $_POST['sel_district'] : "";
$selectedCourse = isset($_POST['sel_course']) ? $_POST['sel_course'] : "";

// Load all districts under the SubAdmin's state
$districtQry = "SELECT * FROM tbl_district WHERE state_id = '$stateId'";
$resDistrict = $Con->query($districtQry);

// Load all courses
$courseQry = "SELECT * FROM tbl_course ORDER BY course_name";
$resCourse = $Con->query($courseQry);
?>

<?php include("Head.php"); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Enroll Students - State: <?php echo $_SESSION['state_name'] ?? ''; ?></h4>
                    <form method="post" action="">
                        <div class="row mb-3">
                            <div class="col-md-5">
                                <label for="sel_district" class="form-label">District:</label>
                                <select class="form-select" name="sel_district" id="sel_district" onchange="this.form.submit()">
                                    <option value="">-- All Districts --</option>
                                    <?php 
                                    $resDistrict->data_seek(0); // Reset pointer if needed
                                    while($district = $resDistrict->fetch_assoc()) { ?>
                                        <option value="<?php echo $district['district_id']; ?>" 
                                            <?php if($selectedDistrict == $district['district_id']) echo "selected"; ?>>
                                            <?php echo $district['district_name']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label for="sel_course" class="form-label">Course:</label>
                                <select class="form-select" name="sel_course" id="sel_course" onchange="this.form.submit()">
                                    <option value="">-- All Courses --</option>
                                    <?php 
                                    $resCourse->data_seek(0); // Reset pointer
                                    while($course = $resCourse->fetch_assoc()) { ?>
                                        <option value="<?php echo $course['course_id']; ?>" 
                                            <?php if($selectedCourse == $course['course_id']) echo "selected"; ?>>
                                            <?php echo $course['course_name']; ?>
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
                                    <th>Student</th>
                                    <th>Email</th>
                                    <th>Contact</th>
                                    <th>District</th>
                                    <th>Place</th>
                                    <th>Course</th>
                                    <th>Instrument</th>
                                    <th>Teacher</th>
                                    <th>Course Amount</th>
                                    <th>Payment Status</th>
                                    <th>Enroll Fee</th>
                                    <th>Balance Fee</th>
                                    <th>Booking Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 0;

                                // Base query (state restricted)
                                $selQry = "SELECT DISTINCT b.*, 
                                              u.user_name, u.user_email, u.user_contact, 
                                              p.place_name, d.district_name,
                                              c.course_name, c.course_amount, i.instrument_name, 
                                              t.teacher_name
                                           FROM tbl_booking b
                                           INNER JOIN tbl_user u ON b.user_id = u.user_id
                                           INNER JOIN tbl_place p ON u.place_id = p.place_id
                                           INNER JOIN tbl_district d ON p.district_id = d.district_id
                                           INNER JOIN tbl_course c ON b.course_id = c.course_id
                                           INNER JOIN tbl_instrument i ON c.instrument_id = i.instrument_id
                                           LEFT JOIN tbl_teacher_course tc ON tc.course_id = c.course_id
                                           LEFT JOIN tbl_teacher t ON tc.teacher_id = t.teacher_id
                                           WHERE d.state_id = '$stateId'";

                                // Apply filters
                                if($selectedDistrict != ""){
                                  $selQry .= " AND d.district_id = '$selectedDistrict'";
                                }
                                if($selectedCourse != ""){
                                  $selQry .= " AND c.course_id = '$selectedCourse'";
                                }

                                $selQry .= " ORDER BY b.booking_id DESC";
                                $res = $Con->query($selQry);

                                if($res->num_rows > 0){
                                  while($row = $res->fetch_assoc()){
                                    $i++;

                                    $enrollFee = round($row['course_amount'] * 0.05, 2);
                                    $balance = $row['course_amount'] - $enrollFee;

                                    if($row['booking_status'] == 0){
                                      $status = "🟠 Enroll Fee Pending";
                                    } elseif($row['booking_status'] == 1){
                                      $status = "🟡 Enroll Fee Paid";
                                    } elseif($row['booking_status'] == 2){
                                      $status = "🟢 Fully Paid";
                                    } else {
                                      $status = "Unknown";
                                    }
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $row['user_name']; ?></td>
                                    <td><?php echo $row['user_email']; ?></td>
                                    <td><?php echo $row['user_contact']; ?></td>
                                    <td><?php echo $row['district_name']; ?></td>
                                    <td><?php echo $row['place_name']; ?></td>
                                    <td><?php echo $row['course_name']; ?></td>
                                    <td><?php echo $row['instrument_name']; ?></td>
                                    <td><?php echo $row['teacher_name'] ?? 'Not Assigned'; ?></td>
                                    <td><?php echo $row['course_amount']; ?></td>
                                    <td><?php echo $status; ?></td>
                                    <td><?php echo $enrollFee; ?></td>
                                    <td><?php echo $balance; ?></td>
                                    <td><?php echo date("d-m-Y", strtotime($row['booking_date'])); ?></td>
                                </tr>
                                <?php
                                  }
                                } else {
                                  ?>
                                  <tr>
                                      <td colspan="14" class="text-center">No bookings found for selected filters.</td>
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