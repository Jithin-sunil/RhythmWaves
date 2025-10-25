<?php
include("../Connection/connection.php");
$districtid=$_GET["did"];
$selQry="select * from tbl_place where district_id='".$districtid."'";
$res=$Con->query($selQry);
?>
<option value="">--Select Place--</option>
<?php
while($row=$res->fetch_assoc())
{
?>
<option value="<?php echo $row['place_id']?>"><?php echo $row['place_name']?></option>
<?php
}
?>
