<?php
include("../Assets/Connection/connection.php");
session_start();

$selQry = "SELECT * FROM tbl_teacher u 
           INNER JOIN tbl_place p ON u.place_id = p.place_id 
           INNER JOIN tbl_district d ON p.district_id = d.district_id 
           INNER JOIN tbl_state s ON d.state_id = s.state_id
           WHERE u.teacher_id = '" . $_SESSION["tid"] . "'";

$result = $Con->query($selQry);
$data = $result->fetch_assoc();
?>

<?php include 'Head.php'; ?>

<body>
    <!--================ Start Teacher Profile Section =================-->
    <section class="teacher_profile_section section_gap_top">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="main_title text-center">
                        <h2 class="mb-3">My Profile</h2>
                        <p>View and manage your teacher profile information</p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="teacher_profile_card">
                        <div class="profile_header text-center">
                            <div class="profile_avatar">
                                <img src="../Assets/Files/Teacher/Pic/<?php echo $data['teacher_image']; ?>" alt="Profile Picture" class="img-fluid rounded-circle" width="150" height="150" />
                            </div>
                        </div>
                        <div class="profile_content">
                            <div class="profile_info">
                                <div class="info_item">
                                    <label class="info_label">Name</label>
                                    <span class="info_value"><?php echo $data["teacher_name"]; ?></span>
                                </div>
                                <div class="info_item">
                                    <label class="info_label">Email</label>
                                    <span class="info_value"><?php echo $data["teacher_email"]; ?></span>
                                </div>
                                <div class="info_item">
                                    <label class="info_label">Contact</label>
                                    <span class="info_value"><?php echo $data["teacher_contact"]; ?></span>
                                </div>
                                <div class="info_item">
                                    <label class="info_label">District</label>
                                    <span class="info_value"><?php echo $data["district_name"]; ?></span>
                                </div>
                                <div class="info_item">
                                    <label class="info_label">Place</label>
                                    <span class="info_value"><?php echo $data["place_name"]; ?></span>
                                </div>
                                <div class="info_item">
                                    <label class="info_label">State</label>
                                    <span class="info_value"><?php echo $data["state_name"]; ?></span>
                                </div>
                            </div>
                            <div class="profile_actions text-center">
                                <a href="EditProfile.php" class="btn btn_primary mr-3">Edit Profile</a>
                                <a href="ChangePassword.php" class="btn btn_secondary">Change Password</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--================ End Teacher Profile Section =================-->

    <?php include 'Foot.php'; ?>

    <style>
    .teacher_profile_section {
        padding: 80px 0;
        background-color: #f8f9fa;
    }

    .teacher_profile_card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-bottom: 30px;
    }

    .profile_header {
        padding: 40px 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
    }

    .profile_avatar img {
        border: 4px solid #fff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .profile_content {
        padding: 40px;
    }

    .profile_info {
        margin-bottom: 30px;
    }

    .info_item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid #eee;
    }

    .info_label {
        font-weight: 600;
        color: #333;
        flex: 0 0 30%;
    }

    .info_value {
        color: #666;
        flex: 1;
        text-align: right;
    }

    .profile_actions .btn {
        padding: 10px 25px;
        border-radius: 5px;
        font-weight: 500;
        text-decoration: none;
    }

    .profile_actions .btn_primary {
        background: #667eea;
        border: none;
        color: #fff;
    }

    .profile_actions .btn_secondary {
        background: #f8f9fa;
        color: #333;
        border: 1px solid #dee2e6;
    }

    .profile_actions .btn:hover {
        opacity: 0.9;
    }
    </style>
</body>
</html>