<?php
include("../Assets/Connection/Connection.php");
session_start();

$complaintId = $_GET['cid'];

if (isset($_POST['btn_submit'])) {
    $reply = $_POST['txt_reply'];

    $upQry = "UPDATE tbl_complaint 
              SET complaint_reply = '" . $reply . "', complaint_status = 1 
              WHERE complaint_id = '" . $complaintId . "'";

    if ($Con->query($upQry)) {
        echo "<script>
                alert('Reply Sent Successfully');
                window.location = 'ViewComplaint.php';
              </script>";
    } else {
        echo "<script>alert('Failed to send reply.');</script>";
    }
}

$selComp = "SELECT * FROM tbl_complaint WHERE complaint_id = '" . $complaintId . "'";
$resComp = $Con->query($selComp);
$dataComp = $resComp->fetch_assoc();
?>

<?php include("Head.php"); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Reply to Complaint</h4>
                    <form method="post" action="">
                        <div class="mb-3">
                            <label for="txt_reply" class="form-label">Your Reply</label>
                            <textarea class="form-control" name="txt_reply" id="txt_reply" rows="5" required></textarea>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                            <button type="submit" name="btn_submit" class="btn btn-primary me-md-2">Submit Reply</button>
                            <a href="ViewComplaint.php" class="btn btn-secondary">Back to Complaints</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("Foot.php"); ?>