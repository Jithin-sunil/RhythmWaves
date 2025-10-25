<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

$uid = $_SESSION["uid"]; // Logged-in user

// Get all unique teachers this user has chatted with
$chatTeacherQry = "
    SELECT DISTINCT 
        CASE 
            WHEN from_tid IS NOT NULL AND from_tid != 0 THEN from_tid
            WHEN to_tid IS NOT NULL AND to_tid != 0 THEN to_tid
        END AS teacher_id
    FROM tbl_chat
    WHERE (from_uid = '$uid' OR to_uid = '$uid')
";
$resTeachers = $Con->query($chatTeacherQry);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat List - Rhythm Waves</title>
</head>
<body>
  

    <!--================ Start Chat List Section =================-->
    <section class="chat_list_section section_gap_top">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="main_title text-center">
                        <h2 class="mb-3">My Chats with Teachers</h2>
                        <p>View your ongoing conversations and continue learning discussions</p>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="chat_list_card">
                        <div class="table_responsive">
                            <table class="my_chats_table">
                                <thead>
                                    <tr>
                                        <th>Teacher Name</th>
                                        <th>Last Message</th>
                                        <th>Time</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($resTeachers->num_rows > 0) {
                                        while ($teacherRow = $resTeachers->fetch_assoc()) {
                                            $tid = $teacherRow['teacher_id'];
                                            if (empty($tid) || $tid == 0) continue;

                                            // Get teacher details
                                            $teacherQry = "SELECT teacher_name, teacher_image FROM tbl_teacher WHERE teacher_id = '$tid'";
                                            $teacherRes = $Con->query($teacherQry);
                                            $teacherData = $teacherRes->fetch_assoc();

                                            // Get last message between this user and teacher
                                            $lastMsgQry = "
                                                SELECT chat_content, chat_datetime 
                                                FROM tbl_chat 
                                                WHERE 
                                                    (from_uid = '$uid' AND to_tid = '$tid') 
                                                    OR (from_tid = '$tid' AND to_uid = '$uid')
                                                ORDER BY chat_id DESC 
                                                LIMIT 1
                                            ";
                                            $lastMsgRes = $Con->query($lastMsgQry);
                                            $lastMsgData = $lastMsgRes->fetch_assoc();

                                            $lastMsg = $lastMsgData['chat_content'] ?? 'No messages yet';
                                            $lastTime = $lastMsgData['chat_datetime'] ?? '-';
                                            $lastMsgPreview = strlen($lastMsg) > 50 ? substr($lastMsg, 0, 50) . '...' : $lastMsg;
                                    ?>
                                    <tr>
                                        <td class="teacher_info">
                                            <img src="../Assets/Files/Teacher/Pic/<?php echo $teacherData['teacher_image'] ?? 'default.jpg'; ?>" alt="<?php echo htmlspecialchars($teacherData['teacher_name']); ?>" class="teacher_avatar" />
                                            <span class="teacher_name"><?php echo htmlspecialchars($teacherData['teacher_name']); ?></span>
                                        </td>
                                        <td class="last_message"><?php echo htmlspecialchars($lastMsgPreview); ?></td>
                                        <td class="chat_time"><?php echo $lastTime; ?></td>
                                        <td class="action_cell">
                                            <a href="Chat.php?teacherId=<?php echo $tid; ?>" class="btn btn_chat_open">Open Chat</a>
                                        </td>
                                    </tr>
                                    <?php
                                        }
                                    } else {
                                    ?>
                                    <tr>
                                        <td colspan="4" class="no_chats text-center">
                                            <div class="no_chats_content">
                                                <i class="ti-comments-smiley"></i>
                                                <h5 class="mb-2">No chats found</h5>
                                                <p>Start a conversation with your teacher to discuss your progress.</p>
                                                <a href="MyClasses.php" class="btn btn_primary">Go to My Classes</a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--================ End Chat List Section =================-->

    <?php include 'Foot.php'; ?>

    <style>
    .chat_list_section {
        padding: 80px 0;
        background-color: #f8f9fa;
    }

    .chat_list_card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-bottom: 30px;
    }

    .table_responsive {
        overflow-x: auto;
    }

    .my_chats_table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 0;
    }

    .my_chats_table th,
    .my_chats_table td {
        padding: 20px 15px;
        text-align: left;
        border-bottom: 1px solid #eee;
        vertical-align: middle;
    }

    .my_chats_table th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #333;
        position: sticky;
        top: 0;
    }

    .my_chats_table tr:hover {
        background-color: #f8f9fa;
    }

    .teacher_info {
        display: flex;
        align-items: center;
    }

    .teacher_avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        margin-right: 12px;
        object-fit: cover;
    }

    .teacher_name {
        font-weight: 500;
        color: #333;
    }

    .last_message {
        color: #666;
        font-size: 14px;
        max-width: 300px;
    }

    .chat_time {
        color: #999;
        font-size: 12px;
    }

    .action_cell {
        white-space: nowrap;
    }

    .btn {
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 500;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s;
        display: inline-block;
    }

    .btn_chat_open {
        background: #667eea;
        color: #fff;
        font-size: 14px;
    }

    .btn_chat_open:hover {
        background: #5a6fd8;
    }

    .btn_primary {
        background: #667eea;
        color: #fff;
    }

    .btn_primary:hover {
        background: #5a6fd8;
    }

    .no_chats {
        padding: 60px 20px;
    }

    .no_chats_content {
        text-align: center;
    }

    .no_chats_content i {
        font-size: 48px;
        color: #ddd;
        margin-bottom: 20px;
        display: block;
    }

    .no_chats_content h5 {
        color: #333;
        margin-bottom: 10px;
    }

    .no_chats_content p {
        color: #666;
        margin-bottom: 30px;
    }

    .text-center {
        text-align: center;
    }
    </style>
</body>
</html>