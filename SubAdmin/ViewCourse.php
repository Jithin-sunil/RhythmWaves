<?php
include("../Assets/Connection/Connection.php");
?>
<?php include("Head.php"); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">View Courses</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Course Name</th>
                                    <th>Instrument</th>
                                    <th>Amount</th>
                                    <th>Description</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $selQry = "SELECT * FROM tbl_course c 
                                           INNER JOIN tbl_instrument i ON c.instrument_id = i.instrument_id";
                                $i = 0;
                                $row = $Con->query($selQry);
                                while ($data = $row->fetch_assoc()) {
                                    $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $data['course_name']; ?></td>
                                    <td><?php echo $data['instrument_name']; ?></td>
                                    <td><?php echo $data['course_amount']; ?></td>
                                    <td><?php echo $data['course_description']; ?></td>
                                    <td>
                                        <a href="AssignTeacher.php?cid=<?php echo $data['course_id']; ?>" class="btn btn-primary btn-sm">Assign Teacher</a>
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
    </div>
</div>

<?php include("Foot.php"); ?>