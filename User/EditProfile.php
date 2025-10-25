<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST["btn_submit"])) {
    $name = $_POST["txt_name"];
    $email = $_POST["txt_email"];
    $contact = $_POST["txt_contact"];

    $upQry = "UPDATE tbl_user SET user_name='" . $name . "', user_email='" . $email . "', user_contact='" . $contact . "'
              WHERE user_id='" . $_SESSION['uid'] . "'";

    if ($Con->query($upQry)) {
?>
        <script>
            alert("Profile Updated Successfully");
            window.location = "MyProfile.php";
        </script>
<?php
    }
}

$selQry = "SELECT * FROM tbl_user WHERE user_id='" . $_SESSION["uid"] . "'";
$row = $Con->query($selQry);
$data = $row->fetch_assoc();
?>

<?php include 'Head.php'; ?>

<body>
    <!--================ Start Edit Profile Section =================-->
    <section class="edit_profile_section section_gap_top">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="main_title text-center">
                        <h2 class="mb-3">Edit Profile</h2>
                        <p>Update your personal information</p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="edit_profile_card">
                        <form id="form1" name="form1" method="post" action="">
                            <div class="form_group">
                                <label for="txt_name" class="form_label">Name</label>
                                <input type="text" name="txt_name" id="txt_name" class="form_control" value="<?php echo $data['user_name'] ?>" required />
                            </div>
                            <div class="form_group">
                                <label for="txt_email" class="form_label">Email</label>
                                <input type="email" name="txt_email" id="txt_email" class="form_control" value="<?php echo $data['user_email'] ?>" required />
                            </div>
                            <div class="form_group">
                                <label for="txt_contact" class="form_label">Contact</label>
                                <input type="text" name="txt_contact" id="txt_contact" class="form_control" value="<?php echo $data['user_contact'] ?>" required pattern="[0-9]{10}" title="Please enter a valid 10-digit phone number" />
                            </div>
                            <div class="form_actions text-center">
                                <input type="submit" name="btn_submit" id="btn_submit" class="btn btn_primary" value="Update" />
                                <input name="btn_reset" type="reset" id="btn_reset" class="btn btn_secondary" value="Reset" />
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--================ End Edit Profile Section =================-->

    <?php include 'Foot.php'; ?>

    <style>
    .edit_profile_section {
        padding: 80px 0;
        background-color: #f8f9fa;
    }

    .edit_profile_card {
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
        margin-right: 10px;
    }

    .btn_primary:hover {
        background: #5a6fd8;
    }

    .btn_secondary {
        background: #f8f9fa;
        color: #333;
        border: 1px solid #dee2e6;
    }

    .btn_secondary:hover {
        background: #e9ecef;
    }
    </style>
</body>
</html>