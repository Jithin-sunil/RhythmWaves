<?php
include("../Connection/Connection.php");

$sid = $_POST['sid'] ?? "";
$did = $_POST['did'] ?? "";
$cid = $_POST['cid'] ?? "";

$selQry = "SELECT DISTINCT b.*, 
            u.user_name, u.user_email, u.user_contact,
            s.state_name, d.district_name, p.place_name,
            c.course_name, c.course_amount, i.instrument_name,
            t.teacher_name
            FROM tbl_booking b
            INNER JOIN tbl_user u ON b.user_id = u.user_id
            INNER JOIN tbl_place p ON u.place_id = p.place_id
            INNER JOIN tbl_district d ON p.district_id = d.district_id
            INNER JOIN tbl_state s ON d.state_id = s.state_id
            INNER JOIN tbl_course c ON b.course_id = c.course_id
            INNER JOIN tbl_instrument i ON c.instrument_id = i.instrument_id
            LEFT JOIN tbl_teacher_course tc ON c.course_id = tc.course_id
            LEFT JOIN tbl_teacher t ON tc.teacher_id = t.teacher_id
            WHERE 1=1";

if($cid != ""){
    $selQry .= " AND c.course_id = '$cid'";
}
if($sid != ""){
    $selQry .= " AND s.state_id = '$sid'";
}
if($did != ""){
    $selQry .= " AND d.district_id = '$did'";
}

$selQry .= " ORDER BY b.booking_id DESC";
$res = $Con->query($selQry);
?>

<table border="1" cellpadding="6">
<tr>
  <th>SI.No</th>
  <th>Student</th>
  <th>Email</th>
  <th>Contact</th>
  <th>State</th>
  <th>District</th>
  <th>Place</th>
  <th>Course</th>
  <th>Instrument</th>
  <th>Teacher</th>
  <th>Course Amount</th>
  <th>Enroll Fee</th>
  <th>Balance</th>
  <th>Status</th>
  <th>Date</th>
</tr>

<?php
$i=0;
if($res->num_rows>0){
while($row=$res->fetch_assoc()){
    $i++;
    $enrollFee = round($row['course_amount']*0.05,2);
    $balance = $row['course_amount'] - $enrollFee;

    if($row['booking_status']==0) $status="🟠 Enroll Fee Pending";
    elseif($row['booking_status']==1) $status="🟡 Enroll Fee Paid";
    elseif($row['booking_status']==2) $status="🟢 Fully Paid";
    else $status="Unknown";
?>
<tr>
  <td><?php echo $i;?></td>
  <td><?php echo $row['user_name'];?></td>
  <td><?php echo $row['user_email'];?></td>
  <td><?php echo $row['user_contact'];?></td>
  <td><?php echo $row['state_name'];?></td>
  <td><?php echo $row['district_name'];?></td>
  <td><?php echo $row['place_name'];?></td>
  <td><?php echo $row['course_name'];?></td>
  <td><?php echo $row['instrument_name'];?></td>
  <td><?php echo $row['teacher_name'] ?? 'Not Assigned';?></td>
  <td><?php echo $row['course_amount'];?></td>
  <td><?php echo $enrollFee;?></td>
  <td><?php echo $balance;?></td>
  <td><?php echo $status;?></td>
  <td><?php echo $row['booking_date'];?></td>
</tr>
<?php } } else { ?>
<tr><td colspan="15" align="center">No Data Found</td></tr>
<?php } ?>
</table>
