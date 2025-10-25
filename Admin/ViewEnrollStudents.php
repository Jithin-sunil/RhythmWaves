<?php
include("../Assets/Connection/Connection.php");
session_start();
?>

<?php include("Head.php"); ?>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
function getDistrict(stateId){
    $.ajax({
        url: "../Assets/AjaxPages/AjaxDistrict.php?sid=" + stateId,
        success: function(result){
            $("#sel_district").html(result);
            loadData();
        }
    });
}

function loadData(){
    var sid = $("#sel_state").val();
    var did = $("#sel_district").val();
    var cid = $("#sel_course").val();

    $.ajax({
        url: "../Assets/AjaxPages/AjaxEnrollments.php",
        method: "POST",
        data: { sid: sid, did: did, cid: cid },
        success: function(result){
            $("#tbl_data").html(result);
        }
    });
}

$(document).ready(function(){
    loadData();
});
</script>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">All Enrolled Students (Admin View)</h4>
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <label class="form-label">Course:</label>
                            <select class="form-select" name="sel_course" id="sel_course" onchange="loadData()">
                                <option value="">--All Courses--</option>
                                <?php
                                $selCourse="SELECT * FROM tbl_course ORDER BY course_name";
                                $resCourse=$Con->query($selCourse);
                                while($rowC=$resCourse->fetch_assoc()){
                                ?>
                                <option value="<?php echo $rowC['course_id']?>"><?php echo $rowC['course_name']?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">State:</label>
                            <select class="form-select" name="sel_state" id="sel_state" onchange="getDistrict(this.value); loadData();">
                                <option value="">--All States--</option>
                                <?php
                                $selState="SELECT * FROM tbl_state ORDER BY state_name";
                                $resState=$Con->query($selState);
                                while($rowS=$resState->fetch_assoc()){
                                ?>
                                <option value="<?php echo $rowS['state_id']?>"><?php echo $rowS['state_name']?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">District:</label>
                            <select class="form-select" name="sel_district" id="sel_district" onchange="loadData()">
                                <option value="">--All Districts--</option>
                            </select>
                        </div>
                    </div>
                    <div id="tbl_data" class="table-responsive"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("Foot.php"); ?>