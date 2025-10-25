<?php
session_start();
include("../Assets/connection/connection.php");

if(isset($_POST["btn_submit"]))
{
    $currentPassword = $_POST["txt_password"];
    $newPassword = $_POST["txt_newpassword"];
    $rePassword = $_POST["txt_repassword"];

    $selQry = "SELECT * FROM tbl_teacher WHERE teacher_id='" . $_SESSION['tid'] . "'";
    $res = $Con->query($selQry);
    $data = $res->fetch_assoc();

    if($data['teacher_password'] == $currentPassword)
    {
        if($newPassword == $rePassword)
        {
            $upQry="UPDATE tbl_teacher SET teacher_password ='".$newPassword."' WHERE teacher_id='".$_SESSION['tid']."'";
            if($Con->query($upQry))
            {
?>
                <script>
                    alert("Password Updated Successfully");
                    window.location = "MyProfile.php";
                </script>
<?php 
            }
        }
        else
        {
?>
            <script>
                alert("The new passwords do not match.");
            </script>
<?php
        }
    }
    else
    {
?>
        <script>
            alert("The current password you entered is incorrect.");
        </script>
<?php
    }
}
?>
<?php include 'Head.php'; ?>

<body>
    <!--================ Start Teacher Change Password Section =================-->
    <section class="teacher_change_password_section section_gap_top">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="main_title text-center">
                        <h2 class="mb-3">Change Password</h2>
                        <p>Update your teacher account password securely</p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="teacher_change_password_card">
                        <form id="form1" name="form1" method="post" action="">
                            <div class="form_group">
                                <label for="txt_password" class="form_label">Current Password</label>
                                <input type="password" name="txt_password" id="txt_password" class="form_control" required />
                            </div>
                            <div class="form_group">
                                <label for="txt_newpassword" class="form_label">New Password</label>
                                <input type="password" name="txt_newpassword" id="txt_newpassword" class="form_control" required />
                            </div>
                            <div class="form_group">
                                <label for="txt_repassword" class="form_label">Confirm New Password</label>
                                <input type="password" name="txt_repassword" id="txt_repassword" class="form_control" required />
                            </div>
                            <div class="form_actions text-center">
                                <input type="submit" name="btn_submit" id="btn_submit" class="btn btn_primary" value="Update Password" />
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--================ End Teacher Change Password Section =================-->

    <?php include 'Foot.php'; ?>

    <style>
    .teacher_change_password_section {
        padding: 80px 0;
        background-color: #f8f9fa;
    }

    .teacher_change_password_card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        overflow: hidden;
        padding: 40px;
        margin-bottom: 30px;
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

    .btn {
        padding: 12px 30px;
        border-radius: 5px;
        font-weight: 500;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .btn_primary {
        background: #667eea;
        color: #fff;
    }

    .btn_primary:hover {
        background: #5a6fd8;
    }
    </style>
</body>
</html>