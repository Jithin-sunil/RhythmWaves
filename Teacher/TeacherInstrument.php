<?php
include("../Assets/Connection/Connection.php");
session_start();

$teacherId = $_SESSION['tid'];

if (isset($_POST['btn_submit'])) {
    $instrument = $_POST['sel_instrument'];

    $checkQry = "SELECT * FROM tbl_teacher_instrument WHERE teacher_id='" . $teacherId . "' AND instrument_id='" . $instrument . "'";
    $resCheck = $Con->query($checkQry);
    if ($resCheck->num_rows > 0) {
        echo "<script>alert('Instrument already added');</script>";
    } else {
        $insQry = "INSERT INTO tbl_teacher_instrument(teacher_id, instrument_id) VALUES ('" . $teacherId . "', '" . $instrument . "')";
        if ($Con->query($insQry)) {
            echo "<script>alert('Instrument Added Successfully');window.location='TeacherInstrument.php';</script>";
        }
    }
}

if (isset($_GET['delID'])) {
    $delQry = "DELETE FROM tbl_teacher_instrument WHERE teacher_instrument_id='" . $_GET['delID'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Instrument Removed');window.location='TeacherInstrument.php';</script>";
    }
}
?>

<?php include 'Head.php'; ?>

<body>
    <!--================ Start Teacher Instruments Section =================-->
    <section class="teacher_instruments_section section_gap_top">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="main_title text-center">
                        <h2 class="mb-3">Manage Instruments</h2>
                        <p>Add and manage the musical instruments you teach</p>
                    </div>
                </div>
            </div>

            <!-- Add Instrument Form -->
            <div class="row justify-content-center mb-5">
                <div class="col-lg-6">
                    <div class="add_instrument_card">
                        <h4 class="card_title text-center mb-4">Add Your Known Instrument</h4>
                        <form method="post">
                            <div class="form_group">
                                <label for="sel_instrument" class="form_label">Select Instrument</label>
                                <select name="sel_instrument" id="sel_instrument" class="form_control" required>
                                    <option value="">--Select Instrument--</option>
                                    <?php
                                    $selIns = "SELECT * FROM tbl_instrument";
                                    $resIns = $Con->query($selIns);
                                    while ($row = $resIns->fetch_assoc()) {
                                        echo "<option value='" . $row['instrument_id'] . "'>" . $row['instrument_name'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form_actions text-center">
                                <input type="submit" name="btn_submit" id="btn_submit" class="btn btn_primary" value="Add Instrument" />
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Existing Instruments Table -->
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="existing_instruments_card">
                        <h4 class="card_title text-center mb-4">Your Instruments</h4>
                        <div class="table_responsive">
                            <table class="teacher_instruments_table">
                                <thead>
                                    <tr>
                                        <th>SI.No</th>
                                        <th>Instrument</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 0;
                                    $selQry = "SELECT ti.teacher_instrument_id, i.instrument_name 
                                           FROM tbl_teacher_instrument ti 
                                           INNER JOIN tbl_instrument i ON ti.instrument_id = i.instrument_id 
                                           WHERE ti.teacher_id='" . $teacherId . "'";
                                    $res = $Con->query($selQry);
                                    if ($res->num_rows > 0) {
                                        while ($row = $res->fetch_assoc()) {
                                            $i++;
                                            ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo htmlspecialchars($row['instrument_name']); ?></td>
                                                <td class="action_cell">
                                                    <a href="TeacherInstrument.php?delID=<?php echo $row['teacher_instrument_id']; ?>" 
                                                       onclick="return confirm('Are you sure you want to remove this instrument?');" 
                                                       class="btn btn_delete btn_sm">Remove</a>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="3" class="text-center no_data">No instruments added yet.</td>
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
    <!--================ End Teacher Instruments Section =================-->

    <?php include 'Foot.php'; ?>

    <style>
    .teacher_instruments_section {
        padding: 80px 0;
        background-color: #f8f9fa;
    }

    .add_instrument_card,
    .existing_instruments_card {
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

    .teacher_instruments_table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .teacher_instruments_table th,
    .teacher_instruments_table td {
        padding: 15px 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    .teacher_instruments_table th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #333;
    }

    .teacher_instruments_table tr:hover {
        background-color: #f8f9fa;
    }

    .action_cell {
        white-space: nowrap;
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

    .btn_delete {
        background: #dc3545;
        color: #fff;
    }

    .btn_delete:hover {
        background: #c82333;
    }

    .btn_sm {
        font-size: 14px;
        padding: 6px 12px;
    }

    .no_data {
        color: #666;
        font-style: italic;
        padding: 40px;
    }

    .text-center {
        text-align: center;
    }
    </style>
</body>
</html>