<?php
include("../Assets/Connection/Connection.php");
session_start();
?>

<?php include("Head.php"); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Unreplied Complaints</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>User Name</th>
                                    <th>Email</th>
                                    <th>Contact</th>
                                    <th>Title</th>
                                    <th>Content</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 0;
                                $selqry = "SELECT * 
                                           FROM tbl_complaint c 
                                           INNER JOIN tbl_user u ON c.user_id = u.user_id 
                                           WHERE c.complaint_status = 0
                                           ORDER BY c.complaint_date DESC";
                                $result = $Con->query($selqry);
                                while ($data = $result->fetch_assoc()) {
                                    $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $data['user_name']; ?></td>
                                    <td><?php echo $data['user_email']; ?></td>
                                    <td><?php echo $data['user_contact']; ?></td>
                                    <td><?php echo $data['complaint_title']; ?></td>
                                    <td><?php echo $data['complaint_content']; ?></td>
                                    <td>
                                        <?php
                                        if ($data['complaint_status'] == 0) {
                                            echo '<a href="Reply.php?cid=' . $data['complaint_id'] . '" class="btn btn-primary btn-sm">Reply</a>';
                                        } else {
                                            echo "Replied";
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
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Replied Complaints</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>User Name</th>
                                    <th>Email</th>
                                    <th>Contact</th>
                                    <th>Title</th>
                                    <th>Content</th>
                                    <th>Reply</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 0;
                                $selqry = "SELECT * 
                                           FROM tbl_complaint c 
                                           INNER JOIN tbl_user u ON c.user_id = u.user_id 
                                           WHERE c.complaint_status = 1
                                           ORDER BY c.complaint_date DESC";
                                $result = $Con->query($selqry);
                                while ($data = $result->fetch_assoc()) {
                                    $i++;
                                ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $data['user_name']; ?></td>
                                    <td><?php echo $data['user_email']; ?></td>
                                    <td><?php echo $data['user_contact']; ?></td>
                                    <td><?php echo $data['complaint_title']; ?></td>
                                    <td><?php echo $data['complaint_content']; ?></td>
                                    <td><?php echo $data['complaint_reply']; ?></td>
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