<?php
session_start();
include('Head.php');

include('../Assets/Connection/Connection.php');


$stateId = $_SESSION['state_id'];
$stateName = $_SESSION['state_name'] ?? '';

// --- Counts based on SubAdmin's State ---
$userCount = $Con->query("
  SELECT COUNT(*) as c 
  FROM tbl_user u
  INNER JOIN tbl_place p ON u.place_id = p.place_id
  INNER JOIN tbl_district d ON p.district_id = d.district_id
  WHERE d.state_id = '$stateId'
")->fetch_assoc()['c'];

$teacherCount = $Con->query("
  SELECT COUNT(*) as c 
  FROM tbl_teacher t
  INNER JOIN tbl_place p ON t.place_id = p.place_id
  INNER JOIN tbl_district d ON p.district_id = d.district_id
  WHERE d.state_id = '$stateId'
")->fetch_assoc()['c'];

$courseCount = $Con->query("SELECT COUNT(*) as c FROM tbl_course")->fetch_assoc()['c'];

$bookingCount = $Con->query("
  SELECT COUNT(*) as c 
  FROM tbl_booking b
  INNER JOIN tbl_user u ON b.user_id=u.user_id
  INNER JOIN tbl_place p ON u.place_id = p.place_id
  INNER JOIN tbl_district d ON p.district_id=d.district_id
  WHERE d.state_id='$stateId'
")->fetch_assoc()['c'];

$totalIncome = $Con->query("
  SELECT IFNULL(SUM(c.course_amount),0) AS amt
  FROM tbl_booking b
  INNER JOIN tbl_course c ON b.course_id=c.course_id
  INNER JOIN tbl_user u ON b.user_id=u.user_id
  INNER JOIN tbl_place p ON u.place_id = p.place_id

  INNER JOIN tbl_district d ON p.district_id=d.district_id
  WHERE d.state_id='$stateId' AND b.booking_status IN (1,2)
")->fetch_assoc()['amt'];
?>

<div class="row">
  <!-- Users -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-primary text-white rounded-circle p-3 me-3">
          <i class="fas fa-users fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Users (<?php echo $stateName; ?>)</h6>
          <h4 class="fw-bold mb-0"><?php echo $userCount; ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Teachers -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-success text-white rounded-circle p-3 me-3">
          <i class="fas fa-chalkboard-teacher fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Teachers</h6>
          <h4 class="fw-bold mb-0"><?php echo $teacherCount; ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Courses -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-warning text-white rounded-circle p-3 me-3">
          <i class="fas fa-music fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Courses</h6>
          <h4 class="fw-bold mb-0"><?php echo $courseCount; ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Income -->
  <div class="col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-danger text-white rounded-circle p-3 me-3">
          <i class="fas fa-rupee-sign fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Income (<?php echo $stateName; ?>)</h6>
          <h4 class="fw-bold mb-0">₹<?php echo number_format($totalIncome, 2); ?></h4>
        </div>
      </div>
    </div>
  </div>
</div>

<br>

<!-- Recent Courses -->
<div class="card w-100 mb-4">
  <div class="card-body">
    <h5 class="card-title fw-semibold mb-3">Recent Courses</h5>
    <table class="table table-bordered">
      <tr>
        <th>#</th>
        <th>Course Name</th>
        <th>Instrument</th>
        <th>Amount</th>
        <th>Description</th>
      </tr>
      <?php
      $i = 0;
      $courses = $Con->query("SELECT *
                              FROM tbl_course c
                              INNER JOIN tbl_instrument i ON c.instrument_id=i.instrument_id
                              ORDER BY c.course_id DESC LIMIT 5");
      while ($row = $courses->fetch_assoc()) {
        $i++;
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo $row['course_name']; ?></td>
          <td><?php echo $row['instrument_name']; ?></td>
          <td>₹<?php echo $row['course_amount']; ?></td>
          <td><?php echo substr($row['course_description'], 0, 60); ?>...</td>
        </tr>
      <?php } ?>
    </table>
  </div>
</div>

<!-- Recent Bookings -->
<div class="row">
  <div class="col-lg-6">
    <div class="card w-100">
      <div class="card-body">
        <h5 class="card-title fw-semibold mb-3">Recent Bookings (<?php echo $stateName; ?>)</h5>
        <table class="table table-bordered">
          <tr>
            <th>#</th>
            <th>User</th>
            <th>Course</th>
            <th>Amount</th>
            <th>Status</th>
          </tr>
          <?php
          $i = 0;
          $bookings = $Con->query("
            SELECT *
            FROM tbl_booking b
            INNER JOIN tbl_user u ON b.user_id=u.user_id
          INNER JOIN tbl_place p ON u.place_id = p.place_id

            INNER JOIN tbl_district d ON p.district_id=d.district_id
            INNER JOIN tbl_course c ON b.course_id=c.course_id
            WHERE d.state_id='$stateId'
            ORDER BY b.booking_id DESC LIMIT 5
          ");
          while ($r = $bookings->fetch_assoc()) {
            $i++;
            if ($r['booking_status'] == 0)
              $status = "Pending Enroll Fee";
            elseif ($r['booking_status'] == 1)
              $status = "Enroll Paid";
            elseif ($r['booking_status'] == 2)
              $status = "Fully Paid";
            else
              $status = "Unknown";
            ?>
            <tr>
              <td><?php echo $i; ?></td>
              <td><?php echo $r['user_name']; ?></td>
              <td><?php echo $r['course_name']; ?></td>
              <td>₹<?php echo $r['course_amount']; ?></td>
              <td><?php echo $status; ?></td>
            </tr>
          <?php } ?>
        </table>
      </div>
    </div>
  </div>

  <!-- Recent Complaints -->
  <div class="col-lg-6">
    <div class="card w-100">
      <div class="card-body">
        <h5 class="card-title fw-semibold mb-3">Recent Complaints (<?php echo $stateName; ?>)</h5>
        <table class="table table-bordered">
          <tr>
            <th>#</th>
            <th>User</th>
            <th>Title</th>
            <th>Status</th>
          </tr>
          <?php
          $i = 0;
          $complaints = $Con->query("
            SELECT *
            FROM tbl_complaint c
            INNER JOIN tbl_user u ON c.user_id=u.user_id
            INNER JOIN tbl_place p ON u.place_id = p.place_id

            INNER JOIN tbl_district d ON p.district_id=d.district_id
            WHERE d.state_id='$stateId'
            ORDER BY c.complaint_id DESC LIMIT 5
          ");
          while ($row = $complaints->fetch_assoc()) {
            $i++;
            $status = $row['complaint_status'] == 0 ? 'Pending' : 'Replied';
            ?>
            <tr>
              <td><?php echo $i; ?></td>
              <td><?php echo $row['user_name']; ?></td>
              <td><?php echo $row['complaint_title']; ?></td>
              <td><?php echo $status; ?></td>
            </tr>
          <?php } ?>
        </table>
      </div>
    </div>
  </div>
</div>

<?php
include('Foot.php');
?>