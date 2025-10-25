<?php
$server="localhost";
$user="root";
$password="";
$DB="db_rhythm";
$Con=mysqli_connect($server,$user,$password,$DB);
if(!$Con)
{
echo "Connection Failed";
}
?>
