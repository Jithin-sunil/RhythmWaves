<?php
include("../Connection/Connection.php");
$sid = $_GET["sid"];
$selQry = "SELECT * FROM tbl_district WHERE state_id='" . $sid . "'";
$result = $Con->query($selQry);
?>
<option value="">--Select District--</option>
<?php
while ($row = $result->fetch_assoc()) {
?>
<option value="<?php echo $row['district_id'] ?>"><?php echo $row['district_name'] ?></option>
<?php
}
?>
