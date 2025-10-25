<?php
include("../Connection/connection.php");
?>
<option>--Select Course--</option>
          <?php 
		  $selCourse="select * from tbl_course where course_id='".$_GET['sid']."' ";
		  $selResult=$con->query($selCourse);
		  while($selRow=$selResult->fetch_assoc())
		  {
		  ?>
          <option value="<?php echo $selRow['course_id']?>"><?php echo $selRow['course_name']?></option>
          <?php
		  }
		  ?>