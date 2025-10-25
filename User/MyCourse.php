<?php
include("../Assets/Connection/Connection.php");
session_start();

$userId = $_SESSION['uid'];

// Fetch all bookings for the user
$selQry = "SELECT b.*, c.course_name, c.course_amount, c.course_description, i.instrument_name
           FROM tbl_booking b
           INNER JOIN tbl_course c ON b.course_id = c.course_id
           INNER JOIN tbl_instrument i ON c.instrument_id = i.instrument_id
           WHERE b.user_id = '" . $userId . "'";
$res = $Con->query($selQry);
?>

<?php include 'Head.php'; ?>

<body>
 

  <!--================ Start My Courses Section =================-->
  <section class="my_courses_section section_gap_top">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="main_title text-center">
            <h2 class="mb-3">My Enrolled Courses</h2>
            <p>View your enrolled courses, payment status, and access learning materials</p>
          </div>
        </div>
      </div>

      <?php if ($res->num_rows > 0) { ?>
        <div class="row justify-content-center">
          <div class="col-lg-12">
            <div class="courses_table_card">
              <div class="table_responsive">
                <table class="my_courses_table">
                  <thead>
                    <tr>
                      <th>SI.No</th>
                      <th>Course Name</th>
                      <th>Instrument</th>
                      <th>Course Amount</th>
                      <th>Description</th>
                      <th>Enroll Fee (5%)</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    while ($row = $res->fetch_assoc()) {
                      $i++;
                      $courseAmount = $row['course_amount'];
                      $enrollFee = round($courseAmount * 0.05, 2);
                      $statusText = '';
                      $statusClass = '';
                      if ($row['booking_status'] == 0) {
                        $statusText = "Enroll Fee Pending";
                        $statusClass = "status_pending";
                      } elseif ($row['booking_status'] == 1) {
                        $statusText = "Enroll Successful";
                        $statusClass = "status_success";
                      } elseif ($row['booking_status'] == 2) {
                        $statusText = "Fully Paid";
                        $statusClass = "status_complete";
                      }
                      ?>
                      <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $row['course_name']; ?></td>
                        <td><?php echo $row['instrument_name']; ?></td>
                        <td>$<?php echo $courseAmount; ?></td>
                        <td>
                          <?php echo substr($row['course_description'], 0, 50) . (strlen($row['course_description']) > 50 ? '...' : ''); ?>
                        </td>
                        <td>$<?php echo $enrollFee; ?></td>
                        <td><span class="status_badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span></td>
                        <td class="course_actions">
                          <?php
                          if ($row['booking_status'] == 0) {
                            ?>
                            <a href="Payment.php?bid=<?php echo $row['booking_id']; ?>&type=enroll"
                              onclick="return confirm('Pay Enroll Fee (5%) of $<?php echo $enrollFee; ?> to confirm admission?')"
                              class="btn btn_primary btn_sm">Pay Enroll Fee</a>
                            <?php
                          } elseif ($row['booking_status'] == 1) {
                            ?>
                            <a href="ViewClasses.php?cid=<?php echo $row['course_id']; ?>" class="btn btn_success btn_sm">View
                              Classes</a>
                            <a href="Payment.php?bid=<?php echo $row['booking_id']; ?>&type=balance"
                              onclick="return confirm('Proceed to pay the remaining balance?')"
                              class="btn btn_primary btn_sm">Pay Balance</a>
                            <?php
                          } elseif ($row['booking_status'] == 2) {
                            ?>
                            <a href="ViewClasses.php?cid=<?php echo $row['course_id']; ?>" class="btn btn_success btn_sm">View
                              Classes</a>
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
      <?php } else { ?>
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <div class="no_courses_card text-center">
              <h4 class="mb-3">No Enrolled Courses Yet</h4>
              <p>Start your musical journey by exploring and enrolling in our courses.</p>
              <a href="courses.php" class="btn btn_primary">Browse Courses</a>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </section>
  <!--================ End My Courses Section =================-->

  <?php include 'Foot.php'; ?>

  <style>
    .my_courses_section {
      padding: 80px 0;
      background-color: #f8f9fa;
    }

    .courses_table_card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      margin-bottom: 30px;
    }

    .table_responsive {
      overflow-x: auto;
    }

    .my_courses_table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 0;
    }

    .my_courses_table th,
    .my_courses_table td {
      padding: 15px 12px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    .my_courses_table th {
      background-color: #f8f9fa;
      font-weight: 600;
      color: #333;
      position: sticky;
      top: 0;
    }

    .my_courses_table tr:hover {
      background-color: #f8f9fa;
    }

    .status_badge {
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 500;
      text-transform: uppercase;
    }

    .status_pending {
      background: #fff3cd;
      color: #856404;
    }

    .status_success {
      background: #d4edda;
      color: #155724;
    }

    .status_complete {
      background: #d1ecf1;
      color: #0c5460;
    }

    .course_actions {
      white-space: nowrap;
    }

    .btn {
      padding: 6px 12px;
      border-radius: 5px;
      font-weight: 500;
      text-decoration: none;
      border: none;
      cursor: pointer;
      transition: background-color 0.3s;
      display: inline-block;
      margin-right: 5px;
      margin-bottom: 5px;
    }

    .btn_sm {
      font-size: 14px;
    }

    .btn_primary {
      background: #667eea;
      color: #fff;
    }

    .btn_primary:hover {
      background: #5a6fd8;
    }

    .btn_success {
      background: #28a745;
      color: #fff;
    }

    .btn_success:hover {
      background: #218838;
    }

    .no_courses_card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      padding: 60px 40px;
      text-align: center;
    }

    .no_courses_card h4 {
      color: #333;
      margin-bottom: 10px;
    }

    .no_courses_card p {
      color: #666;
      margin-bottom: 30px;
    }
  </style>
</body>

</html>