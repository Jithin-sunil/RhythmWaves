<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_GET['del_id'])) {
    $complaintId = $_GET['del_id'];
    $delQry = "DELETE FROM tbl_complaint WHERE complaint_id = '" . $complaintId . "' AND user_id = '" . $_SESSION['uid'] . "'";
    if ($Con->query($delQry)) {
        header("Location: Complaint.php");
        exit();
    }
}

if (isset($_POST['btn_submit'])) {
    $title = $_POST['txt_title'];
    $content = $_POST['txt_content'];
    $userId = $_SESSION['uid'];

    $insQry = "INSERT INTO tbl_complaint(complaint_title, complaint_content, user_id, complaint_date) 
               VALUES ('" . $title . "', '" . $content . "', '" . $userId . "', curdate())";
               
    if ($Con->query($insQry)) {
        echo "<script>alert('Complaint Submitted Successfully'); window.location='Complaint.php';</script>";
    } else {
        echo "<script>alert('Failed to Submit Complaint');</script>";
    }
}
?>

<?php include 'Head.php'; ?>

<body>
    <!--================ Start Complaints Section =================-->
    <section class="complaints_section section_gap_top">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="main_title text-center">
                        <h2 class="mb-3">Manage Complaints</h2>
                        <p>Submit new complaints or view your existing ones</p>
                    </div>
                </div>
            </div>

            <!-- New Complaint Form -->
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8">
                    <div class="complaint_form_card">
                        <h4 class="card_title text-center mb-4">File a New Complaint</h4>
                        <form id="form1" name="form1" method="post" action="">
                            <div class="form_group">
                                <label for="txt_title" class="form_label">Title</label>
                                <input type="text" name="txt_title" id="txt_title" class="form_control" required />
                            </div>
                            <div class="form_group">
                                <label for="txt_content" class="form_label">Content</label>
                                <textarea name="txt_content" id="txt_content" class="form_control" required rows="5"></textarea>
                            </div>
                            <div class="form_actions text-center">
                                <input type="submit" name="btn_submit" id="btn_submit" class="btn btn_primary" value="Submit Complaint" />
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Complaints List -->
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="complaints_list_card">
                        <h4 class="card_title text-center mb-4">My Complaints</h4>
                        <div class="table_responsive">
                            <table class="complaints_table">
                                <thead>
                                    <tr>
                                        <th>SI.NO</th>
                                        <th>Date</th>
                                        <th>Title</th>
                                        <th>Content</th>
                                        <th>Reply</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 0;
                                    $selQry = "SELECT * FROM tbl_complaint WHERE user_id = '" . $_SESSION['uid'] . "' ORDER BY complaint_date DESC";
                                    $result = $Con->query($selQry);
                                    while ($data = $result->fetch_assoc()) {
                                        $i++;
                                    ?>
                                    <tr>
                                        <td><?php echo $i ?></td>
                                        <td><?php echo $data['complaint_date'] ?></td>
                                        <td><?php echo $data['complaint_title'] ?></td>
                                        <td><?php echo substr($data['complaint_content'], 0, 50) . (strlen($data['complaint_content']) > 50 ? '...' : ''); ?></td>
                                        <td>
                                            <?php
                                            if ($data['complaint_status'] == 0) {
                                                echo "Not Replied Yet";
                                            } else {
                                                echo $data['complaint_reply'];
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <a href="Complaint.php?del_id=<?php echo $data['complaint_id'] ?>" 
                                               onclick="return confirm('Are you sure you want to delete this complaint?');" 
                                               class="btn btn_danger">Delete</a>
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
    </section>
    <!--================ End Complaints Section =================-->

    <?php include 'Foot.php'; ?>

    <style>
    .complaints_section {
        padding: 80px 0;
        background-color: #f8f9fa;
    }

    .complaint_form_card,
    .complaints_list_card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        overflow: hidden;
        padding: 40px;
        margin-bottom: 30px;
    }

    .card_title {
        font-size: 24px;
        font-weight: 600;
        color: #333;
    }

    .form_group {
        margin-bottom: 25px;
    }

    .form_label {
        display: block;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    .form_control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 16px;
        transition: border-color 0.3s;
    }

    .form_control:focus {
        border-color: #667eea;
        outline: none;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .form_actions {
        margin-top: 30px;
    }

    .table_responsive {
        overflow-x: auto;
    }

    .complaints_table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .complaints_table th,
    .complaints_table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    .complaints_table th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #333;
    }

    .complaints_table tr:hover {
        background-color: #f8f9fa;
    }

    .btn {
        padding: 8px 16px;
        border-radius: 5px;
        font-weight: 500;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s;
        display: inline-block;
    }

    .btn_primary {
        background: #667eea;
        color: #fff;
    }

    .btn_primary:hover {
        background: #5a6fd8;
    }

    .btn_danger {
        background: #dc3545;
        color: #fff;
    }

    .btn_danger:hover {
        background: #c82333;
    }
    </style>
</body>
</html>